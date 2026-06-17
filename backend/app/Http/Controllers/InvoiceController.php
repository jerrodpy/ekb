<?php

namespace App\Http\Controllers;

use App\Http\Requests\Base\ListWithPaginationRequest;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Requests\UpdateInvoiceStatusRequest;
use App\Http\Resource\InvoiceResource;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class InvoiceController extends BaseController
{
    public function __construct(
        private readonly InvoiceRepository $invoiceRepository
    ) {
    }

    public function index(ListWithPaginationRequest $request): JsonResponse
    {
        $this->setData($this->invoiceRepository->paginate($request->validated()));

        return $this->sendResponse();
    }

    public function show(Invoice $invoice): JsonResponse
    {
        $this->setData(InvoiceResource::make($invoice));

        return $this->sendResponse();
    }

    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $invoice = $this->invoiceRepository->store($request->validated());

        $this->setData(InvoiceResource::make($invoice));
        $this->setMessage('Invoice successfully created');
        $this->setStatusCode(Response::HTTP_CREATED);

        return $this->sendResponse();
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $invoice->update($request->validated());

        $this->setData(InvoiceResource::make($invoice));
        $this->setMessage('Invoice successfully updated');

        return $this->sendResponse();
    }

    public function updateStatus(UpdateInvoiceStatusRequest $request, Invoice $invoice): JsonResponse
    {
        $invoice->update($request->validated());

        $this->setData(InvoiceResource::make($invoice));
        $this->setMessage('Invoice status updated');

        return $this->sendResponse();
    }

    public function destroy(Invoice $invoice): JsonResponse
    {
        $invoice->delete();

        $this->setMessage('Invoice successfully deleted');
        $this->setStatusCode(Response::HTTP_OK);

        return $this->sendResponse();
    }
}
