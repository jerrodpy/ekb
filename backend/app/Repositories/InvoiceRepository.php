<?php

namespace App\Repositories;

use App\Http\Resource\InvoiceResource;
use App\Models\Invoice;
use App\Repositories\Base\BaseRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InvoiceRepository extends BaseRepository
{
    protected string $class = Invoice::class;

    public function store(array $data): Invoice
    {
        /** @var Invoice $invoice */
        $invoice = $this->getModel()->create($data);

        return $invoice;
    }

    protected function wrapResource(array $items): AnonymousResourceCollection
    {
        return InvoiceResource::collection($items);
    }
}
