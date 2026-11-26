<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class InventorySummaryResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['product_id' => $this->id, 'product_name' => $this->name, 'sku' => $this->sku, 'total_quantity' => (int) $this->total_quantity, 'total_reserved' => (int) $this->total_reserved, 'available_quantity' => (int) $this->available_quantity, 'zero_stock' => (int) $this->total_quantity === 0, 'highest_stock_warehouse' => $this->highest_warehouse ? ['id' => $this->highest_warehouse, 'name' => $this->highest_warehouse_name, 'quantity' => (int) $this->highest_warehouse_quantity] : null];
    }
}
