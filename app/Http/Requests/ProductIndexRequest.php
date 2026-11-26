<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return ['category_id' => ['nullable', 'integer', 'exists:categories,id'], 'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'], 'available' => ['nullable', 'boolean'], 'min_price' => ['nullable', 'numeric', 'min:0'], 'max_price' => ['nullable', 'numeric', 'gte:min_price'], 'search' => ['nullable', 'string', 'max:100'], 'sort' => ['nullable', 'in:name,price,available_stock'], 'direction' => ['nullable', 'in:asc,desc'], 'per_page' => ['nullable', 'integer', 'min:1', 'max:100']];
    }
}
