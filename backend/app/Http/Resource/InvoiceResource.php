<?php

namespace App\Http\Resource;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Invoice */
class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            Invoice::COLUMN_ID => $this->{Invoice::COLUMN_ID},
            Invoice::COLUMN_NUMBER => $this->{Invoice::COLUMN_NUMBER},
            Invoice::COLUMN_SUPPLIER_NAME => $this->{Invoice::COLUMN_SUPPLIER_NAME},
            Invoice::COLUMN_SUPPLIER_TAX_ID => $this->{Invoice::COLUMN_SUPPLIER_TAX_ID},
            Invoice::COLUMN_NET_AMOUNT => $this->{Invoice::COLUMN_NET_AMOUNT},
            Invoice::COLUMN_VAT_AMOUNT => $this->{Invoice::COLUMN_VAT_AMOUNT},
            Invoice::COLUMN_GROSS_AMOUNT => $this->{Invoice::COLUMN_GROSS_AMOUNT},
            Invoice::COLUMN_CURRENCY => $this->{Invoice::COLUMN_CURRENCY},
            Invoice::COLUMN_STATUS => $this->{Invoice::COLUMN_STATUS},
            Invoice::COLUMN_ISSUE_DATE => $this->{Invoice::COLUMN_ISSUE_DATE},
            Invoice::COLUMN_DUE_DATE => $this->{Invoice::COLUMN_DUE_DATE},
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
