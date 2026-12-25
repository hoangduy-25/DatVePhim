<?php

namespace App\Http\Requests\Admin;

use App\Enums\DiscountType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePromotionRequest extends FormRequest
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
        $discountValueRules = ['sometimes', 'required', 'integer', 'min:1'];
        if ($this->input('discount_type') === DiscountType::Percent->value) {
            $discountValueRules[] = 'max:100';
        }

        return [
            'code' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('promotions', 'code')->ignore($this->route('promotion'))],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'discount_type' => ['sometimes', 'required', Rule::enum(DiscountType::class)],
            'discount_value' => $discountValueRules,
            'min_order_amount' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295'],
            'max_discount_amount' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:4294967295'],
            'usage_limit' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:4294967295'],
            'start_date' => ['sometimes', 'required', 'date'],
            'end_date' => ['sometimes', 'required', 'date', 'after:start_date'],
            'status' => ['sometimes', 'required', Rule::in(['active', 'inactive'])],
        ];
    }
}
