<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TourPackageRequest;
use App\Models\TourPackage;
use App\Services\ImageStorageService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TourPackageController extends Controller
{
    public function __construct(
        private readonly SlugService $slugService,
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', TourPackage::class);

        $q = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');
        $status = (string) $request->query('status', '');

        $packages = TourPackage::query()
            ->withCount('galleries')
            ->when(array_key_exists($category, TourPackage::CATEGORIES), fn ($qb) => $qb->where('category', $category))
            ->when($status === 'published', fn ($qb) => $qb->where('is_published', true))
            ->when($status === 'draft', fn ($qb) => $qb->where('is_published', false))
            ->when($q !== '', function ($qb) use ($q) {
                $escaped = addcslashes($q, '%_\\');
                $qb->where(function ($sub) use ($escaped) {
                    $sub->whereLike('title', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('destination', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('slug', "%{$escaped}%", caseSensitive: false);
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tour-packages.index', [
            'packages' => $packages,
            'categories' => TourPackage::CATEGORIES,
            'q' => $q,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', TourPackage::class);

        return view('admin.tour-packages.form', [
            'package' => new TourPackage([
                'duration' => '1 Hari',
                'quota' => 20,
                'is_published' => true,
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => '', 'description' => ''],
                ],
                'facilities_included' => ['Tiket masuk & pemandu edukasi', 'Modul belajar & sertifikat'],
            ]),
            'categories' => TourPackage::CATEGORIES,
            'durations' => TourPackage::DURATIONS,
            'isEdit' => false,
        ]);
    }

    public function store(TourPackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->slugService->generate(TourPackage::class, $data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['cover_image'] = $this->imageStorage->store($request->file('cover_image'), 'packages');

        TourPackage::query()->create($data);

        return redirect()->route('admin.tour-packages.index')
            ->with('success', 'Paket wisata edukasi berhasil disimpan.');
    }

    public function edit(TourPackage $tour_package): View
    {
        Gate::authorize('update', $tour_package);

        return view('admin.tour-packages.form', [
            'package' => $tour_package,
            'categories' => TourPackage::CATEGORIES,
            'durations' => TourPackage::DURATIONS,
            'isEdit' => true,
        ]);
    }

    public function update(TourPackageRequest $request, TourPackage $tour_package): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['cover_image'] = $this->imageStorage->replace(
            $request->file('cover_image'),
            $tour_package->cover_image,
            'packages'
        );

        $tour_package->update($data);

        return redirect()->route('admin.tour-packages.index')
            ->with('success', 'Paket wisata edukasi berhasil diperbarui.');
    }

    public function destroy(TourPackage $tour_package): RedirectResponse
    {
        Gate::authorize('delete', $tour_package);

        $oldCover = $tour_package->cover_image;

        DB::transaction(function () use ($tour_package) {
            $tour_package->galleries()->update(['tour_package_id' => null]);
            $tour_package->delete();
        });

        $this->imageStorage->delete($oldCover);

        return redirect()->route('admin.tour-packages.index')
            ->with('success', 'Paket wisata edukasi berhasil dihapus.');
    }
}
