<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use Psr\Http\Message\ResponseInterface;

/**
 * Base class for all API service modules.
 * Provides shared HTTP response decoding and error handling.
 */
abstract class BaseApi
{
    /**
     * @param ChangeNowClient $client The main API client.
     */
    public function __construct(
        protected readonly ChangeNowClient $client,
    ) {
    }

    /**
     * Decodes a PSR-7 response into an associative array.
     * Throws a ChangeNowException on HTTP errors (status >= 400).
     *
     * @param ResponseInterface $response The HTTP response.
     *
     * @return array<string, mixed>
     *
     * @throws ChangeNowException
     */
    protected function decode(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        $statusCode = $response->getStatusCode();

        if ($statusCode >= 400) {
            /** @var array<string, mixed>|null $error */
            $error = \json_decode($body, true);
            $message = \is_array($error)
                ? ($error['message'] ?? $error['error'] ?? $body)
                : $body;

            throw new ChangeNowException(
                (string) (\is_array($message) ? ($message[0] ?? '') : $message),
                $statusCode,
            );
        }

        /** @var array<string, mixed> $decoded */
        $decoded = \json_decode($body, true, 512, JSON_THROW_ON_ERROR);

        return $decoded;
    }
}
