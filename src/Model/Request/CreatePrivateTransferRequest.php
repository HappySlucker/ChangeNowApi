<?php

declare(strict_types=1);

namespace ChangeNow\Model\Request;

/**
 * Represents a request to create or estimate a private transfer (V2).
 *
 * Private transfers move funds between addresses owned by the same user.
 */
final class CreatePrivateTransferRequest
{
    /**
     * @param string      $fromCurrency  Ticker of the currency to send.
     * @param string      $toCurrency    Ticker of the currency to receive.
     * @param string      $fromNetwork   Network of the sending currency.
     * @param string      $toNetwork     Network of the receiving currency.
     * @param string      $fromAmount    Amount to send.
     * @param string      $payinAddress  Source address (owned by you).
     * @param string      $payoutAddress Destination address (owned by you).
     * @param string|null $payinExtraId  Extra ID / memo for the source address.
     * @param string|null $payoutExtraId Extra ID / memo for the destination address.
     * @param string      $refundAddress Address for refunds.
     * @param string|null $refundExtraId Extra ID for the refund address.
     */
    public function __construct(
        public string $fromCurrency,
        public string $toCurrency,
        public string $fromNetwork,
        public string $toNetwork,
        public string $fromAmount,
        public string $payinAddress,
        public string $payoutAddress,
        public ?string $payinExtraId = null,
        public ?string $payoutExtraId = null,
        public string $refundAddress = '',
        public ?string $refundExtraId = null,
    ) {
    }

    /**
     * Returns the request data as an associative array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'fromCurrency' => $this->fromCurrency,
            'toCurrency' => $this->toCurrency,
            'fromNetwork' => $this->fromNetwork,
            'toNetwork' => $this->toNetwork,
            'fromAmount' => $this->fromAmount,
            'payinAddress' => $this->payinAddress,
            'payoutAddress' => $this->payoutAddress,
            'payinExtraId' => $this->payinExtraId,
            'payoutExtraId' => $this->payoutExtraId,
            'refundAddress' => $this->refundAddress,
            'refundExtraId' => $this->refundExtraId,
        ];
    }
}
