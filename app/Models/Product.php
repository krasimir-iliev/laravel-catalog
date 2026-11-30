<?php

namespace App\Models;

use App\Traits\DateScopes;
use App\Traits\SerializeDate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends BaseModel
{
    use SoftDeletes, SerializeDate, DateScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'user_id',
        'name',
        'slug',
        'price',
        'stock',
        'description',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * The category this product belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    /**
     * The user who created this product.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The models associated with this product.
     */
    public function models(): BelongsToMany
    {
        return $this->belongsToMany(Model::class, 'product_model', 'product_id', 'model_id');
    }

    /**
     * All images for this product ordered by position (and id to ensure deterministic order).
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position')->orderBy('id');
    }

    /**
     * The first image for this product ordered by position (and id as fallback).
     */
    public function firstImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderBy('position')->orderBy('id');
    }

    /**
     * Scope a query to only include active products.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Delete all associated images from storage when the product is force deleted.
     */
    protected static function booted(): void
    {
        static::forceDeleting(function (Product $product) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->path);
            }
        });
    }
}
