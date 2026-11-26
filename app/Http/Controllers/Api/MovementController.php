<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\MovementIndexRequest;
use App\Http\Resources\MovementResource;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
class MovementController extends Controller
{
    public function index(MovementIndexRequest $request, int $product)
    {
        $f = $request->validated();
        $base = StockMovement::query()->where('product_id', $product)->when(isset($f['date_from']), fn($q) => $q->whereDate('moved_at', '>=', $f['date_from']))->when(isset($f['date_to']), fn($q) => $q->whereDate('moved_at', '<=', $f['date_to']));
        $summary = (clone $base)->selectRaw("COALESCE(SUM(CASE WHEN movement_type='stock_in' THEN quantity WHEN movement_type='reservation_release' THEN quantity ELSE 0 END),0) as total_in")->selectRaw("COALESCE(SUM(CASE WHEN movement_type='stock_out' THEN quantity WHEN movement_type='reservation' THEN quantity ELSE 0 END),0) as total_out")->first();
        $page = $base->with('warehouse:id,name')->orderByDesc('moved_at')->paginate($f['per_page'] ?? 20);
        return MovementResource::collection($page)->additional(['success' => true, 'summary' => ['total_units_in' => (int) $summary->total_in, 'total_units_out' => (int) $summary->total_out, 'net_movement' => (int) $summary->total_in - (int) $summary->total_out]]);
    }
}
