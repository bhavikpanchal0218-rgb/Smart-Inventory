<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Database\Eloquent\Builder;
class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'sku', 'description', 'base_price', 'is_active'];
    protected $casts = ['base_price' => 'decimal:2', 'is_active' => 'boolean'];
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }
    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }
}
