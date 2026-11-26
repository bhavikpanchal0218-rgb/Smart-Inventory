<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\{InventorySummaryResource, LowStockResource};
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache, DB};
class InventoryController extends Controller
{
    public function summary()
    {
        $rows = Cache::tags(['inventory-stock'])->get('inventory.summary.v1');
        if ($rows === null) {
            $highest = fn() => DB::table('stock')->whereColumn('stock.product_id', 'products.id')->orderByDesc('quantity')->orderBy('warehouse_id')->limit(1);
            $q = Product::query()->leftJoin('stock as s', 's.product_id', '=', 'products.id')->select('products.id', 'products.name', 'products.sku')->selectRaw('COALESCE(SUM(s.quantity),0) as total_quantity')->selectRaw('COALESCE(SUM(s.reserved_quantity),0) as total_reserved')->selectRaw('COALESCE(SUM(s.quantity-s.reserved_quantity),0) as available_quantity')->selectSub((clone $highest())->select('warehouse_id'), 'highest_warehouse')->selectSub(DB::table('stock')->join('warehouses', 'warehouses.id', '=', 'stock.warehouse_id')->whereColumn('stock.product_id', 'products.id')->orderByDesc('stock.quantity')->orderBy('stock.warehouse_id')->limit(1)->select('warehouses.name'), 'highest_warehouse_name')->selectSub((clone $highest())->select('quantity'), 'highest_warehouse_quantity')->groupBy('products.id', 'products.name', 'products.sku')->get();
            $rows = $q;
            if ($rows->isNotEmpty())
                Cache::tags(['inventory-stock'])->put('inventory.summary.v1', $rows, now()->addMinutes(5));
        }
        return InventorySummaryResource::collection($rows)->additional(['success' => true]);
    }
    public function lowStock(Request $request)
    {
        $threshold = $request->validate(['threshold' => ['nullable', 'integer', 'min:0', 'max:1000000']])['threshold'] ?? 10;
        $key = 'inventory.low-stock.v1.' . $threshold;
        $rows = Cache::tags(['inventory-stock'])->get($key);
        if ($rows === null) {
            $rows = DB::table('stock')->join('products', 'products.id', '=', 'stock.product_id')->join('warehouses', 'warehouses.id', '=', 'stock.warehouse_id')->whereRaw('(stock.quantity-stock.reserved_quantity) < ?', [$threshold])->orderByRaw('(stock.quantity-stock.reserved_quantity) asc')->select('products.id as product_id', 'products.name as product_name', 'products.sku', 'warehouses.id as warehouse_id', 'warehouses.name as warehouse_name', 'stock.quantity', 'stock.reserved_quantity', DB::raw('(stock.quantity-stock.reserved_quantity) as available_quantity'))->get();
            if ($rows->isNotEmpty())
                Cache::tags(['inventory-stock'])->put($key, $rows, now()->addMinutes(5));
        }
        return LowStockResource::collection($rows)->additional(['success' => true]);
    }
}
