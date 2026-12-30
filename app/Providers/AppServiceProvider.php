<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Evaluation;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Neighborhood;
use App\Models\News;
use App\Models\Setting;
use App\Models\User;
use App\Observers\EventObserver;
use App\Policies\AnnouncementPolicy;
use App\Policies\EvaluationPolicy;
use App\Policies\EventPolicy;
use App\Policies\GalleryPolicy;
use App\Policies\MemberPolicy;
use App\Policies\NeighborhoodPolicy;
use App\Policies\NewsPolicy;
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
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Neighborhood::class, NeighborhoodPolicy::class);
        Gate::policy(Member::class, MemberPolicy::class);
        Gate::policy(News::class, NewsPolicy::class);
        Gate::policy(Event::class, EventPolicy::class);
        Gate::policy(Announcement::class, AnnouncementPolicy::class);
        Gate::policy(Gallery::class, GalleryPolicy::class);
        Gate::policy(Evaluation::class, EvaluationPolicy::class);
        Gate::policy(Setting::class, SettingPolicy::class);

        Event::observe(EventObserver::class);
    }
}
