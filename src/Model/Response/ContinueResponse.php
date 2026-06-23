<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents the response after continuing an exchange transaction.
 */
final readonly class ContinueResponse
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            status: (string) ($data['status'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            fromCurrency: (string) ($data['fromCurrency'] ?? ''),
            toCurrency: (string) ($data['toCurrency'] ?? ''),
            deposit: (string) ($data['deposit'] ?? '0'),
            depositFee: (string) ($data['depositFee'] ?? '0'),
            withdrawalFee: (string) ($data['withdrawalFee'] ?? '0'),
            payinFee: (string) ($data['payinFee'] ?? '0'),
            payoutFee: (string) ($data['payoutFee'] ?? '0'),
            payinNetworkFee: (string) ($data['payinNetworkFee'] ?? '0'),
            payoutNetworkFee: (string) ($data['payoutNetworkFee'] ?? '0'),
            amountExpectedFrom: (string) ($data['amountExpectedFrom'] ?? '0'),
            payinAddress: (string) ($data['payinAddress'] ?? ''),
            payoutAddress: (string) ($data['payoutAddress'] ?? ''),
            payinExtraId: (string) ($data['payinExtraId'] ?? null),
            payoutExtraId: (string) ($data['payoutExtraId'] ?? null),
            refundAddress: (string) ($data['refundAddress'] ?? null),
        );
    }

    /**
     * @param string      $id                 Exchange transaction ID.
     * @param string      $status             Updated status after continuation.
     * @param string      $type               Exchange type ("direct" / "reverse").
     * @param string      $fromCurrency       Ticker of the sent currency.
     * @param string      $toCurrency         Ticker of the received currency.
     * @param string      $deposit            Expected deposit amount.
     * @param string      $depositFee         Fee for the deposit.
     * @param string      $withdrawalFee      Fee for the withdrawal.
     * @param string      $payinFee           Fee on the payin side.
     * @param string      $payoutFee          Fee on the payout side.
     * @param string      $payinNetworkFee    Network fee for deposit.
     * @param string      $payoutNetworkFee   Network fee for payout.
     * @param string      $amountExpectedFrom Expected amount to send.
     * @param string      $payinAddress       Address to send funds to.
     * @param string      $payoutAddress      Address for the received funds.
     * @param string|null $payinExtraId       Extra ID for the payin address.
     * @param string|null $payoutExtraId      Extra ID for the payout address.
     * @param string|null $refundAddress      Address for refunds.
     */
    public function __construct(
        public string $id,
        public string $status,
        public string $type,
        public string $fromCurrency,
        public string $toCurrency,
        public string $deposit,
        public string $depositFee,
        public string $withdrawalFee,
        public string $payinFee,
        public string $payoutFee,
        public string $payinNetworkFee,
        public string $payoutNetworkFee,
        public string $amountExpectedFrom,
        public string $payinAddress,
        public string $payoutAddress,
        public ?string $payinExtraId,
        public ?string $payoutExtraId,
        public ?string $refundAddress,
    ) {
    }
}
