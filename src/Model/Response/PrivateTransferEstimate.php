<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents an estimate for a private transfer between own addresses.
 */
final readonly class PrivateTransferEstimate
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            estimatedAmount: (string) ($data['estimatedAmount'] ?? '0'),
            payinFee: (string) ($data['payinFee'] ?? '0'),
            payoutFee: (string) ($data['payoutFee'] ?? '0'),
            payinNetworkFee: (string) ($data['payinNetworkFee'] ?? '0'),
            payoutNetworkFee: (string) ($data['payoutNetworkFee'] ?? '0'),
            isValid: (bool) ($data['isValid'] ?? true),
        );
    }

    /**
     * @param string $estimatedAmount  Estimated amount to receive.
     * @param string $payinFee         Fee charged on the payin side.
     * @param string $payoutFee        Fee charged on the payout side.
     * @param string $payinNetworkFee  Network fee for the source transaction.
     * @param string $payoutNetworkFee Network fee for the destination transaction.
     * @param bool   $isValid          Whether the estimate is valid.
     */
    public function __construct(
        public string $estimatedAmount,
        public string $payinFee,
        public string $payoutFee,
        public string $payinNetworkFee,
        public string $payoutNetworkFee,
        public bool $isValid,
    ) {
    }
}
