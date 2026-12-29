<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Services\ImageStorageService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        private readonly SlugService $slugService,
        private readonly ImageStorageService $imageStorage
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $q = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        $posts = Post::query()
            ->with('author')
            ->when(array_key_exists($type, Post::TYPES), fn ($qb) => $qb->where('type', $type))
            ->when($status === 'published', fn ($qb) => $qb->where('is_published', true))
            ->when($status === 'draft', fn ($qb) => $qb->where('is_published', false))
            ->when($q !== '', function ($qb) use ($q) {
                $escaped = addcslashes($q, '%_\\');
                $qb->where(function ($sub) use ($escaped) {
                    $sub->whereLike('title', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('category', "%{$escaped}%", caseSensitive: false);
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'q', 'type', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view('admin.posts.form', [
            'post' => new Post([
                'type' => Post::TYPE_NEWS,
                'category' => 'Akademik',
                'is_published' => true,
            ]),
            'types' => Post::TYPES,
            'categories' => Post::DEFAULT_CATEGORIES,
            'isEdit' => false,
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isPublished = $request->boolean('is_published');

        $publishedAt = $data['published_at'] ?? null;
        if ($isPublished && empty($publishedAt)) {
            $publishedAt = now();
        }

        $thumbnail = $request->hasFile('thumbnail')
            ? $this->imageStorage->store($request->file('thumbnail'), 'posts')
            : null;

        Post::query()->create([
            'type' => $data['type'],
            'category' => $data['category'] ?? null,
            'title' => $data['title'],
            'slug' => $this->slugService->generate(Post::class, $data['title']),
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'thumbnail' => $thumbnail,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
            'author_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Publikasi berita/pengumuman berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('admin.posts.form', [
            'post' => $post,
            'types' => Post::TYPES,
            'categories' => Post::DEFAULT_CATEGORIES,
            'isEdit' => true,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $isPublished = $request->boolean('is_published');

        $publishedAt = $data['published_at'] ?? $post->published_at;
        if ($isPublished && empty($publishedAt)) {
            $publishedAt = now();
        }

        $thumbnail = $this->imageStorage->replace(
            $request->file('thumbnail'),
            $post->thumbnail,
            'posts'
        );

        $post->update([
            'type' => $data['type'],
            'category' => $data['category'] ?? null,
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'thumbnail' => $thumbnail,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Publikasi berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $oldThumb = $post->thumbnail;
        $post->delete();
        $this->imageStorage->delete($oldThumb);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Publikasi berita/pengumuman berhasil dihapus.');
    }
}
