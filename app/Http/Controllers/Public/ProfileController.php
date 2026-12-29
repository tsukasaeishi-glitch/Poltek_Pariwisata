<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $sambutan = Page::query()->where('slug', 'sambutan')->first();
        $visiMisi = Page::query()->where('slug', 'visi-misi')->first();

        return view('public.profile.index', compact('sambutan', 'visiMisi'));
    }

    public function show(string $slug): View
    {
        if (! array_key_exists($slug, Page::ALLOWED_SLUGS)) {
            abort(404);
        }

        $page = Page::query()->where('slug', $slug)->first();

        return view('public.profile.show', [
            'slug' => $slug,
            'page' => $page,
            'fallbackTitle' => Page::ALLOWED_SLUGS[$slug],
        ]);
    }
}
