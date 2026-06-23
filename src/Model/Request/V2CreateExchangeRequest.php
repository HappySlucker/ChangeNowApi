<?php

declare(strict_types=1);

namespace ChangeNow\Model\Request;

/**
 * Represents a request to create an exchange transaction via the V2 API.
 *
 * Supports standard and fixed-rate flows, direct and reverse types,
 * and optional external user ID for grouping transactions.
 */
final class V2CreateExchangeRequest
{
    /**
     * @param string      $fromCurrency  Ticker of the currency to send.
     * @param string      $toCurrency    Ticker of the currency to receive.
     * @param string      $fromNetwork   Network of the sending currency.
     * @param string      $toNetwork     Network of the receiving currency.
     * @param string      $fromAmount    Amount to send.
     * @param string|null $toAmount      Desired amount to receive (for reverse type).
     * @param string      $address       Recipient's wallet address.
     * @param string|null $extraId       Extra ID / memo / tag for the recipient.
     * @param string      $refundAddress Address for refunds.
     * @param string|null $refundExtraId Extra ID for the refund address.
     * @param string      $flow          Exchange flow: "standard" or "fixed-rate".
     * @param string      $type          Exchange type: "direct" or "reverse".
     * @param string|null $externalId    Your external user ID to link transactions.
     */
    public function __construct(
        public string $fromCurrency,
        public string $toCurrency,
        public string $fromNetwork,
        public string $toNetwork,
        public string $fromAmount,
        public ?string $toAmount = null,
        public string $address = '',
        public ?string $extraId = null,
        public string $refundAddress = '',
        public ?string $refundExtraId = null,
        public string $flow = 'standard',
        public string $type = 'direct',
        public ?string $externalId = null,
    ) {
    }

    /**
     * Returns the request data as an associative array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'fromCurrency' => $this->fromCurrency,
            'toCurrency' => $this->toCurrency,
            'fromNetwork' => $this->fromNetwork,
            'toNetwork' => $this->toNetwork,
            'fromAmount' => $this->fromAmount,
            'address' => $this->address,
            'extraId' => $this->extraId,
            'refundAddress' => $this->refundAddress,
            'refundExtraId' => $this->refundExtraId,
            'flow' => $this->flow,
            'type' => $this->type,
        ];

        if ($this->toAmount !== null) {
            $data['toAmount'] = $this->toAmount;
        }
        if ($this->externalId !== null) {
            $data['externalId'] = $this->externalId;
        }

        return $data;
    }
}
