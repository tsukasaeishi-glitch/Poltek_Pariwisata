<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SiteLink;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourPackageController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');
        if (! array_key_exists($category, TourPackage::CATEGORIES)) {
            $category = '';
        }

        $duration = trim((string) $request->query('duration', ''));
        if ($duration !== '' && ! in_array($duration, TourPackage::DURATIONS, true)) {
            $duration = '';
        }

        $priceMinRaw = $request->query('price_min');
        $priceMaxRaw = $request->query('price_max');
        $quotaMinRaw = $request->query('quota_min');

        $priceMin = is_numeric($priceMinRaw) && (float) $priceMinRaw >= 0 ? (float) $priceMinRaw : null;
        $priceMax = is_numeric($priceMaxRaw) && (float) $priceMaxRaw >= 0 ? (float) $priceMaxRaw : null;
        $quotaMin = is_numeric($quotaMinRaw) && (int) $quotaMinRaw >= 0 ? (int) $quotaMinRaw : null;

        $sort = (string) $request->query('sort', '');

        $query = TourPackage::query()
            ->published()
            ->when($category !== '', fn ($qb) => $qb->where('category', $category))
            ->when($duration !== '', fn ($qb) => $qb->where('duration', $duration))
            ->when($priceMin !== null, fn ($qb) => $qb->where('price', '>=', $priceMin))
            ->when($priceMax !== null, fn ($qb) => $qb->where('price', '<=', $priceMax))
            ->when($quotaMin !== null, fn ($qb) => $qb->where('quota', '>=', $quotaMin))
            ->when($q !== '', function ($qb) use ($q) {
                $escaped = addcslashes($q, '%_\\');
                $qb->where(function ($sub) use ($escaped) {
                    $sub->whereLike('title', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('destination', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('summary', "%{$escaped}%", caseSensitive: false);
                });
            });

        if ($sort === 'termurah') {
            $query->orderBy('price')->latest('id');
        } elseif ($sort === 'termahal') {
            $query->orderByDesc('price')->latest('id');
        } elseif ($sort === 'terbaru') {
            $query->latest('id');
        } else {
            $query->orderByDesc('is_featured')->latest('id');
        }

        $packages = $query->paginate(9)->withQueryString();

        return view('public.tour-packages.index', [
            'packages' => $packages,
            'categories' => TourPackage::CATEGORIES,
            'durations' => TourPackage::DURATIONS,
            'filters' => [
                'q' => $q,
                'category' => $category,
                'duration' => $duration,
                'price_min' => $priceMin,
                'price_max' => $priceMax,
                'quota_min' => $quotaMin,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $package = TourPackage::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $galleries = $package->galleries()
            ->published()
            ->latest('id')
            ->get();

        $educationContacts = SiteLink::query()
            ->where('category', 'Kontak Edukasi')
            ->orderBy('sort_order')
            ->get();

        $relatedPackages = TourPackage::query()
            ->published()
            ->where('category', $package->category)
            ->whereKeyNot($package->id)
            ->orderByDesc('is_featured')
            ->latest('id')
            ->take(3)
            ->get();

        return view('public.tour-packages.show', compact(
            'package',
            'galleries',
            'educationContacts',
            'relatedPackages'
        ));
    }
}
