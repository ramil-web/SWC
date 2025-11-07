<?php

namespace App\Http\Responses\DTO;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Collection;

class CollectionResponseDto implements Responsable
{
    public function __construct(
        public Collection|array $collection,
        public bool $success = true,
        public ?string $message = null,
        public int $statusCode = Response::HTTP_OK
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'data' => is_array($this->collection) ? $this->collection : $this->collection->values(),
            'message' => $this->message,
            'meta' => [
                'total' => is_array($this->collection) ? count($this->collection) : $this->collection->count(),
            ],
        ];
    }

    public function toResponse($request): JsonResponse
    {
        return response()->json($this->toArray(), $this->statusCode);
    }
}
