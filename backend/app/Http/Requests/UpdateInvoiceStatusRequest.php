<?php

namespace App\Http\Requests;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('invoice')->{Invoice::COLUMN_STATUS} === InvoiceStatus::Pending;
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
}
