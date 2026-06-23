<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents the minimum and maximum exchangeable amounts for a currency pair.
 */
final readonly class ExchangeRange
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            minAmount: (string) ($data['minAmount'] ?? '0'),
            maxAmount: (string) ($data['maxAmount'] ?? '0'),
        );
    }

    /**
     * @param string $minAmount Minimum amount required to create an exchange.
     * @param string $maxAmount Maximum amount allowed for an exchange.
     */
    public function __construct(
        public string $minAmount,
        public string $maxAmount,
    ) {
    }
}
