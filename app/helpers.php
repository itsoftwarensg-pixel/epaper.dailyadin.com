<?php

use App\Models\Edition;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use WideImage\WideImage;

if (!function_exists('site_url')) {
    function site_url($path): string
    {
        return env('MAIN_DOMAIN') . ltrim($path, '/');
    }
}

if (!function_exists('assets_path')) {
    function assets_path($path): string
    {
        return env('ASSET_PATH') . ltrim($path, '/');
    }
}

if (!function_exists('common_media_path')) {
    function common_media_path($path): string
    {
        return asset(env('MEDIA_BASE_PATH') . config('custom.media_common_path') . $path);
    }
}

if (!function_exists('cropped_media_path')) {
    function cropped_media_path($path): string
    {
        return asset(env('MEDIA_BASE_PATH') . config('custom.media_cropped_path') . $path);
    }
}

if (!function_exists('cropped_relative_path')) {
    function cropped_relative_path($path): string
    {
        return config('custom.media_cropped_path') . $path;
    }
}

if (!function_exists('page_media_path')) {
    function page_media_path($path): string
    {
        return asset(env('MEDIA_BASE_PATH') . config('custom.media_page_path') . $path);
    }
}

if (!function_exists('page_relative_path')) {
    function page_relative_path($path): string
    {
        return config('custom.media_page_path') . $path;
    }
}

if (!function_exists('page_thumb_media_path')) {
    function page_thumb_media_path($path): string
    {
        return asset(env('MEDIA_BASE_PATH') . config('custom.media_page_path') . 'thumb/' . $path);
    }
}

if (!function_exists('upload_media')) {
    function upload_media($file, $directory, $additional_directory = '', $generate_thumb = false): string
    {
        $file_name = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $timestamp = now()->timestamp;

        $base_name = substr($file_name, 0, strrpos($file_name, "."));
        $base_name = Str::slug($base_name);

        $updated_file_name = (!empty($additional_directory) ? $additional_directory . '/' : '') . "{$base_name}_{$timestamp}.{$extension}";

        $finalPath = $directory . $updated_file_name;

        Storage::put($finalPath, file_get_contents($file), 'public');

        if ($generate_thumb) {
            $wide_image = WideImage::load(page_media_path($updated_file_name));
            $wide_image = $wide_image->resize(120, 160);
            $wide_image = $wide_image->asString('jpeg');

            Storage::put($directory . 'thumb/' . $updated_file_name, $wide_image, 'public');
        }

        return $updated_file_name;
    }
}

if (!function_exists('generate_unique_file_name')) {
    function generate_unique_file_name(): string
    {
        $timestamp = time();
        $randomString = generate_random_string(4);
        return date('Y-m') . '/cropped-' . $timestamp . '-' . $randomString . '.jpeg';
    }
}

if (!function_exists('generate_random_string')) {
    function generate_random_string($length = 8): string
    {
        try {
            return bin2hex(random_bytes($length / 2));
        } catch (Exception $e) {
            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $charactersLength = strlen($characters);
            $randomString = '';
            for ($i = 0; $i < $length; $i++) {
                $randomString .= $characters[mt_rand(0, $charactersLength - 1)];
            }
            return $randomString;
        }
    }
}

if (!function_exists('upload_cropped_media')) {
    function upload_cropped_media($file, $file_name = null): string
    {
        if (empty($file_name)) {
            $file_name = generate_unique_file_name();
        }

        $finalPath = config('custom.media_cropped_path') . $file_name;
        Storage::put($finalPath, $file, 'public');

        return $file_name;
    }
}

if (!function_exists('is_file_exists')) {
    function is_file_exists($path): string
    {
        return Storage::exists($path);
    }
}

if (!function_exists('get_file_with_type')) {
    function get_file_with_type($path): array
    {
        $file = Storage::get($path);
        $type = Storage::mimeType($path);

        return ['file' => $file, 'type' => $type];
    }
}

if (!function_exists('convert_date_en_to_bn')) {
    function convert_date_en_to_bn($date, string $format = 'j F, Y', bool $withDay = false): string
    {
        $days = [
            'Sunday' => 'রবিবার',
            'Monday' => 'সোমবার',
            'Tuesday' => 'মঙ্গলবার',
            'Wednesday' => 'বুধবার',
            'Thursday' => 'বৃহস্পতিবার',
            'Friday' => 'শুক্রবার',
            'Saturday' => 'শনিবার'
        ];

        $months = [
            'January' => 'জানুয়ারি',
            'February' => 'ফেব্রুয়ারি',
            'March' => 'মার্চ',
            'April' => 'এপ্রিল',
            'May' => 'মে',
            'June' => 'জুন',
            'July' => 'জুলাই',
            'August' => 'আগস্ট',
            'September' => 'সেপ্টেম্বর',
            'October' => 'অক্টোবর',
            'November' => 'নভেম্বর',
            'December' => 'ডিসেম্বর'
        ];

        $digits = [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯'
        ];

        // Normalize to DateTime
        if (!$date instanceof DateTime) {
            $date = new DateTime($date);
        }

        // Prepare format string
        $formatStr = $withDay ? 'l, ' . $format : $format;

        // English formatted date first
        $enDate = $date->format($formatStr);

        // Replace with Bangla day/month and numbers
        $bnDate = str_replace(array_keys($days), array_values($days), $enDate);
        $bnDate = str_replace(array_keys($months), array_values($months), $bnDate);
        $bnDate = str_replace(array_keys($digits), array_values($digits), $bnDate);

        return $bnDate;
    }
}

if (!function_exists('number_en_to_bn')) {
    function number_en_to_bn($value): string
    {
        $digits = [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯'
        ];

        return str_replace(array_keys($digits), array_values($digits), $value);
    }
}

if (!function_exists('is_valid_date')) {
    function is_valid_date($date, $format = 'Y-m-d'): bool
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}

if (!function_exists('get_settings')) {
    function get_settings()
    {
        $setting_key = config('custom.cache_keys.setting');
        if (Cache::has($setting_key)) {
            return Cache::get($setting_key);
        } else {
            $settings = Setting::pluck('value', 'key')->toArray();
            Cache::forever($setting_key, $settings);

            return $settings;
        }
    }
}

if (!function_exists('get_settings_cached_data')) {
    function get_settings_cached_data()
    {
        return Cache::get(config('custom.cache_keys.setting'));
    }
}

if (!function_exists('set_settings_cache')) {
    function set_settings_cache(): void
    {
        $setting_key = config('custom.cache_keys.setting');
        if (!Cache::has($setting_key)) {
            $settings = Setting::pluck('value', 'key')->toArray();
            Cache::forever($setting_key, $settings);
        }
    }
}