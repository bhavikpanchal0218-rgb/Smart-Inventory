<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Category, Product, Warehouse, Stock, StockMovement};
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $root = Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $sub = Category::create(['name' => 'Computers', 'slug' => 'computers', 'parent_id' => $root->id]);
        Category::create(['name' => 'Laptops', 'slug' => 'laptops', 'parent_id' => $sub->id]);
        Category::create(['name' => 'Accessories', 'slug' => 'accessories']);
        Category::create(['name' => 'Inactive Parent', 'slug' => 'inactive-parent', 'is_active' => false]);
        Category::create(['name' => 'Active Child', 'slug' => 'active-child', 'parent_id' => 5]);
        $warehouses = [];
        foreach ([['Central Warehouse', 'Ahmedabad'], ['West Warehouse', 'Surat'], ['North Warehouse', 'Vadodara']] as [$name, $city])
            $warehouses[] = Warehouse::create(compact('name', 'city'));
        $products = [];
        for ($i = 1; $i <= 50; $i++)
            $products[] = Product::create(['category_id' => [$root->id, $sub->id, 3, 4][($i - 1) % 4], 'name' => 'Inventory Product ' . $i, 'sku' => 'SKU-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT), 'description' => 'Sample seeded product ' . $i, 'base_price' => rand(100, 50000) / 100, 'is_active' => true]);
        foreach ($products as $i => $p) {
            foreach ($warehouses as $j => $w) {
                if ($i % 7 === 0)
                    continue;
                $qty = ($i % 11 === 0) ? 0 : rand(5, 150);
                Stock::create(['product_id' => $p->id, 'warehouse_id' => $w->id, 'quantity' => $qty, 'reserved_quantity' => min($qty, rand(0, min(10, $qty)))]);
            }
        }
        $types = ['stock_in', 'stock_out', 'reservation', 'reservation_release'];
        for ($i = 0; $i < 200; $i++) {
            $p = $products[array_rand($products)];
            $w = $warehouses[array_rand($warehouses)];
            StockMovement::create(['product_id' => $p->id, 'warehouse_id' => $w->id, 'movement_type' => $types[array_rand($types)], 'quantity' => rand(1, 20), 'note' => 'Seeded movement', 'moved_at' => now()->subDays(rand(0, 90))]);
        }
    }
}
