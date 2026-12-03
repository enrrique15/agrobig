<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'badge',
        'title',
        'description',
        'background_image',
        'buttons',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'buttons' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $slider): void {
            if (empty($slider->sort_order)) {
                $slider->sort_order = ((int) static::max('sort_order')) + 1;
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query, string $direction = 'asc'): Builder
    {
        return $query->orderBy('sort_order', $direction)->orderBy('id', 'asc');
    }
}
