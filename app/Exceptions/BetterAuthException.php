<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Raised when the Better Auth sidecar rejects a request (invalid
 * credentials, duplicate email, provider not configured, ...).
 */
class BetterAuthException extends RuntimeException
{
    public function __construct(
        public readonly int $status,
        string $message,
        public readonly string $errorCode = '',
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public static function unreachable(\Throwable $previous): self
    {
        return new self(
            503,
            'Layanan autentikasi sedang tidak dapat dihubungi. Silakan coba lagi.',
            'AUTH_SERVICE_UNAVAILABLE',
            $previous,
        );
    }
}
