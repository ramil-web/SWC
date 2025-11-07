<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class UnauthorizedProjectAccessException extends Exception
{
    public function __construct()
    {
        parent::__construct('Доступ к проекту запрещён.', 403);
    }

    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], $this->getCode());
    }
}
