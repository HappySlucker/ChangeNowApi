<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents an available trading pair with its rate and limits.
 */
final readonly class AvailablePair
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            from: (string) ($data['from'] ?? ''),
            to: (string) ($data['to'] ?? ''),
            flow: (string) ($data['flow'] ?? 'standard'),
            rate: (string) ($data['rate'] ?? '0'),
            minAmount: (string) ($data['minAmount'] ?? '0'),
            maxAmount: (string) ($data['maxAmount'] ?? '0'),
        );
    }

    /**
     * @param string $from      Ticker of the source currency.
     * @param string $to        Ticker of the target currency.
     * @param string $flow      Exchange flow ("standard" / "fixed-rate").
     * @param string $rate      Current exchange rate.
     * @param string $minAmount Minimum amount for this pair.
     * @param string $maxAmount Maximum amount for this pair.
     */
    public function __construct(
        public string $from,
        public string $to,
        public string $flow,
        public string $rate,
        public string $minAmount,
        public string $maxAmount,
    ) {
    }
}
