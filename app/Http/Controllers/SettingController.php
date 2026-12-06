<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        Gate::authorize('viewAny', Setting::class);

        $settings = Setting::pluck('value', 'key')->toArray();

        return view('setting.edit', ['settings' => $settings]);
    }

    public function update(Request $request): RedirectResponse
    {
        Gate::authorize('update', Setting::class);

        $basicSettings = $request->validate([
            'site_name' => 'nullable|string',
            'site_description' => 'nullable|string',
            'logo' => 'nullable|image|max:300',
            'watermark' => 'nullable|image|max:300',
            'favicon' => 'nullable|image|max:100',
        ]);

        $socialSettings = $request->validate([
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'og_image' => 'nullable|image|max:400',
            'facebook_link' => 'nullable|string',
            'twitter_link' => 'nullable|string',
            'youtube_link' => 'nullable|string',
            'instagram_link' => 'nullable|string',
            'rss_link' => 'nullable|string',
        ]);

        $serviceSettings = $request->validate([
            'ga4_id' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $basicSettings['logo'] = upload_media($request->file('logo'), config('custom.media_common_path'));
        }
        if ($request->hasFile('watermark')) {
            $basicSettings['watermark'] = upload_media($request->file('watermark'), config('custom.media_common_path'));
        }
        if ($request->hasFile('favicon')) {
            $basicSettings['favicon'] = upload_media($request->file('favicon'), config('custom.media_common_path'));
        }

        if ($request->hasFile('og_image')) {
            $socialSettings['og_image'] = upload_media($request->file('og_image'), config('custom.media_common_path'));
        }

        $this->updateSettings($basicSettings, 'basic_settings');
        $this->updateSettings($socialSettings, 'social_settings');
        $this->updateSettings($serviceSettings, 'service_settings');

        Cache::forget(config('custom.cache_keys.setting'));

        return redirect()->route('settings.edit')->with('status', 'settings-updated');
    }

    private function updateSettings(array $settings, $type): void
    {
        foreach ($settings as $key => $value) {
            if ($value !== null) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value, 'type' => $type]
                );
            }
        }
    }
}
