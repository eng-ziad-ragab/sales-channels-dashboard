<?php
namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_number'     => 'required|string|unique:orders,order_number',
            'sales_channel'    => 'required|string',
            'customer_name'    => 'nullable|string',
            'customer_email'   => 'nullable|email',
            'items'            => 'required|array|min:1',
            'items.*.sku'      => 'required|string|exists:products,sku',
            'items.*.quantity' => 'required|integer|min:1',
        ];
    }
    
}
