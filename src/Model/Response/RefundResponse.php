<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents the response after refunding an exchange transaction.
 */
final readonly class RefundResponse
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            status: (string) ($data['status'] ?? ''),
            amountExpectedTo: (string) ($data['amountExpectedTo'] ?? '0'),
            amountToSend: (string) ($data['amountToSend'] ?? null),
            amountToReceive: (string) ($data['amountToReceive'] ?? null),
            payinExtraId: (string) ($data['payinExtraId'] ?? null),
            payoutExtraId: (string) ($data['payoutExtraId'] ?? null),
        );
    }

    /**
     * @param string      $id               Exchange transaction ID.
     * @param string      $status           Updated status (usually "refunded").
     * @param string      $amountExpectedTo Expected amount to be refunded.
     * @param string|null $amountToSend     Actual amount being sent for the refund.
     * @param string|null $amountToReceive  Actual amount to receive as refund.
     * @param string|null $payinExtraId     Extra ID for the refund payin.
     * @param string|null $payoutExtraId    Extra ID for the refund payout.
     */
    public function __construct(
        public string $id,
        public string $status,
        public string $amountExpectedTo,
        public ?string $amountToSend,
        public ?string $amountToReceive,
        public ?string $payinExtraId,
        public ?string $payoutExtraId,
    ) {
    }
}
