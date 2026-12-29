<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $stats = [
            'posts_total' => Post::query()->count(),
            'posts_published' => Post::query()->where('is_published', true)->count(),
            'posts_draft' => Post::query()->where('is_published', false)->count(),
            'packages_total' => TourPackage::query()->count(),
            'packages_published' => TourPackage::query()->where('is_published', true)->count(),
            'packages_featured' => TourPackage::query()->where('is_featured', true)->count(),
            'galleries_total' => TourGallery::query()->count(),
            'galleries_published' => TourGallery::query()->where('is_published', true)->count(),
        ];

        if ($isAdmin) {
            $stats['programs_total'] = StudyProgram::query()->count();
            $stats['facilities_total'] = Facility::query()->count();
            $stats['hero_slides_total'] = HeroSlide::query()->count();
            $stats['pages_total'] = Page::query()->count();
            $stats['testimonials_total'] = Testimonial::query()->count();
            $stats['site_links_total'] = SiteLink::query()->count();
            $stats['users_admin'] = User::query()->where('role', User::ROLE_ADMIN)->count();
            $stats['users_editor'] = User::query()->where('role', User::ROLE_EDITOR)->count();
        }

        $recentPackages = TourPackage::query()->latest('id')->take(5)->get();
        $recentPosts = Post::query()->with('author')->latest('id')->take(5)->get();
        $recentUsers = $isAdmin ? User::query()->latest('id')->take(5)->get() : collect();

        return view('admin.dashboard', compact(
            'isAdmin',
            'stats',
            'recentPackages',
            'recentPosts',
            'recentUsers'
        ));
    }
}
