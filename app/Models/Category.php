<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
class Category extends Model
{
    protected $fillable = ['name', 'parent_id', 'slug', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
    protected static function booted(): void
    {
        static::saved(fn() => cache()->forget('categories.tree.v1'));
        static::deleted(fn() => cache()->forget('categories.tree.v1'));
    }
}
