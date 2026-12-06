<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use JetBrains\PhpStorm\NoReturn;

class ResizerController extends Controller
{
    public function resize($source, Request $request): void
    {
        $width = max(1, (int)$request->input('width'));
        $height = $request->input('height') ? max(1, (int)$request->input('height')) : null;
        $q = min(100, max(1, (int)$request->input('q', 100)));

        $relativePath = page_relative_path($source);

        if (!Storage::exists($relativePath)) {
            $this->sendBlankImage();
        }

        try {
            $manager = new ImageManager(new Driver());
            $stream = Storage::readStream($relativePath);

            if ($stream === false) {
                $this->sendBlankImage();
            }

            $image = $manager->read($stream);
            fclose($stream);

            if (!$height) {
                $height = (int)round(($image->height() / $image->width()) * $width);
            }

            $image->scaleDown($width, $height);

            // Ensure exact size
            if ($image->width() !== $width || $image->height() !== $height) {
                $image->resize($width, $height);
            }

            // Encode to WebP
            $encoded = $image->encode(new WebpEncoder(quality: $q));

            // Headers for caching
            header("Content-Type: " . $encoded->mimetype());
            header("Cache-Control: public, max-age=86400");
            header("Expires: " . gmdate("D, d M Y H:i:s", time() + 86400) . " GMT");

            echo $encoded;

        } catch (\Throwable $e) {
            $this->sendBlankImage();
        }
    }


    #[NoReturn] private function sendBlankImage(): void
    {
        header('Content-Type: image/png');
        echo base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/wcAAwAB/oc6hAAAAABJRU5ErkJggg==');
        exit;
    }
}