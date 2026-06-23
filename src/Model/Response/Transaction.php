<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

use ChangeNow\Enum\TransactionStatus;

/**
 * Represents the full status and details of an exchange transaction.
 */
final readonly class Transaction
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            status: TransactionStatus::from((string) ($data['status'] ?? 'new')),
            payinAddress: (string) ($data['payinAddress'] ?? ''),
            payoutAddress: (string) ($data['payoutAddress'] ?? ''),
            payinExtraId: (string) ($data['payinExtraId'] ?? null),
            payoutExtraId: (string) ($data['payoutExtraId'] ?? null),
            fromCurrency: (string) ($data['fromCurrency'] ?? ''),
            toCurrency: (string) ($data['toCurrency'] ?? ''),
            amountExpectedFrom: (string) ($data['amountExpectedFrom'] ?? '0'),
            amountExpectedTo: (string) ($data['amountExpectedTo'] ?? '0'),
            amountToReceive: (string) ($data['amountToReceive'] ?? null),
            amountToSend: (string) ($data['amountToSend'] ?? null),
            payinHash: (string) ($data['payinHash'] ?? null),
            payoutHash: (string) ($data['payoutHash'] ?? null),
            networkFee: (string) ($data['networkFee'] ?? '0'),
            payinFee: (string) ($data['payinFee'] ?? '0'),
            payoutFee: (string) ($data['payoutFee'] ?? '0'),
            payinNetworkFee: (string) ($data['payinNetworkFee'] ?? '0'),
            payoutNetworkFee: (string) ($data['payoutNetworkFee'] ?? '0'),
            createdAt: (string) ($data['createdAt'] ?? ''),
            updatedAt: (string) ($data['updatedAt'] ?? null),
            expiredAt: (string) ($data['expiredAt'] ?? null),
            type: (string) ($data['type'] ?? ''),
            flow: (string) ($data['flow'] ?? ''),
        );
    }

    /**
     * @param string            $id                 Exchange transaction ID.
     * @param TransactionStatus $status             Current status of the transaction.
     * @param string            $payinAddress       Address to send funds to.
     * @param string            $payoutAddress      Address where funds will be sent.
     * @param string|null       $payinExtraId       Extra ID for the deposit address.
     * @param string|null       $payoutExtraId      Extra ID for the payout address.
     * @param string            $fromCurrency       Ticker of the sent currency.
     * @param string            $toCurrency         Ticker of the received currency.
     * @param string            $amountExpectedFrom Expected amount to send.
     * @param string            $amountExpectedTo   Expected amount to receive.
     * @param string|null       $amountToReceive    Actual amount received so far.
     * @param string|null       $amountToSend       Actual amount sent so far.
     * @param string|null       $payinHash          Transaction hash of the deposit.
     * @param string|null       $payoutHash         Transaction hash of the payout.
     * @param string            $networkFee         Total network fee.
     * @param string            $payinFee           Deposit fee.
     * @param string            $payoutFee          Withdrawal fee.
     * @param string            $payinNetworkFee    Network fee for deposit.
     * @param string            $payoutNetworkFee   Network fee for payout.
     * @param string            $createdAt          ISO-8601 creation timestamp.
     * @param string|null       $updatedAt          ISO-8601 last update timestamp.
     * @param string|null       $expiredAt          ISO-8601 expiration timestamp.
     * @param string            $type               Exchange type ("direct" / "reverse").
     * @param string            $flow               Exchange flow ("standard" / "fixed-rate").
     */
    public function __construct(
        public string $id,
        public TransactionStatus $status,
        public string $payinAddress,
        public string $payoutAddress,
        public ?string $payinExtraId,
        public ?string $payoutExtraId,
        public string $fromCurrency,
        public string $toCurrency,
        public string $amountExpectedFrom,
        public string $amountExpectedTo,
        public ?string $amountToReceive,
        public ?string $amountToSend,
        public ?string $payinHash,
        public ?string $payoutHash,
        public string $networkFee,
        public string $payinFee,
        public string $payoutFee,
        public string $payinNetworkFee,
        public string $payoutNetworkFee,
        public string $createdAt,
        public ?string $updatedAt,
        public ?string $expiredAt,
        public string $type,
        public string $flow,
    ) {
    }
}
