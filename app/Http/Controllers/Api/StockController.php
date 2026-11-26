<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdjustStockRequest;
use App\Http\Resources\StockAdjustmentResource;
use App\Services\StockAdjustmentService;
class StockController extends Controller
{
    public function adjust(AdjustStockRequest $request, StockAdjustmentService $service)
    {
        $result = $service->adjust($request->validated());
        return (new StockAdjustmentResource($result))->additional(['success' => true, 'message' => 'Stock updated successfully.']);
    }
}
