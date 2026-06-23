<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents the result of a cryptocurrency address validation.
 */
final readonly class AddressValidation
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            result: (bool) ($data['result'] ?? false),
            message: (string) ($data['message'] ?? ''),
        );
    }

    /**
     * @param bool   $result  Whether the address is valid.
     * @param string $message Description message (e.g. "valid" or error details).
     */
    public function __construct(
        public bool $result,
        public string $message,
    ) {
    }
}
