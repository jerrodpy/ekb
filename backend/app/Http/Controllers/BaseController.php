<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

abstract class BaseController extends Controller
{
    use DispatchesJobs;
    use ValidatesRequests;

    protected int $statusCode = Response::HTTP_OK;

    protected ?string $message = null;

    protected array $errors = [];

    protected array $data = [];

    protected array $headers = [];

    public function validate(Request $request, array $rules, array $messages): void
    {
        $validator = Validator::make(
            $request->toArray(),
            $rules,
            $messages
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    public function setData(mixed $data): void
    {
        if ($data instanceof JsonResource) {
            $this->data = $data->resolve();
        } elseif ($data instanceof Arrayable) {
            $this->data = $data->toArray();
        } else {
            $this->data = $data;
        }
    }

    public function setMessage(string $message = ''): void
    {
        $this->message = $message;
    }

    public function setStatusCode(int $code): void
    {
        $this->statusCode = $code;
    }

    public function setErrors(array $errors = []): void
    {
        $this->errors = $errors;
    }

    public function setResponseHeader(array $headers = []): void
    {
        $this->headers = $headers;
    }

    public function sendResponse(): JsonResponse
    {
        $code = $this->statusCode;

        return response()->json(
            [
                'data' => $this->data,
                'message' => $this->message,
                'success' => $this->statusCode >= 200 && $this->statusCode <= 299,
                'errors_bag' => [
                    'errors' => $this->errors,
                ],
                'code' => $code,
            ],
            $code,
            $this->headers
        );
    }
}
