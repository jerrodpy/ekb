<?php

namespace App\Http\Requests;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;

class UpdateInvoiceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            Invoice::COLUMN_NUMBER => [
                'required',
                'string',
                'max:255',
                Rule::unique('invoices', 'number')->ignore($this->route('invoice')),
            ],
            Invoice::COLUMN_SUPPLIER_NAME => 'required|string|max:255',
            Invoice::COLUMN_SUPPLIER_TAX_ID => 'required|string|max:255',
            Invoice::COLUMN_NET_AMOUNT => 'required|numeric|gt:0',
            Invoice::COLUMN_VAT_AMOUNT => 'required|numeric|gte:0',
            Invoice::COLUMN_GROSS_AMOUNT => 'required|numeric|gt:0',
            Invoice::COLUMN_CURRENCY => 'nullable|string|max:3',
            Invoice::COLUMN_STATUS => ['nullable', new Enum(InvoiceStatus::class)],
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
            if ($this->route('invoice')->{Invoice::COLUMN_STATUS} !== InvoiceStatus::Pending) {
                $validator->errors()->add(Invoice::COLUMN_STATUS, 'Only pending invoices can be updated');
            }

            $net = (float) $this->input(Invoice::COLUMN_NET_AMOUNT, 0);
            $vat = (float) $this->input(Invoice::COLUMN_VAT_AMOUNT, 0);
            $gross = (float) $this->input(Invoice::COLUMN_GROSS_AMOUNT, 0);

            if (abs($gross - ($net + $vat)) > 0.01) {
                $validator->errors()->add(
                    Invoice::COLUMN_GROSS_AMOUNT,
                    'Gross amount must equal net_amount + vat_amount'
                );
            }
        });
    }
}
