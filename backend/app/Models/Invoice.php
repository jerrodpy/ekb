<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    public const string COLUMN_ID = 'id';

    public const string COLUMN_NUMBER = 'number';

    public const string COLUMN_SUPPLIER_NAME = 'supplier_name';

    public const string COLUMN_SUPPLIER_TAX_ID = 'supplier_tax_id';

    public const string COLUMN_NET_AMOUNT = 'net_amount';

    public const string COLUMN_VAT_AMOUNT = 'vat_amount';

    public const string COLUMN_GROSS_AMOUNT = 'gross_amount';

    public const string COLUMN_CURRENCY = 'currency';

    public const string COLUMN_STATUS = 'status';

    public const string COLUMN_ISSUE_DATE = 'issue_date';

    public const string COLUMN_DUE_DATE = 'due_date';

    protected $fillable = [
        self::COLUMN_NUMBER,
        self::COLUMN_SUPPLIER_NAME,
        self::COLUMN_SUPPLIER_TAX_ID,
        self::COLUMN_NET_AMOUNT,
        self::COLUMN_VAT_AMOUNT,
        self::COLUMN_GROSS_AMOUNT,
        self::COLUMN_CURRENCY,
        self::COLUMN_STATUS,
        self::COLUMN_ISSUE_DATE,
        self::COLUMN_DUE_DATE,
    ];

    protected function casts(): array
    {
        return [
            self::COLUMN_NET_AMOUNT => 'decimal:2',
            self::COLUMN_VAT_AMOUNT => 'decimal:2',
            self::COLUMN_GROSS_AMOUNT => 'decimal:2',
            self::COLUMN_STATUS => InvoiceStatus::class,
            self::COLUMN_ISSUE_DATE => 'date',
            self::COLUMN_DUE_DATE => 'date',
        ];
    }
}
