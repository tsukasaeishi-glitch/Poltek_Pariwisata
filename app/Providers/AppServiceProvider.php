<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\TourGallery;
use App\Models\TourPackage;
use App\Models\User;
use App\Policies\AdminOnlyPolicy;
use App\Policies\PostPolicy;
use App\Policies\TourGalleryPolicy;
use App\Policies\TourPackagePolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(TourPackage::class, TourPackagePolicy::class);
        Gate::policy(TourGallery::class, TourGalleryPolicy::class);
        Gate::policy(HeroSlide::class, AdminOnlyPolicy::class);
        Gate::policy(Page::class, AdminOnlyPolicy::class);
        Gate::policy(StudyProgram::class, AdminOnlyPolicy::class);
        Gate::policy(Facility::class, AdminOnlyPolicy::class);
        Gate::policy(Testimonial::class, AdminOnlyPolicy::class);
        Gate::policy(SiteLink::class, AdminOnlyPolicy::class);

        View::composer(['layouts.public', 'components.layouts.public'], function ($view) {
            $footerLinks = collect();
            try {
                if (Schema::hasTable('site_links')) {
                    $footerLinks = SiteLink::query()
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get()
                        ->groupBy('category');
                }
            } catch (Throwable) {
                $footerLinks = collect();
            }

            $view->with('footerLinks', $footerLinks);
        });
    }
}
