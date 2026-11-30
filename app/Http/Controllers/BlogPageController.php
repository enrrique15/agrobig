<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogPageController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderListing($request);
    }

    public function category(Request $request, string $slug): View
    {
        $activeCategory = Category::forBlog()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderListing($request, $activeCategory);
    }

    public function show(string $slug): View
    {
        $post = Post::published()
            ->with(['category', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $post->increment('views_count');

        $categories = Category::forBlog()
            ->active()
            ->ordered()
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->get();

        $recentPosts = Post::published()
            ->with('category')
            ->where('id', '!=', $post->id)
            ->latestPublished()
            ->limit(5)
            ->get();

        $relatedPosts = Post::published()
            ->with(['category', 'author'])
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
            ->latestPublished()
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'categories', 'recentPosts', 'relatedPosts'));
    }

    protected function renderListing(Request $request, ?Category $activeCategory = null): View
    {
        $search = trim((string) $request->input('q', ''));
        $tag = trim((string) $request->input('tag', ''));

        $query = Post::published()
            ->with(['category', 'author'])
            ->latestPublished();

        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        }

        if ($search !== '') {
            $query->search($search);
        }

        if ($tag !== '') {
            $query->whereJsonContains('tags', $tag);
        }

        $featuredPost = null;
        if (! $activeCategory && $search === '' && $tag === '' && (int) $request->input('page', 1) === 1) {
            $featuredPost = Post::published()
                ->with(['category', 'author'])
                ->featured()
                ->latestPublished()
                ->first();

            if ($featuredPost) {
                $query->where('id', '!=', $featuredPost->id);
            }
        }

        $posts = $query->paginate(9)->withQueryString();

        $categories = Category::forBlog()
            ->active()
            ->ordered()
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->get();

        return view('blog.index', compact(
            'posts',
            'featuredPost',
            'categories',
            'activeCategory',
            'search',
            'tag',
        ));
    }
}
