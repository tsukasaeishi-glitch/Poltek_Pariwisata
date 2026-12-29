<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', SiteLink::class);
        $links = SiteLink::query()->orderBy('category')->orderBy('sort_order')->paginate(12);

        return view('admin.site-links.index', compact('links'));
    }

    public function create(): View
    {
        Gate::authorize('create', SiteLink::class);

        return view('admin.site-links.form', [
            'link' => new SiteLink(['category' => 'Sistem Informasi', 'sort_order' => 1]),
            'categories' => SiteLink::CATEGORIES,
            'isEdit' => false,
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        SiteLink::query()->create($data);

        return redirect()->route('admin.site-links.index')
            ->with('success', 'Tautan situs berhasil ditambahkan.');
    }

    public function edit(SiteLink $site_link): View
    {
        Gate::authorize('update', $site_link);

        return view('admin.site-links.form', [
            'link' => $site_link,
            'categories' => SiteLink::CATEGORIES,
            'isEdit' => true,
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $site_link): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $site_link->update($data);

        return redirect()->route('admin.site-links.index')
            ->with('success', 'Tautan situs berhasil diperbarui.');
    }

    public function destroy(SiteLink $site_link): RedirectResponse
    {
        Gate::authorize('delete', $site_link);
        $site_link->delete();

        return redirect()->route('admin.site-links.index')
            ->with('success', 'Tautan situs berhasil dihapus.');
    }
}
