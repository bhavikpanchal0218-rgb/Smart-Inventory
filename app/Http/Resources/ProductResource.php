<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'sku' => $this->sku, 'description' => $this->description, 'base_price' => $this->base_price, 'category' => ['id' => $this->category->id, 'name' => $this->category->name], 'stocks' => $this->whenLoaded('stocks', fn() => $this->stocks->map(fn($s) => ['warehouse_id' => $s->warehouse_id, 'warehouse' => $s->warehouse?->name, 'quantity' => $s->quantity, 'reserved_quantity' => $s->reserved_quantity, 'available_quantity' => $s->quantity - $s->reserved_quantity]))];
    }
}
