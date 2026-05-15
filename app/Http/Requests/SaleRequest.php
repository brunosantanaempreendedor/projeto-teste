<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $items = collect($this->input('items', []))
            ->filter(function ($item) {
                if (!is_array($item)) {
                    return false;
                }

                return filled($item['product_id'] ?? null)
                    || filled($item['quantity'] ?? null)
                    || filled($item['unit_price'] ?? null);
            })
            ->values()
            ->all();

        $installments = collect($this->input('installments', []))
            ->filter(function ($installment) {
                if (!is_array($installment)) {
                    return false;
                }

                return filled($installment['due_date'] ?? null)
                    || filled($installment['amount'] ?? null)
                    || filled($installment['installment_number'] ?? null);
            })
            ->values()
            ->all();

        $this->merge([
            'items' => $items,
            'installments' => $installments,
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['nullable', 'exists:clients,id'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'sale_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'installments_count' => ['required', 'integer', 'min:1', 'max:120'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'gt:0'],
            'installments' => ['required', 'array', 'min:1'],
            'installments.*.installment_number' => ['required', 'integer', 'min:1'],
            'installments.*.due_date' => ['required', 'date'],
            'installments.*.amount' => ['required', 'numeric', 'gt:0'],
            'installments.*.status' => ['nullable', 'string', 'max:30'],
        ];
    }
}
