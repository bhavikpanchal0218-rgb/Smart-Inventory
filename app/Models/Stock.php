<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
class Stock extends Model
{
    protected $table = 'stock';
    protected $fillable = ['product_id', 'warehouse_id', 'quantity', 'reserved_quantity'];
    protected $casts = ['quantity' => 'integer', 'reserved_quantity' => 'integer'];
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
