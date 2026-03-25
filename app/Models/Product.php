<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'content',
        'price',
        'in_stock',
        'category_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'in_stock' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeCategoryId(Builder $query, $categoryId): Builder
    {
        if (!$categoryId) {
            return $query;
        }

        $categoryIds = is_array($categoryId) ? $categoryId : Category::getAllDescendantIdsWithSelf($categoryId);

        return $query->whereIn('category_id', $categoryIds);
    }

    public function scopeInStock(Builder $query, ?bool $inStock): Builder
    {
        return $inStock === null ? $query : $query->where('in_stock', $inStock);
    }

    public function scopeApplyFilters(Builder $query, array $filters): Builder
    {
        return $query
            ->categoryId($filters['category_id'] ?? null)
            ->inStock($filters['in_stock'] ?? null);
    }

    public function scopeApplySort(Builder $query, ?string $sort = null): Builder
    {
        // Можно расширить сортировку по разным полям
        return $query->orderBy($sort ?: 'id');
    }
}
