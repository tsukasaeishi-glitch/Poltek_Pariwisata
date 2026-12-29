<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($q !== '', function ($query) use ($q) {
                $escaped = addcslashes($q, '%_\\');
                $query->where(function ($sub) use ($escaped) {
                    $sub->whereLike('name', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('summary', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('degree_level', "%{$escaped}%", caseSensitive: false);
                });
            })
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.study-programs.index', compact('programs', 'q'));
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::query()->where('slug', $slug)->firstOrFail();

        $relatedPackages = TourPackage::query()
            ->published()
            ->orderByDesc('is_featured')
            ->take(3)
            ->get();

        return view('public.study-programs.show', compact('program', 'relatedPackages'));
    }
}
