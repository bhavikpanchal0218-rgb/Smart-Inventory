<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Models\{Product, Category};
use Illuminate\Support\Facades\{Cache, DB};
class ProductController extends Controller
{
    public function index(ProductIndexRequest $request)
    {
        $f = $request->validated();
        ksort($f);
        $key = 'products.list.' . sha1(json_encode($f));
        $page = Cache::tags(['inventory-stock'])->get($key);
        if (!$page) {
            $q = Product::query()->active()->with(['category:id,name', 'stocks.warehouse:id,name']);
            if (isset($f['category_id'])) {
                $ids = [$f['category_id']];
                $front = $ids;
                while ($front) {
                    $front = Category::whereIn('parent_id', $front)->pluck('id')->all();
                    $ids = array_merge($ids, $front);
                }
                $q->whereIn('category_id', $ids);
            }
            if (isset($f['warehouse_id']))
                $q->whereHas('stocks', fn($s) => $s->where('warehouse_id', $f['warehouse_id']));
            if (!empty($f['available']))
                $q->whereHas('stocks', fn($s) => $s->when(isset($f['warehouse_id']), fn($x) => $x->where('warehouse_id', $f['warehouse_id']))->whereColumn('quantity', '>', 'reserved_quantity'));
            if (isset($f['min_price']))
                $q->where('base_price', '>=', $f['min_price']);
            if (isset($f['max_price']))
                $q->where('base_price', '<=', $f['max_price']);
            if (isset($f['search']))
                $q->where(fn($x) => $x->where('name', 'like', '%' . $f['search'] . '%')->orWhere('sku', 'like', '%' . $f['search'] . '%'));
            $sort = $f['sort'] ?? 'name';
            $dir = $f['direction'] ?? 'asc';
            if ($sort === 'price')
                $q->orderBy('base_price', $dir);
            elseif ($sort === 'available_stock')
                $q->addSelect(['available_stock' => DB::table('stock')->selectRaw('COALESCE(SUM(quantity-reserved_quantity),0)')->whereColumn('stock.product_id', 'products.id')])->orderBy('available_stock', $dir);
            else
                $q->orderBy('name', $dir);
            $page = $q->paginate($f['per_page'] ?? 20);
            if ($page->count())
                Cache::tags(['inventory-stock'])->put($key, $page, now()->addMinutes(5));
        }
        return ProductResource::collection($page)->additional(['success' => true]);
    }
}
