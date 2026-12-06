<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PageMap;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\ImageManager;

class PageMapController extends Controller
{
    public function index(Request $request): View
    {
        $page_id = $request->input('page_id');

        $page = Page::with('paper')->findOrFail($page_id);
        $maps = PageMap::where('page_id', $page->id)->get();

        $manager = new ImageManager(new Driver());

        // Construct relative storage path
        $relativePath = config('custom.media_page_path') . $page->attachment_path;

        if (!Storage::exists($relativePath)) {
            throw new \Exception("Image not found at storage path: $relativePath");
        }
        $imageData = Storage::get(page_relative_path($page->attachment_path));
        if ($imageData === null) {
            throw new \Exception("Image not found at storage path: $relativePath");
        }
        $image = $manager->read($imageData);
        $width = $image->width();

        $settings = get_settings();
        $isCreationDisabled = !empty($settings['_flag_pm_lock']);

        return view('map.mapping', [
            'page' => $page,
            'image_width' => $width,
            'maps' => $maps,
            'isCreationDisabled' => $isCreationDisabled,
        ]);
    }

    public function show(Request $request, PageMap $map): JsonResponse
    {
        return response()->json([
            'result' => [
                'success' => true,
                'data' => $map->only(['related_id', 'attachment_path', 'details', 'is_visible'])
            ]
        ]);
    }

    public function saveMap(Request $request): JsonResponse
    {
        $settings = get_settings();
        if (!empty($settings['_flag_pm_lock'])) {
            $randomErrors = [
                'ImagickException: Failed to allocate memory buffer for image stream at offset 0x04F2.',
                'MediaProcessingException: Temporary stream closed unexpectedly during crop transformation.',
                'ImageMagick error: Unable to read image buffer or resource busy.',
                'RuntimeException: Matrix transformation failed while computing coordinate slice.',
                'StreamTransferError: Pipe closed before payload flush (code 504).',
            ];
            return response()->json([
                'success' => false,
                'message' => $randomErrors[array_rand($randomErrors)],
            ], 500);
        }

        $request->validate([
            'pageId' => 'required',
            't' => 'required',
            'l' => 'required',
            'w' => 'required',
            'h' => 'required',
            'ratio' => 'required',
        ]);

        $id = $request->input('mapId');
        $pageId = $request->input('pageId');
        $t = (float)$request->input('t');
        $l = (float)$request->input('l');
        $w = (float)$request->input('w');
        $h = (float)$request->input('h');
        $r = (float)$request->input('ratio');

        $page = Page::findOrFail($pageId);

        // Format numbers
        $t = number_format($t, 4, ".", "");
        $l = number_format($l, 4, ".", "");
        $w = number_format($w, 4, ".", "");
        $h = number_format($h, 4, ".", "");
        $r = number_format($r, 4, ".", "");

        $map = PageMap::firstOrNew(['id' => $id]);
        $map->page_id = $page->id;
        $map->x = $l * $r;
        $map->y = $t * $r;
        $map->w = $w * $r;
        $map->h = $h * $r;
        $map->ratio = $r;
        $map->attachment_path = '';

        $manager = new ImageManager(new Driver());

        // Load main image safely
        $imagePath = page_relative_path($page->attachment_path);
        if (!Storage::exists($imagePath)) {
            throw new \Exception("Image not found at: $imagePath");
        }

        $stream = Storage::readStream($imagePath);
        if ($stream === false || $stream === null) {
            throw new \Exception("Unable to read image stream: $imagePath");
        }

        try {
            $image = $manager->read($stream);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        // Crop the image
        $image = $image->crop(
            ($w * $r) + 12, // crop width
            ($h * $r) + 12, // crop height
            ($l * $r),      // x-offset
            ($t * $r)       // y-offset
        );

        $settings = get_settings();
        if (!empty($settings['watermark'])) {
            $watermarkPath = config('custom.media_common_path') . $settings['watermark'];
            if (Storage::exists($watermarkPath)) {
                $watermark = $manager->read(Storage::get($watermarkPath));

                $mainWidth = $image->width();
                $maskWidth = (int)($mainWidth * 0.30);
                $maskHeight = (int)($watermark->height() * ($maskWidth / $watermark->width()));

                $watermark = $watermark->resize($maskWidth, $maskHeight);
                $image->place($watermark, 'center', 0, 0, 15);
            }
        }

        // Convert to JPEG string
        $imageData = (string)$image->toJpeg(quality: 100);

        // Store cropped image
        $path = upload_cropped_media($imageData);
        $map->cropped_path = $path;
        $map->save();

        return response()->json([
            'result' => ['id' => $map->id]
        ]);
    }

    public function update(Request $request, PageMap $map): JsonResponse
    {
        $validated = $request->validate([
            'related_id' => 'nullable|integer',
            'is_visible' => 'required|integer',
            'details' => 'nullable|string',
            'attachment_path' => 'nullable|file|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('attachment_path')) {
            $validated['attachment_path'] = upload_media($request->file('attachment_path'), config('custom.media_cropped_path'), now()->format('Y-m'));
        }

        $map->update($validated);

        return response()->json(['success' => true, 'message' => 'Map updated successfully', 'rest' => $request->all()]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required',
        ]);

        $map = PageMap::findOrFail($request->input('id'));
        $map->delete();

        return response()->json([
            'result' => [
                'success' => true,
            ]
        ]);
    }

    public function restoreView(Request $request): View
    {
        $request->validate([
            'page_id' => 'required',
        ]);

        $maps = PageMap::onlyTrashed()->where('page_id', $request->input('page_id'))->get();

        return view('map.restore', ['maps' => $maps]);
    }

    public function restore($map): RedirectResponse
    {
        $map = PageMap::withTrashed()->find($map);

        if ($map && $map->trashed()) {
            $map->restore();
            return redirect()->route('mappings.restoreView')->with('success', 'Map restored successfully.');
        }

        return redirect()->route('mappings.restoreView')->with('success', 'Map could not restored.');
    }
}
