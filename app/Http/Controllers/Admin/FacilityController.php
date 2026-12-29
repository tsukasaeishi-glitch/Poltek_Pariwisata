<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Services\ImageStorageService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __construct(
        private readonly SlugService $slugService,
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);
        $q = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($q !== '', fn ($qb) => $qb->whereLike('name', '%'.addcslashes($q, '%_\\').'%', caseSensitive: false))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'q'));
    }

    public function create(): View
    {
        Gate::authorize('create', Facility::class);

        return view('admin.facilities.form', [
            'facility' => new Facility(),
            'isEdit' => false,
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->slugService->generate(Facility::class, $data['name']);
        $data['image'] = $request->hasFile('image')
            ? $this->imageStorage->store($request->file('image'), 'facilities')
            : null;

        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas praktik berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        Gate::authorize('update', $facility);

        return view('admin.facilities.form', [
            'facility' => $facility,
            'isEdit' => true,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->imageStorage->replace($request->file('image'), $facility->image, 'facilities');

        $facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas praktik berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility);

        $oldImage = $facility->image;
        $facility->delete();
        $this->imageStorage->delete($oldImage);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas praktik berhasil dihapus.');
    }
}
