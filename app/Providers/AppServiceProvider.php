<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Edition;
use App\Models\Page;
use App\Models\Paper;
use App\Models\Setting;
use App\Models\User;
use App\Policies\CategoryPolicy;
use App\Policies\EditionPolicy;
use App\Policies\PagePolicy;
use App\Policies\PaperPolicy;
use App\Policies\SettingPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        set_settings_cache();

        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Edition::class, EditionPolicy::class);
        Gate::policy(Paper::class, PaperPolicy::class);
        Gate::policy(Page::class, PagePolicy::class);
        Gate::policy(Setting::class, SettingPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
