<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use App\Models\Page;
use App\Models\PageMap;
use App\Models\Paper;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class FrontController extends Controller
{
    public function index(Request $request): View
    {
        $edition_id = $request->input('edition');
        $date = $request->input('date');
        $page = $request->input('page');
        $id = $request->input('id');

        // Validation
        if (
            (!empty($edition_id) && !is_numeric($edition_id)) ||
            (!empty($date) && !is_valid_date($date)) ||
            (!empty($page) && !is_numeric($page)) ||
            (!empty($id) && !is_numeric($id))
        ) {
            abort(403);
        }

        $visibleOnMobile = false;
        $editions = $this->getEditions();

        // Cache key build
        $baseKey = config('custom.cache_keys.paper');
        $dateKey = $date ?: now()->format('Y-m-d');
        $editionKey = $edition_id ?: 'any';
        $cacheKey = $baseKey . '-' . (empty($edition_id) && empty($date) ? $dateKey : "{$editionKey}-{$dateKey}");

        // Load from cache or query
        $paper = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($edition_id, $date, $editions) {
            if (empty($edition_id) && empty($date) && $editions->isNotEmpty()) {
                $latestEdition = $editions->first();

                return Paper::with([
                    'pages.category' => fn($q) => $q->orderBy('order'),
                    'edition'
                ])
                    ->where('is_published', 1)->whereHas('pages')
                    ->where('edition_id', $latestEdition->id)
                    ->whereDate('date', '<=', now())
                    ->latest('date')
                    ->latest('id')
                    ->first();
            }

            return Paper::with(['pages', 'edition'])
                ->where('is_published', 1)->whereHas('pages')
                ->when($edition_id, fn($q) => $q->where('edition_id', $edition_id))
                ->when($date && is_valid_date($date), fn($q) => $q->where('date', $date))
                ->latest('date')
                ->latest('id')
                ->first();
        });

        // Fallback edition & date
        if (empty($edition_id) && $paper) {
            $edition_id = $paper->edition->id;
        }
        $date = $paper->date ?? $date ?? now()->format('Y-m-d');

        // Pages ordered by category
        $pages = $paper
            ? $paper->pages->sortBy(fn($p) => $p->category->order)
            : collect();

        $maps = [];
        $selectedPreviewId = 0;
        $pageIndex = null;

        if ($pages->isNotEmpty()) {
            $selectedPage = $page
                ? $pages->firstWhere('id', $page)
                : $pages->first();

            if ($selectedPage) {
                $pageIndex = $selectedPage->category_id;

                $targetMap = $id
                    ? $selectedPage->maps->firstWhere('id', $id)
                    : $selectedPage->maps->firstWhere('is_visible', 1);

                if ($targetMap) {
                    $selectedMap = PageMap::with(['next', 'previous'])
                        ->select(['id', 'attachment_path', 'details', 'cropped_path', 'related_id'])
                        ->find($targetMap->id);

                    if ($selectedMap) {
                        $selectedPreviewId = $selectedMap->id;
                        if ($id) {
                            $visibleOnMobile = true;
                        }

                        // Previous
                        if ($selectedMap->previous) {
                            $maps[] = $selectedMap->previous;
                        }

                        // Current
                        $maps[] = $selectedMap;

                        // Next
                        if ($selectedMap->next) {
                            $maps[] = $selectedMap->next;
                        }
                    }
                }
            }
        }

                $settings = $this->getSettings();

        // Calculate og_image for social sharing
        $ogImage = null;
        if ($id) {
            $shareMap = PageMap::find($id);
            if ($shareMap) {
                $ogImage = route('mapView', ['id' => $shareMap->id, 'og' => 1]);
            }
        }

        if (!$ogImage && $selectedPreviewId) {
            $currentMap = collect($maps)->firstWhere('id', $selectedPreviewId);
            if ($currentMap) {
                $ogImage = route('mapView', ['id' => $currentMap->id, 'og' => 1]);
            }
        }

        if (!$ogImage && !empty($selectedPage?->attachment_path)) {
            $ogImage = page_media_path($selectedPage->attachment_path);
        }

        if (!$ogImage && !empty($settings['og_image'])) {
            $ogImage = common_media_path($settings['og_image']);
        }

        $width = (!empty($date) ? Carbon::parse($date) : Carbon::today())->lt(Carbon::create(2025, 9, 8)) ? 800 : 900;

        return view('index', [
            'paper' => $paper,
            'pages' => $pages,
            'editions' => $editions,
            'edition_id' => $edition_id,
            'date' => $date,
            'maps' => $maps,
            'previewId' => $selectedPreviewId,
            'pageId' => $selectedPage->id ?? null,
            'pageIndex' => $pageIndex,
            'visibleOnMobile' => $visibleOnMobile,
            'settings' => $settings,
            'width' => $width,
            'og_image' => $ogImage,
        ]);
    }

    public function preview(Request $request): string
    {
        $request->validate([
            'page' => 'required|integer',
            'id' => 'nullable|integer',
            'downloadable' => 'nullable|string',
            'date' => 'nullable|date',
        ]);
        $page = $request->input('page');
        $selectedView = $request->input('id');
        $downloadable = $request->input('downloadable') ?? false;
        $date = $request->input('date');

        if ($downloadable === 'true' && empty($date)) {
            abort(404);
        }

        $cacheKey = "map-{$page}-{$selectedView}-{$downloadable}-" . ($date ?? 'none');

        $map = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($page, $selectedView) {
            $query = PageMap::with('next', 'previous')
                ->select(['id', 'attachment_path', 'details', 'cropped_path', 'related_id'])
                ->where('page_id', $page);

            if (empty($selectedView)) {
                $query->where('is_visible', 1);
            } else {
                $query->where('id', $selectedView);
            }

            return $query->first();
        });

        if (empty($map)) {
            abort(404, 'Map not found');
        }

        $maps = [];
        if (!empty($map)) {
            // Recursively get all previous items
            $current = $map;
            while (!empty($current->previous)) {
                array_unshift($maps, $current->previous); // Insert at the beginning of the array
                $current = $current->previous;
            }

            // Add the current item
            $maps[] = $map;

            // Recursively get all next items
            $current = $map;
            while (!empty($current->next)) {
                $maps[] = $current->next; // Append to the end of the array
                $current = $current->next;
            }
        }
        $settings = $this->getSettings();

        if ($downloadable === 'true') {
            return view('download', compact('maps', 'date', 'settings', 'downloadable'))->toHtml();
        }

        return view('generate.preview', compact('maps', 'settings', 'date'))->toHtml();
    }

    public function pageView(Request $request): JsonResponse
    {
        $request->validate([
            'page' => 'required|integer',
        ]);

        $pageId = $request->input('page');

        $page = Page::with('maps', 'paper')->find($pageId);

        if (empty($page)) {
            abort(404);
        }

        $map = PageMap::with('next', 'previous')
            ->select(['id', 'attachment_path', 'details', 'cropped_path', 'related_id'])
            ->where('page_id', $pageId)->where('is_visible', 1)->first();

        $maps = [];
        if (!empty($map)) {
            if (!empty($map->previous)) {
                $maps[] = $map->previous;
            }
            $maps[] = $map;

            if (!empty($map->next)) {
                $maps[] = $map->next;
            }
        }

        $selectedPreviewId = 0;
        if (sizeof($maps) > 0) {
            $selectedPreviewId = $map->id;
        }
        $settings = $this->getSettings();
        $date = $page->paper->date;

        $width = (!empty($date) ? Carbon::parse($date) : Carbon::today())->lt(Carbon::create(2025, 9, 8)) ? 800 : 900;
        $preview = view('generate.preview', compact('maps', 'settings', 'date'))->toHtml();
        $page = view('generate.page', ['page' => $page, 'width' => $width])->toHtml();

        return response()->json(['preview' => $preview, 'page' => $page, 'previewId' => $selectedPreviewId]);
    }

    public function mapView(Request $request, $id)
    {
        $isOg = $request->boolean('og') || $request->query('og') == '1';
        $mapKey = config('custom.cache_keys.map') . '-' . $id;

        // Cache map object
        $map = Cache::remember($mapKey, now()->addHour(), function () use ($id) {
            return PageMap::with('page')->find($id);
        });

        if (empty($map)) {
            abort(404, 'Map not found');
        }

        $manager = new ImageManager(new Driver());
        $croppedPath = cropped_relative_path($map->cropped_path);

        // If regular image requested and cropped image already exists, return it directly
        if (!$isOg && !empty($map->cropped_path) && is_file_exists($croppedPath)) {
            $file = Storage::get($croppedPath);
            $mime = Storage::mimeType($croppedPath);

            return response($file, 200)
                ->header('Content-Type', $mime)
                ->header('Cache-Control', 'public, max-age=86400')
                ->header('Expires', gmdate("D, d M Y H:i:s", time() + 86400) . " GMT");
        }

        // Check if we can reuse existing cropped image to generate OG
        if ($isOg && !empty($map->cropped_path) && is_file_exists($croppedPath)) {
            $cropped = $manager->read(Storage::get($croppedPath));
        } else {
            // Load original image
            $imagePath = page_relative_path($map->page->attachment_path);
            if (!Storage::exists($imagePath)) {
                abort(404, "Image not found at: $imagePath");
            }

            $stream = Storage::readStream($imagePath);
            if ($stream === false) {
                abort(500, "Unable to read image stream: $imagePath");
            }

            try {
                $image = $manager->read($stream);
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }

            // Crop according to map coords
            $cropped = $image->crop(
                (int)$map->w,
                (int)$map->h,
                (int)$map->x,
                (int)$map->y
            );

            // Optional watermark
            $settings = get_settings();
            if (!empty($settings['watermark'])) {
                $watermarkPath = config('custom.media_common_path') . $settings['watermark'];
                if (Storage::exists($watermarkPath)) {
                    $watermark = $manager->read(Storage::get($watermarkPath));

                    $mainWidth = $cropped->width();
                    $maskWidth = (int)($mainWidth * 0.30);
                    $maskHeight = (int)($watermark->height() * ($maskWidth / $watermark->width()));

                    $watermark = $watermark->resize($maskWidth, $maskHeight);
                    $cropped->place($watermark, 'center', 0, 0, 15);
                }
            }

            // Save cropped image for reuse (if path defined)
            if (!empty($map->cropped_path) && !is_file_exists($map->cropped_path)) {
                upload_cropped_media((string)$cropped->toJpeg(100), $map->cropped_path);
            }
        }

        // If OG image requested, generate 1200x630 from top purely at runtime
        if ($isOg) {
            $cropped->cover(1200, 630, 'top');
            $ogEncoded = (string)$cropped->toJpeg(90);

            return response($ogEncoded, 200)
                ->header('Content-Type', 'image/jpeg')
                ->header('Cache-Control', 'public, max-age=86400')
                ->header('Expires', gmdate("D, d M Y H:i:s", time() + 86400) . " GMT");
        }

        // Encode as WebP
        $encoded = $cropped->encode(new WebpEncoder(quality: 100));

        return response($encoded, 200)
            ->header('Content-Type', $encoded->mimetype())
            ->header('Cache-Control', 'public, max-age=86400')
            ->header('Expires', gmdate("D, d M Y H:i:s", time() + 86400) . " GMT");
    }

    function getEditions()
    {
        $edition_key = config('custom.cache_keys.edition');
        if (Cache::has($edition_key)) {
            return Cache::get($edition_key);
        } else {
            $editions = Edition::query()->where('status', 1)->get();
            Cache::put($edition_key, $editions, Carbon::now()->addWeek());

            return $editions;
        }
    }

    function getSettings()
    {
        return Cache::rememberForever(
            config('custom.cache_keys.setting'),
            fn() => Setting::query()->pluck('value', 'key')->toArray()
        );
    }
}
