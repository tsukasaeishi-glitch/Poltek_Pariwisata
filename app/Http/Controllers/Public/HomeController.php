<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $heroSlides = HeroSlide::query()->active()->get();
        $sambutan = Page::query()->where('slug', 'sambutan')->first();

        $featuredPackages = TourPackage::query()
            ->published()
            ->orderByDesc('is_featured')
            ->latest('id')
            ->take(3)
            ->get();

        $latestNews = Post::query()
            ->with('author')
            ->published()
            ->where('type', Post::TYPE_NEWS)
            ->orderByDesc('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $announcements = Post::query()
            ->published()
            ->where('type', Post::TYPE_ANNOUNCEMENT)
            ->orderByDesc('published_at')
            ->latest('id')
            ->take(4)
            ->get();

        $studyPrograms = StudyProgram::query()->orderBy('id')->take(6)->get();
        $facilities = Facility::query()->orderBy('id')->take(4)->get();

        $galleries = TourGallery::query()
            ->with('tourPackage')
            ->published()
            ->latest('id')
            ->take(6)
            ->get();

        $testimonials = Testimonial::query()->active()->take(4)->get();

        return view('public.home', compact(
            'heroSlides',
            'sambutan',
            'featuredPackages',
            'latestNews',
            'announcements',
            'studyPrograms',
            'facilities',
            'galleries',
            'testimonials'
        ));
    }
}
