<?php

namespace App\Models;

use App\Traits\DateScopes;
use App\Traits\SerializeDate;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Model extends BaseModel
{
    use SoftDeletes, SerializeDate, DateScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'brand_id',
        'user_id',
        'name',
        'slug',
    ];

    /**
     * The brand this model belongs to.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class)->withTrashed();
    }

    /**
     * The user who created this model.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The products associated with this model.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_model', 'model_id', 'product_id');
    }
}
