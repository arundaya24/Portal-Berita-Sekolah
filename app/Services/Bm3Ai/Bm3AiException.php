<?php

namespace App\Services\Bm3Ai;

use RuntimeException;

class Bm3AiException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 503,
        public readonly string $errorCode = 'ai_unavailable',
    ) {
        parent::__construct($message, $statusCode);
    }
}
