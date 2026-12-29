<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function __construct(
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', HeroSlide::class);
        $slides = HeroSlide::query()->orderBy('sort_order')->latest('id')->paginate(10);

        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create(): View
    {
        Gate::authorize('create', HeroSlide::class);

        return view('admin.hero-slides.form', [
            'slide' => new HeroSlide(['sort_order' => 1, 'is_active' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->imageStorage->store($request->file('image'), 'hero');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Slide hero berhasil ditambahkan.');
    }

    public function edit(HeroSlide $hero_slide): View
    {
        Gate::authorize('update', $hero_slide);

        return view('admin.hero-slides.form', [
            'slide' => $hero_slide,
            'isEdit' => true,
        ]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $hero_slide): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->imageStorage->replace($request->file('image'), $hero_slide->image, 'hero');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        $hero_slide->update($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Slide hero berhasil diperbarui.');
    }

    public function destroy(HeroSlide $hero_slide): RedirectResponse
    {
        Gate::authorize('delete', $hero_slide);

        $oldImage = $hero_slide->image;
        $hero_slide->delete();
        $this->imageStorage->delete($oldImage);

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Slide hero berhasil dihapus.');
    }
}
