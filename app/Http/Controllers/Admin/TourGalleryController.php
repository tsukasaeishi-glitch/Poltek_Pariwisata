<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TourGalleryRequest;
use App\Models\TourGallery;
use App\Models\TourPackage;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TourGalleryController extends Controller
{
    public function __construct(
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', TourGallery::class);

        $q = trim((string) $request->query('q', ''));
        $packageId = $request->query('tour_package_id', '');
        $status = (string) $request->query('status', '');

        $galleries = TourGallery::query()
            ->with('tourPackage')
            ->when(is_numeric($packageId), fn ($qb) => $qb->where('tour_package_id', (int) $packageId))
            ->when($packageId === 'umum', fn ($qb) => $qb->whereNull('tour_package_id'))
            ->when($status === 'published', fn ($qb) => $qb->where('is_published', true))
            ->when($status === 'draft', fn ($qb) => $qb->where('is_published', false))
            ->when($q !== '', function ($qb) use ($q) {
                $escaped = addcslashes($q, '%_\\');
                $qb->where(function ($sub) use ($escaped) {
                    $sub->whereLike('title', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('caption', "%{$escaped}%", caseSensitive: false);
                });
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $packages = TourPackage::query()->orderBy('title')->get();

        return view('admin.tour-galleries.index', compact('galleries', 'packages', 'q', 'packageId', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('create', TourGallery::class);

        return view('admin.tour-galleries.form', [
            'gallery' => new TourGallery(['is_published' => true]),
            'packages' => TourPackage::query()->orderBy('title')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(TourGalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $path = $this->imageStorage->store($request->file('image'), 'galleries');

        TourGallery::query()->create([
            'tour_package_id' => $data['tour_package_id'] ?? null,
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'image_path' => $path,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.tour-galleries.index')
            ->with('success', 'Foto galeri wisata berhasil ditambahkan.');
    }

    public function edit(TourGallery $tour_gallery): View
    {
        Gate::authorize('update', $tour_gallery);

        return view('admin.tour-galleries.form', [
            'gallery' => $tour_gallery,
            'packages' => TourPackage::query()->orderBy('title')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(TourGalleryRequest $request, TourGallery $tour_gallery): RedirectResponse
    {
        $data = $request->validated();
        $path = $this->imageStorage->replace(
            $request->file('image'),
            $tour_gallery->image_path,
            'galleries'
        );

        $tour_gallery->update([
            'tour_package_id' => $data['tour_package_id'] ?? null,
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'image_path' => $path,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.tour-galleries.index')
            ->with('success', 'Foto galeri wisata berhasil diperbarui.');
    }

    public function destroy(TourGallery $tour_gallery): RedirectResponse
    {
        Gate::authorize('delete', $tour_gallery);

        $oldImage = $tour_gallery->image_path;
        $tour_gallery->delete();
        $this->imageStorage->delete($oldImage);

        return redirect()->route('admin.tour-galleries.index')
            ->with('success', 'Foto galeri wisata berhasil dihapus.');
    }
}
