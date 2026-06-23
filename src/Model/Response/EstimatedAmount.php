<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents an estimated exchange amount response.
 */
final readonly class EstimatedAmount
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            estimatedAmount: (string) ($data['estimatedAmount'] ?? '0'),
            transactionSpeedForecast: (string) ($data['transactionSpeedForecast'] ?? ''),
            warningMessage: (string) ($data['warningMessage'] ?? null),
            networkFee: (string) ($data['networkFee'] ?? '0'),
            payinNetworkFee: (string) ($data['payinNetworkFee'] ?? '0'),
            payoutNetworkFee: (string) ($data['payoutNetworkFee'] ?? '0'),
            payinFee: (string) ($data['payinFee'] ?? '0'),
            payoutFee: (string) ($data['payoutFee'] ?? '0'),
            depositFee: (string) ($data['depositFee'] ?? '0'),
            withdrawalFee: (string) ($data['withdrawalFee'] ?? '0'),
            isValid: (bool) ($data['isValid'] ?? true),
        );
    }

    /**
     * @param string      $estimatedAmount          The estimated amount you will receive.
     * @param string      $transactionSpeedForecast Speed forecast ("fast", "medium", etc.).
     * @param string|null $warningMessage           Optional warning about the rate.
     * @param string      $networkFee               Total network fee.
     * @param string      $payinNetworkFee          Network fee for the deposit transaction.
     * @param string      $payoutNetworkFee         Network fee for the payout transaction.
     * @param string      $payinFee                 Fee charged on the deposit side.
     * @param string      $payoutFee                Fee charged on the payout side.
     * @param string      $depositFee               Deposit processing fee.
     * @param string      $withdrawalFee            Withdrawal processing fee.
     * @param bool        $isValid                  Whether the estimate is valid.
     */
    public function __construct(
        public string $estimatedAmount,
        public string $transactionSpeedForecast,
        public ?string $warningMessage,
        public string $networkFee,
        public string $payinNetworkFee,
        public string $payoutNetworkFee,
        public string $payinFee,
        public string $payoutFee,
        public string $depositFee,
        public string $withdrawalFee,
        public bool $isValid,
    ) {
    }
}
