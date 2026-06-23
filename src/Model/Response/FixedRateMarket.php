<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents a fixed-rate market pair with its current rate and limits.
 */
final readonly class FixedRateMarket
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            from: (string) ($data['from'] ?? ''),
            to: (string) ($data['to'] ?? ''),
            rate: (string) ($data['rate'] ?? '0'),
            minAmount: (string) ($data['minAmount'] ?? '0'),
            maxAmount: (string) ($data['maxAmount'] ?? '0'),
        );
    }

    /**
     * @param string $from      Ticker of the source currency.
     * @param string $to        Ticker of the target currency.
     * @param string $rate      Current fixed exchange rate.
     * @param string $minAmount Minimum amount for a fixed-rate exchange.
     * @param string $maxAmount Maximum amount for a fixed-rate exchange.
     */
    public function __construct(
        public string $from,
        public string $to,
        public string $rate,
        public string $minAmount,
        public string $maxAmount,
    ) {
    }
}
