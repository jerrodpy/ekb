<?php

namespace App\Repositories;

use App\Http\Resource\InvoiceResource;
use App\Models\Invoice;
use App\Repositories\Base\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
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

    protected function modifyQuery(Builder $builder, array $filterBy = []): Builder
    {
        return $builder->orderBy('created_at', 'desc');
    }

    protected function wrapResource(array $items): AnonymousResourceCollection
    {
        return InvoiceResource::collection($items);
    }
}
