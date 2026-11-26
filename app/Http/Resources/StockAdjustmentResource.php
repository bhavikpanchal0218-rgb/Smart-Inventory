<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class StockAdjustmentResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['product_id' => $this['stock']->product_id, 'warehouse_id' => $this['stock']->warehouse_id, 'quantity' => $this['stock']->quantity, 'reserved_quantity' => $this['stock']->reserved_quantity, 'available_quantity' => $this['available_quantity']];
    }
}
