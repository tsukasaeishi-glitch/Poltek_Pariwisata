<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourGalleryController extends Controller
{
    public function index(Request $request): View
    {
        $paketSlug = trim((string) $request->query('paket', ''));
        $packageIdParam = $request->query('tour_package_id');

        $selectedPackage = null;
        if ($paketSlug !== '') {
            $selectedPackage = TourPackage::query()->where('slug', $paketSlug)->first();
        } elseif (is_numeric($packageIdParam)) {
            $selectedPackage = TourPackage::query()->find((int) $packageIdParam);
        }

        $galleries = TourGallery::query()
            ->with('tourPackage')
            ->published()
            ->when($selectedPackage !== null, fn ($q) => $q->where('tour_package_id', $selectedPackage->id))
            ->when($paketSlug !== '' && $selectedPackage === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $filterPackages = TourPackage::query()
            ->whereHas('galleries', fn ($q) => $q->where('is_published', true))
            ->orWhere('is_published', true)
            ->orderBy('title')
            ->get();

        $lightboxItems = $galleries->getCollection()->map(function (TourGallery $g) {
            return [
                'id' => $g->id,
                'title' => $g->title,
                'caption' => $g->caption ?? '',
                'image_url' => $g->image_url,
                'package_title' => $g->tourPackage?->title ?? 'Galeri Umum',
                'package_url' => ($g->tourPackage && $g->tourPackage->is_published)
                    ? route('paket-wisata.show', $g->tourPackage->slug)
                    : null,
            ];
        })->values();

        return view('public.tour-galleries.index', compact(
            'galleries',
            'filterPackages',
            'selectedPackage',
            'paketSlug',
            'lightboxItems'
        ));
    }
}
