<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PageMap;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Intervention\Image\Exceptions\DecoderException;
use Intervention\Image\ImageManager;
use RuntimeException;
use Throwable;

class PageMapController extends Controller
{
    public function index(Request $request): View
    {
        $page_id = $request->input('page_id');

        $page = Page::with('paper')->findOrFail($page_id);
        $maps = PageMap::where('page_id', $page->id)->get();

        return view('map.mapping', [
            'page' => $page,
            'maps' => $maps,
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
        $validated = $request->validate([
            'pageId' => 'required|integer',
            'mapId' => 'nullable|integer',
            't' => 'required|numeric|min:0',
            'l' => 'required|numeric|min:0',
            'w' => 'required|numeric|gt:0',
            'h' => 'required|numeric|gt:0',
            'ratio' => 'required|numeric|gt:0',
        ]);

        $page = Page::findOrFail($validated['pageId']);
        $map = isset($validated['mapId'])
            ? $page->maps()->findOrFail($validated['mapId'])
            : new PageMap(['page_id' => $page->id, 'attachment_path' => '']);

        $ratio = (float) $validated['ratio'];
        $map->fill([
            'x' => $validated['l'] * $ratio,
            'y' => $validated['t'] * $ratio,
            'w' => $validated['w'] * $ratio,
            'h' => $validated['h'] * $ratio,
            'ratio' => $ratio,
        ]);

        $manager = extension_loaded('imagick') ? ImageManager::imagick() : ImageManager::gd();
        $stream = Storage::readStream(page_relative_path($page->attachment_path));
        if (!is_resource($stream)) {
            throw ValidationException::withMessages(['pageId' => 'The newspaper page image is missing or unreadable.']);
        }

        try {
            $image = $manager->read($stream);
        } catch (DecoderException $exception) {
            report($exception);
            throw ValidationException::withMessages(['pageId' => 'The newspaper page image could not be decoded.']);
        } finally {
            fclose($stream);
        }

        if (!is_finite($ratio) || !is_finite($map->x) || !is_finite($map->y)
            || $map->x >= $image->width() || $map->y >= $image->height()
            || $map->w < 1 || $map->h < 1 || $map->w > $image->width() || $map->h > $image->height()) {
            throw ValidationException::withMessages(['w' => 'The mapping must fit within the newspaper page image.']);
        }

        // Retain the existing 12 source-pixel crop padding.
        $image = $image->crop(
            (int) ($map->w + 12),
            (int) ($map->h + 12),
            (int) $map->x,
            (int) $map->y,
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

        $imageData = (string) $image->toJpeg(quality: 100);
        $map->cropped_path = now()->format('Y-m') . '/cropped-' . Str::uuid() . '.jpeg';
        $cropPath = cropped_relative_path($map->cropped_path);
        if (!Storage::put($cropPath, $imageData, 'public')) {
            throw new RuntimeException('The mapping crop could not be saved.');
        }

        try {
            $map->save();
        } catch (Throwable $exception) {
            Storage::delete($cropPath);
            throw $exception;
        }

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
