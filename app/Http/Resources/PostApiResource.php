<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PostApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $gallery = collect($this->gallery ?? [])
            ->filter()
            ->map(fn (string $path): string => Storage::disk('public')->url($path))
            ->values()
            ->all();

        $ogImage = $this->og_image_url;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'featured_image' => $this->featured_image,
            'featured_image_url' => $this->featured_image ? Storage::disk('public')->url($this->featured_image) : null,
            'gallery' => $gallery,
            'tags' => $this->tags ?? [],
            'is_featured' => (bool) $this->is_featured,
            'reading_time' => $this->reading_time,
            'views_count' => (int) $this->views_count,
            'published_at' => $this->published_at?->toIso8601String(),
            'category' => $this->whenLoaded('category', fn () => $this->category ? new BlogCategoryResource($this->category) : null),
            'author' => $this->whenLoaded('author', fn () => $this->author ? [
                'id' => $this->author->id,
                'name' => $this->author->name,
            ] : null),
            'seo' => [
                'meta_title' => $this->seo_title,
                'meta_description' => $this->seo_description,
                'meta_keywords' => $this->meta_keywords,
                'og_image_url' => $ogImage ? Storage::disk('public')->url($ogImage) : null,
                'is_indexable' => (bool) $this->is_indexable,
            ],
        ];
    }
}
