<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()->orderBy('id')->paginate(9)->withQueryString();

        return view('public.facilities.index', compact('facilities'));
    }

    public function show(string $slug): View
    {
        $facility = Facility::query()->where('slug', $slug)->firstOrFail();
        $otherFacilities = Facility::query()
            ->whereKeyNot($facility->id)
            ->orderBy('id')
            ->take(3)
            ->get();

        return view('public.facilities.show', compact('facility', 'otherFacilities'));
    }
}
