<?php
namespace App\Services;
use App\Enums\MovementType;
use App\Models\{Stock, StockMovement};
use Illuminate\Support\Facades\{DB, Cache};
use Illuminate\Validation\ValidationException;
class StockAdjustmentService
{
    public function adjust(array $data): array
    {
        return DB::transaction(function () use ($data) {
            DB::table('stock')->insertOrIgnore(['product_id' => $data['product_id'], 'warehouse_id' => $data['warehouse_id'], 'quantity' => 0, 'reserved_quantity' => 0, 'created_at' => now(), 'updated_at' => now()]);
            $stock = Stock::query()->where('product_id', $data['product_id'])->where('warehouse_id', $data['warehouse_id'])->lockForUpdate()->firstOrFail();
            $type = MovementType::from($data['movement_type']);
            $qty = (int) $data['quantity'];
            $quantity = $stock->quantity;
            $reserved = $stock->reserved_quantity;
            $available = $quantity - $reserved;
            switch ($type) {
                case MovementType::STOCK_IN:
                    $quantity += $qty;
                    break;
                case MovementType::STOCK_OUT:
                    if ($available < $qty)
                        throw ValidationException::withMessages(['quantity' => ['Insufficient available stock for this operation.']]);
                    $quantity -= $qty;
                    break;
                case MovementType::RESERVATION:
                    if ($available < $qty)
                        throw ValidationException::withMessages(['quantity' => ['Insufficient available stock to reserve.']]);
                    $reserved += $qty;
                    break;
                case MovementType::RESERVATION_RELEASE:
                    if ($reserved < $qty)
                        throw ValidationException::withMessages(['quantity' => ['Release quantity exceeds reserved stock.']]);
                    $reserved -= $qty;
                    break;
            }$stock->update(['quantity' => $quantity, 'reserved_quantity' => $reserved]);
            StockMovement::create(['product_id' => $stock->product_id, 'warehouse_id' => $stock->warehouse_id, 'movement_type' => $type->value, 'quantity' => $qty, 'reference_id' => $data['reference_id'] ?? null, 'reference_type' => $data['reference_type'] ?? null, 'note' => $data['note'] ?? null, 'moved_at' => now()]);
            DB::afterCommit(fn() => Cache::tags(['inventory-stock'])->flush()); // Flush only after the stock transaction commits.
            return ['stock' => $stock->fresh(['product', 'warehouse']), 'available_quantity' => $quantity - $reserved];
        }, 3);
    }
}
