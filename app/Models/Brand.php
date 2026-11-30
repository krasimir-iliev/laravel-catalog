<?php

namespace App\Models;

use App\Traits\DateScopes;
use App\Traits\SerializeDate;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends BaseModel
{
    use SoftDeletes, SerializeDate, DateScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'slug',
    ];

    /**
     * The user who owns the brand.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The models that belong to the brand.
     */
    public function models(): HasMany
    {
        return $this->hasMany(Model::class);
    }
}
