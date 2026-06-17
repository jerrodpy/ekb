<?php

namespace App\Http\Requests;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateInvoiceStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            Invoice::COLUMN_STATUS => [
                'required',
                'in:approved,rejected',
            ],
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
            $invoice = $this->route('invoice');

            if ($invoice && $invoice->{Invoice::COLUMN_STATUS} !== InvoiceStatus::Pending) {
                $validator->errors()->add(Invoice::COLUMN_STATUS, 'Only pending invoices can have their status changed');
            }
        });
    }
}
