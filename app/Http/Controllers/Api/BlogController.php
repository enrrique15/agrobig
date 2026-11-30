<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogCategoryResource;
use App\Http\Resources\PostApiResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * GET /api/blog
     * Listado paginado de artículos publicados con filtros opcionales.
     */
    public function index(Request $request)
    {
        $request->validate([
            'category' => 'nullable|string|max:255',
            'search' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:100',
            'featured' => 'nullable|boolean',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        $perPage = (int) $request->input('per_page', 12);

        $query = Post::published()
            ->with(['category', 'author'])
            ->latestPublished();

        if ($request->filled('category')) {
            $query->inCategorySlug((string) $request->input('category'));
        }

        if ($request->filled('search')) {
            $query->search((string) $request->input('search'));
        }

        if ($request->filled('tag')) {
            $query->whereJsonContains('tags', (string) $request->input('tag'));
        }

        if ($request->boolean('featured')) {
            $query->featured();
        }

        return PostApiResource::collection($query->paginate($perPage));
    }

    /**
     * GET /api/blog/categorias
     * Listado de categorías activas del blog con conteo de artículos publicados.
     */
    public function categories()
    {
        $categories = Category::forBlog()
            ->active()
            ->ordered()
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->get();

        return BlogCategoryResource::collection($categories);
    }

    /**
     * GET /api/blog/categoria/{slug}
     * Resuelve estrictamente una categoría de tipo blog por slug y devuelve sus artículos.
     */
    public function byCategory(Request $request, string $slug)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        $category = Category::forBlog()
            ->active()
            ->where('slug', $slug)
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->firstOrFail();

        $perPage = (int) $request->input('per_page', 12);

        $posts = Post::published()
            ->where('category_id', $category->id)
            ->with(['category', 'author'])
            ->latestPublished()
            ->paginate($perPage);

        return PostApiResource::collection($posts)->additional([
            'category' => new BlogCategoryResource($category),
        ]);
    }

    /**
     * GET /api/blog/{slug}
     * Detalle de un artículo publicado por slug y artículos relacionados.
     */
    public function show(string $slug)
    {
        $post = Post::published()
            ->with(['category', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $post->increment('views_count');

        $related = Post::published()
            ->with(['category', 'author'])
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
            ->latestPublished()
            ->limit(3)
            ->get();

        return (new PostApiResource($post))->additional([
            'related_posts' => PostApiResource::collection($related),
        ]);
    }
}
