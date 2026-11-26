<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class AdjustStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return ['product_id' => ['required', 'integer', 'exists:products,id'], 'warehouse_id' => ['required', 'integer', 'exists:warehouses,id'], 'movement_type' => ['required', Rule::in(['stock_in', 'stock_out', 'reservation', 'reservation_release'])], 'quantity' => ['required', 'integer', 'min:1'], 'reference_id' => ['nullable', 'integer'], 'reference_type' => ['nullable', 'string', 'max:255'], 'note' => ['nullable', 'string', 'max:255']];
    }
}
