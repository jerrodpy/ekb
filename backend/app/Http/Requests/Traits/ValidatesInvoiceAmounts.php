<?php

namespace App\Http\Requests\Traits;

use App\Models\Invoice;
use Illuminate\Validation\Validator;

trait ValidatesInvoiceAmounts
{
    /**
     * Configure the validator instance.
     *
     * @param Validator $validator
     *
     */
    protected function validateAmounts($validator): void
    {
        $net = (float) $this->input(Invoice::COLUMN_NET_AMOUNT, 0);
        $vat = (float) $this->input(Invoice::COLUMN_VAT_AMOUNT, 0);
        $gross = (float) $this->input(Invoice::COLUMN_GROSS_AMOUNT, 0);

        if (abs($gross - ($net + $vat)) > 0.01) {
            $validator->errors()->add(
                Invoice::COLUMN_GROSS_AMOUNT,
                'Gross amount must equal net_amount + vat_amount'
            );
        }
    }
}
