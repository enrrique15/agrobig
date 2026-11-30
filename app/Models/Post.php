<?php

namespace App\Models;

use App\Enums\CategoryType;
use App\Enums\PostStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'gallery',
        'tags',
        'status',
        'is_featured',
        'published_at',
        'views_count',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'is_indexable',
    ];

    protected $appends = [
        'reading_time',
        'seo_title',
        'seo_description',
        'og_image_url',
    ];

    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'gallery' => 'array',
            'tags' => 'array',
            'is_featured' => 'boolean',
            'is_indexable' => 'boolean',
            'published_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $post): void {
            if (empty($post->author_id) && Auth::check()) {
                $post->author_id = Auth::id();
            }

            if (empty($post->slug) && ! empty($post->title)) {
                $post->slug = static::generateUniqueSlug($post->title);
            }

            if ($post->status === PostStatus::PUBLISHED && empty($post->published_at)) {
                $post->published_at = now();
            }
        });

        static::updating(function (self $post): void {
            if (empty($post->slug) && ! empty($post->title)) {
                $post->slug = static::generateUniqueSlug($post->title, $post->id);
            }

            if ($post->isDirty('status') && $post->status === PostStatus::PUBLISHED && empty($post->published_at)) {
                $post->published_at = now();
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'articulo';
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PostStatus::PUBLISHED)
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', PostStatus::DRAFT);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', PostStatus::ARCHIVED);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeInCategorySlug(Builder $query, string $slug): Builder
    {
        return $query->whereHas('category', function (Builder $categoryQuery) use ($slug): void {
            $categoryQuery
                ->where('type', CategoryType::BLOG->value)
                ->where('slug', $slug);
        });
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term): void {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('excerpt', 'like', "%{$term}%")
                ->orWhere('content', 'like', "%{$term}%");
        });
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function isPublished(): bool
    {
        return $this->status === PostStatus::PUBLISHED
            && ($this->published_at === null || $this->published_at->isPast());
    }

    public function getReadingTimeAttribute(): int
    {
        $text = strip_tags(($this->content ?? '') . ' ' . ($this->excerpt ?? ''));
        $words = str_word_count($text);

        return max(1, (int) ceil($words / 200));
    }

    public function getSeoTitleAttribute(): string
    {
        return ! empty($this->meta_title) ? $this->meta_title : ($this->title ?? '');
    }

    public function getSeoDescriptionAttribute(): string
    {
        if (! empty($this->meta_description)) {
            return $this->meta_description;
        }

        $source = ! empty($this->excerpt) ? $this->excerpt : ($this->content ?? '');

        return Str::limit(trim((string) preg_replace('/\s+/', ' ', strip_tags($source))), 160);
    }

    public function getOgImageUrlAttribute(): ?string
    {
        return $this->og_image ?: $this->featured_image;
    }
}
