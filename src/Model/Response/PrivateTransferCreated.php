<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents a newly created private transfer transaction.
 */
final readonly class PrivateTransferCreated
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            payinAddress: (string) ($data['payinAddress'] ?? ''),
            payoutAddress: (string) ($data['payoutAddress'] ?? ''),
            payinExtraId: (string) ($data['payinExtraId'] ?? null),
            payoutExtraId: (string) ($data['payoutExtraId'] ?? null),
            amountExpectedFrom: (string) ($data['amountExpectedFrom'] ?? '0'),
            amountExpectedTo: (string) ($data['amountExpectedTo'] ?? '0'),
            fromCurrency: (string) ($data['fromCurrency'] ?? ''),
            toCurrency: (string) ($data['toCurrency'] ?? ''),
            payinFee: (string) ($data['payinFee'] ?? '0'),
            payoutFee: (string) ($data['payoutFee'] ?? '0'),
            payinNetworkFee: (string) ($data['payinNetworkFee'] ?? '0'),
            payoutNetworkFee: (string) ($data['payoutNetworkFee'] ?? '0'),
            status: (string) ($data['status'] ?? 'new'),
            createdAt: (string) ($data['createdAt'] ?? ''),
        );
    }

    /**
     * @param string      $id                 Private transfer transaction ID.
     * @param string      $payinAddress       Source address to send from.
     * @param string      $payoutAddress      Destination address to receive.
     * @param string|null $payinExtraId       Extra ID for the source address.
     * @param string|null $payoutExtraId      Extra ID for the destination address.
     * @param string      $amountExpectedFrom Amount to send.
     * @param string      $amountExpectedTo   Amount to receive.
     * @param string      $fromCurrency       Ticker of the sent currency.
     * @param string      $toCurrency         Ticker of the received currency.
     * @param string      $payinFee           Fee on the payin side.
     * @param string      $payoutFee          Fee on the payout side.
     * @param string      $payinNetworkFee    Network fee for the source.
     * @param string      $payoutNetworkFee   Network fee for the destination.
     * @param string      $status             Current status (usually "new").
     * @param string      $createdAt          ISO-8601 creation timestamp.
     */
    public function __construct(
        public string $id,
        public string $payinAddress,
        public string $payoutAddress,
        public ?string $payinExtraId,
        public ?string $payoutExtraId,
        public string $amountExpectedFrom,
        public string $amountExpectedTo,
        public string $fromCurrency,
        public string $toCurrency,
        public string $payinFee,
        public string $payoutFee,
        public string $payinNetworkFee,
        public string $payoutNetworkFee,
        public string $status,
        public string $createdAt,
    ) {
    }
}
