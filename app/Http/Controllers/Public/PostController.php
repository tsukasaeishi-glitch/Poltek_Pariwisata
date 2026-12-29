<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderList($request, null);
    }

    public function announcements(Request $request): View
    {
        return $this->renderList($request, Post::TYPE_ANNOUNCEMENT);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->with('author')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::query()
            ->with('author')
            ->published()
            ->where('type', $post->type)
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $latestAnnouncements = Post::query()
            ->published()
            ->where('type', Post::TYPE_ANNOUNCEMENT)
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('public.posts.show', compact('post', 'relatedPosts', 'latestAnnouncements'));
    }

    private function renderList(Request $request, ?string $forcedType): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = $forcedType ?? (string) $request->query('type', '');
        if (! array_key_exists($type, Post::TYPES)) {
            $type = '';
        }
        $category = trim((string) $request->query('category', ''));

        $posts = Post::query()
            ->with('author')
            ->published()
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($q !== '', function ($query) use ($q) {
                $escaped = addcslashes($q, '%_\\');
                $query->where(function ($sub) use ($escaped) {
                    $sub->whereLike('title', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('excerpt', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('content', "%{$escaped}%", caseSensitive: false);
                });
            })
            ->orderByDesc('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Post::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $isAnnouncementPage = $forcedType === Post::TYPE_ANNOUNCEMENT;

        return view('public.posts.index', compact(
            'posts',
            'categories',
            'q',
            'type',
            'category',
            'isAnnouncementPage'
        ));
    }
}
