<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Services\ImageStorageService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __construct(
        private readonly SlugService $slugService,
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);
        $q = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($q !== '', fn ($qb) => $qb->whereLike('name', '%'.addcslashes($q, '%_\\').'%', caseSensitive: false))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('programs', 'q'));
    }

    public function create(): View
    {
        Gate::authorize('create', StudyProgram::class);

        return view('admin.study-programs.form', [
            'program' => new StudyProgram(['degree_level' => 'D4', 'accreditation' => 'Unggul']),
            'isEdit' => false,
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->slugService->generate(StudyProgram::class, $data['name']);
        $data['image'] = $request->hasFile('image')
            ? $this->imageStorage->store($request->file('image'), 'programs')
            : null;

        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $study_program): View
    {
        Gate::authorize('update', $study_program);

        return view('admin.study-programs.form', [
            'program' => $study_program,
            'isEdit' => true,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $study_program): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->imageStorage->replace($request->file('image'), $study_program->image, 'programs');

        $study_program->update($data);

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $study_program): RedirectResponse
    {
        Gate::authorize('delete', $study_program);

        $oldImage = $study_program->image;
        $study_program->delete();
        $this->imageStorage->delete($oldImage);

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
