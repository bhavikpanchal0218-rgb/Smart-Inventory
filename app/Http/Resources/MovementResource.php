<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class MovementResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['id' => $this->id, 'movement_type' => $this->movement_type, 'quantity' => $this->quantity, 'warehouse' => ['id' => $this->warehouse_id, 'name' => $this->warehouse?->name], 'note' => $this->note, 'moved_at' => $this->moved_at];
    }
}
