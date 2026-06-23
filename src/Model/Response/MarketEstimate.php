<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents a market estimate response for fiat-to-crypto (or reverse) exchanges.
 */
final readonly class MarketEstimate
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            estimatedAmount: (string) ($data['estimatedAmount'] ?? '0'),
            isValid: (bool) ($data['isValid'] ?? true),
            networkFee: (string) ($data['networkFee'] ?? null),
        );
    }

    /**
     * @param string      $estimatedAmount Estimated amount in the target currency.
     * @param bool        $isValid         Whether the estimate is valid.
     * @param string|null $networkFee      Network fee if applicable.
     */
    public function __construct(
        public string $estimatedAmount,
        public bool $isValid,
        public ?string $networkFee,
    ) {
    }
}
