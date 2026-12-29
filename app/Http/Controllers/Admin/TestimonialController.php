<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Testimonial::class);
        $testimonials = Testimonial::query()->latest('id')->paginate(10);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        Gate::authorize('create', Testimonial::class);

        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['is_active' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['avatar'] = $request->hasFile('avatar')
            ? $this->imageStorage->store($request->file('avatar'), 'testimonials')
            : null;
        $data['is_active'] = $request->boolean('is_active');

        Testimonial::query()->create($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        Gate::authorize('update', $testimonial);

        return view('admin.testimonials.form', [
            'testimonial' => $testimonial,
            'isEdit' => true,
        ]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated();
        $data['avatar'] = $this->imageStorage->replace($request->file('avatar'), $testimonial->avatar, 'testimonials');
        $data['is_active'] = $request->boolean('is_active');

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('delete', $testimonial);

        $oldAvatar = $testimonial->avatar;
        $testimonial->delete();
        $this->imageStorage->delete($oldAvatar);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }
}
