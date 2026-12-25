<?php

namespace App\Http\Requests\Admin;

use App\Enums\DiscountType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePromotionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->filled('code')) {
            $this->merge(['code' => strtoupper(trim($this->input('code')))]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $discountValueRules = ['required', 'integer', 'min:1'];
        if ($this->input('discount_type') === DiscountType::Percent->value) {
            $discountValueRules[] = 'max:100';
        }

        return [
            'code' => ['required', 'string', 'max:50', 'unique:promotions,code'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'discount_type' => ['required', Rule::enum(DiscountType::class)],
            'discount_value' => $discountValueRules,
            'min_order_amount' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'max_discount_amount' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'usage_limit' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
