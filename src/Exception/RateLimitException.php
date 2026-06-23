<?php

declare(strict_types=1);

namespace ChangeNow\Exception;

/**
 * Thrown when the API rate limit has been exceeded.
 * ChangeNOW limits: 1800 requests per minute, 30 requests per second.
 */
class RateLimitException extends ChangeNowException
{
}
