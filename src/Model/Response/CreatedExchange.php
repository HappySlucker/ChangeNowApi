<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents a newly created exchange transaction response.
 */
final readonly class CreatedExchange
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            payinAddress: (string) ($data['payinAddress'] ?? ''),
            payoutAddress: (string) ($data['payoutAddress'] ?? ''),
            payinExtraId: (string) ($data['payinExtraId'] ?? null),
            payoutExtraId: (string) ($data['payoutExtraId'] ?? null),
            payinHash: (string) ($data['payinHash'] ?? null),
            id: (string) ($data['id'] ?? ''),
            amountExpectedFrom: (string) ($data['amountExpectedFrom'] ?? '0'),
            amountExpectedTo: (string) ($data['amountExpectedTo'] ?? '0'),
            fromCurrency: (string) ($data['fromCurrency'] ?? ''),
            toCurrency: (string) ($data['toCurrency'] ?? ''),
            currencyFromNetwork: (string) ($data['currencyFromNetwork'] ?? ''),
            currencyToNetwork: (string) ($data['currencyToNetwork'] ?? ''),
            status: (string) ($data['status'] ?? 'new'),
            type: (string) ($data['type'] ?? 'direct'),
            flow: (string) ($data['flow'] ?? 'standard'),
            refundAddress: (string) ($data['refundAddress'] ?? null),
            refundExtraId: (string) ($data['refundExtraId'] ?? null),
            signature: (string) ($data['signature'] ?? null),
            createdAt: (string) ($data['createdAt'] ?? ''),
        );
    }

    /**
     * @param string      $id                  Unique exchange transaction ID.
     * @param string      $payinAddress        Address to send funds to.
     * @param string      $payoutAddress       Destination address for the received funds.
     * @param string|null $payinExtraId        Extra ID for the deposit address.
     * @param string|null $payoutExtraId       Extra ID for the payout address.
     * @param string|null $payinHash           Hash of the deposit transaction.
     * @param string      $amountExpectedFrom  Expected amount to send.
     * @param string      $amountExpectedTo    Expected amount to receive.
     * @param string      $fromCurrency        Ticker of the sent currency.
     * @param string      $toCurrency          Ticker of the received currency.
     * @param string      $currencyFromNetwork Network of the sent currency.
     * @param string      $currencyToNetwork   Network of the received currency.
     * @param string      $status              Initial status (usually "new").
     * @param string      $type                Exchange type ("direct" / "reverse").
     * @param string      $flow                Exchange flow ("standard" / "fixed-rate").
     * @param string|null $refundAddress       Address for refunds.
     * @param string|null $refundExtraId       Extra ID for the refund address.
     * @param string|null $signature           Signature for transaction verification.
     * @param string      $createdAt           ISO-8601 creation timestamp.
     */
    public function __construct(
        public string $id,
        public string $payinAddress,
        public string $payoutAddress,
        public ?string $payinExtraId,
        public ?string $payoutExtraId,
        public ?string $payinHash,
        public string $amountExpectedFrom,
        public string $amountExpectedTo,
        public string $fromCurrency,
        public string $toCurrency,
        public string $currencyFromNetwork,
        public string $currencyToNetwork,
        public string $status,
        public string $type,
        public string $flow,
        public ?string $refundAddress,
        public ?string $refundExtraId,
        public ?string $signature,
        public string $createdAt,
    ) {
    }
}
