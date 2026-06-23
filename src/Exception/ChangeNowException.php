<?php

declare(strict_types=1);

namespace ChangeNow\Exception;

use Exception;
use Throwable;

/**
 * Base exception for all ChangeNOW API errors.
 * Contains the HTTP status code and error message from the API response.
 */
class ChangeNowException extends Exception
{
    /**
     * @param string         $message  Error message from the API.
     * @param int            $code     HTTP status code.
     * @param Throwable|null $previous Previous exception for chaining.
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
