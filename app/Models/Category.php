<?php

namespace App\Models;

use App\Traits\DateScopes;
use App\Traits\SerializeDate;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Category extends Model
{
    use SoftDeletes, SerializeDate, DateScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parent_id',
        'user_id',
        'name',
        'slug',
    ];

    /**
     * The parent category of this category.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * The user who created this category.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The child categories of this category.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * The products assigned to this category.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get all related category IDs in a given direction ('up' = parents, 'down' = children)
     */
    protected function relatedCategoryIds(string $direction = 'up'): Collection
    {
        $joinCondition = $direction === 'down' ? 'c.parent_id = ct.id' : 'ct.parent_id = c.id';

        $sql = "
        WITH RECURSIVE category_tree AS (
            SELECT id, parent_id, id as start_id FROM categories WHERE id = ?
            UNION ALL
            SELECT c.id, c.parent_id, ct.start_id FROM categories c
                JOIN category_tree ct ON {$joinCondition}
        )
        SELECT id FROM category_tree";

        return collect(DB::select($sql, [$this->id]))->pluck('id');
    }

    /**
     * Get parent category IDs.
     */
    public function parentCategoryIds(): Collection
    {
        return $this->relatedCategoryIds('up');
    }

    /**
     * Get all parent categories including this one using CTE.
     */
    public function parentCategories(): EloquentCollection
    {
        $ids = $this->parentCategoryIds();

        return self::whereIn('id', $ids)->get();
    }

    /**
     * Get child category IDs.
     */
    public function childrenCategoryIds(): Collection
    {
        return $this->relatedCategoryIds('down');
    }

    /**
     * Get all child categories recursively using CTE.
     */
    public function childrenCategories(): EloquentCollection
    {
        $ids = $this->childrenCategoryIds();

        return self::whereIn('id', $ids)->get();
    }

    /**
     * Get parent categories from a set of start IDs.
     */
    public static function pageParentCategories(Collection $startIds): EloquentCollection
    {
        if ($startIds->isEmpty()) {
            return new EloquentCollection();
        }

        $startPlaceholders = $startIds->map(fn() => '?')->implode(',');

        $query = "
        WITH RECURSIVE category_tree AS (
            SELECT id, parent_id, id as start_id FROM categories WHERE id IN ({$startPlaceholders})
            UNION ALL
            SELECT c.id, c.parent_id, ct.start_id FROM categories c
                JOIN category_tree ct ON ct.parent_id = c.id
        )
        SELECT DISTINCT id FROM category_tree WHERE parent_id IS NULL";

        $ids = collect(DB::select($query, $startIds->toArray()))->pluck('id');

        return self::whereIn('id', $ids)->get();
    }

    /**
     * Get child categories from a set of start IDs stopping at given stop IDs.
     */
    public static function pageChildrenCategories(Collection $startIds, Collection $stopIds): EloquentCollection
    {
        if ($startIds->isEmpty() || $stopIds->isEmpty()) {
            return new EloquentCollection();
        }

        $startPlaceholders = $startIds->map(fn() => '?')->implode(',');
        $stopPlaceholders = $stopIds->map(fn() => '?')->implode(',');

        $query = "
        WITH RECURSIVE category_tree AS (
            SELECT id, parent_id, id as start_id FROM categories WHERE id IN ({$startPlaceholders})
            UNION ALL
            SELECT c.id, c.parent_id, ct.start_id FROM categories c
                JOIN category_tree ct ON ct.parent_id = c.id
                    WHERE ct.id NOT IN ({$stopPlaceholders})
        )
        SELECT DISTINCT id FROM category_tree WHERE id IN ({$stopPlaceholders})";

        $bindings = [
            ...$startIds->toArray(),
            ...$stopIds->toArray(),
            ...$stopIds->toArray()
        ];

        $ids = collect(DB::select($query, $bindings))->pluck('id');

        return self::whereIn('id', $ids)->get();
    }
}
