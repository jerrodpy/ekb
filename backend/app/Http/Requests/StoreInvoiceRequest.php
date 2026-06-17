<?php

namespace App\Http\Requests;

use App\Http\Requests\Traits\ValidatesInvoiceAmounts;
use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreInvoiceRequest extends FormRequest
{
    use ValidatesInvoiceAmounts;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            Invoice::COLUMN_NUMBER => 'required|string|max:255|unique:invoices,number',
            Invoice::COLUMN_SUPPLIER_NAME => 'required|string|max:255',
            Invoice::COLUMN_SUPPLIER_TAX_ID => 'required|string|max:255',
            Invoice::COLUMN_NET_AMOUNT => 'required|numeric|gt:0',
            Invoice::COLUMN_VAT_AMOUNT => 'required|numeric|gte:0',
            Invoice::COLUMN_GROSS_AMOUNT => 'required|numeric|gt:0',
            Invoice::COLUMN_CURRENCY => 'nullable|string|max:3',
            Invoice::COLUMN_ISSUE_DATE => 'required|date',
            Invoice::COLUMN_DUE_DATE => 'required|date|after_or_equal:' . Invoice::COLUMN_ISSUE_DATE,
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param Validator $validator
     *
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $this->validateAmounts($validator);
        });
    }
}
