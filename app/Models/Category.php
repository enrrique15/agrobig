<?php

namespace App\Models;

use App\Enums\CategoryType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'type',
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'sort_order',
        'is_active',
        'is_featured',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'type' => CategoryType::class,
            'parent_id' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $category): void {
            if (empty($category->type)) {
                $category->type = CategoryType::PRODUCT;
            }

            $typeValue = $category->type instanceof CategoryType
                ? $category->type->value
                : (string) $category->type;

            if (empty($category->slug) && ! empty($category->name)) {
                $category->slug = static::generateUniqueSlug($category->name, $typeValue);
            }

            if (empty($category->sort_order)) {
                $category->sort_order = ((int) static::where('type', $typeValue)->max('sort_order')) + 1;
            }
        });

        static::updating(function (self $category): void {
            if (empty($category->slug) && ! empty($category->name)) {
                $typeValue = $category->type instanceof CategoryType
                    ? $category->type->value
                    : (string) ($category->type ?: CategoryType::PRODUCT->value);

                $category->slug = static::generateUniqueSlug($category->name, $typeValue, $category->id);
            }
        });
    }

    public static function generateUniqueSlug(
        string $name,
        CategoryType|string $type = CategoryType::PRODUCT,
        ?int $ignoreId = null
    ): string {
        $typeValue = $type instanceof CategoryType ? $type->value : $type;
        $baseSlug = Str::slug($name) ?: 'categoria';
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::query()
                ->where('type', $typeValue)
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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->ordered();
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeOfType(Builder $query, CategoryType|string $type): Builder
    {
        $value = $type instanceof CategoryType ? $type->value : $type;

        return $query->where('type', $value);
    }

    public function scopeForProducts(Builder $query): Builder
    {
        return $query->ofType(CategoryType::PRODUCT);
    }

    public function scopeForBlog(Builder $query): Builder
    {
        return $query->ofType(CategoryType::BLOG);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered(Builder $query, string $direction = 'asc'): Builder
    {
        return $query->orderBy('sort_order', $direction)->orderBy('name', 'asc');
    }
}
