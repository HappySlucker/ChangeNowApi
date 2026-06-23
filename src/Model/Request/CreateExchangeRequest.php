<?php

declare(strict_types=1);

namespace ChangeNow\Model\Request;

/**
 * Represents a request to create a new exchange transaction (V1).
 *
 * Supports both standard and fixed-rate flows, direct and reverse types.
 */
final class CreateExchangeRequest
{
    public string $fromCurrency;
    public string $toCurrency;
    public string $fromNetwork;
    public string $toNetwork;
    public string $fromAmount;
    public ?string $toAmount;
    public string $address;
    public ?string $extraId;
    public string $refundAddress;
    public ?string $refundExtraId;
    public string $flow;
    public string $type;
    public ?string $payinAddress;
    public ?string $payinExtraId;
    public ?string $payoutAddress;
    public ?string $payoutExtraId;

    /**
     * @param string      $fromCurrency  Ticker of the currency to send (e.g. "btc").
     * @param string      $toCurrency    Ticker of the currency to receive (e.g. "eth").
     * @param string      $address       Recipient's wallet address.
     * @param string      $fromAmount    Amount to send.
     * @param string      $fromNetwork   Network of the sending currency (e.g. "btc").
     * @param string      $toNetwork     Network of the receiving currency (e.g. "erc20").
     * @param string|null $toAmount      Desired amount to receive (for reverse type).
     * @param string|null $extraId       Extra ID / memo / tag for the recipient.
     * @param string      $refundAddress Address for refunds if the exchange fails.
     * @param string|null $refundExtraId Extra ID / memo / tag for the refund address.
     * @param string      $flow          Exchange flow: "standard" or "fixed-rate".
     * @param string      $type          Exchange type: "direct" or "reverse".
     * @param string|null $payinAddress  Pre-generated deposit address (private transfers).
     * @param string|null $payinExtraId  Extra ID for the deposit address.
     * @param string|null $payoutAddress Alternative payout address.
     * @param string|null $payoutExtraId Extra ID for the payout address.
     */
    public function __construct(
        string $fromCurrency,
        string $toCurrency,
        string $address,
        string $fromAmount,
        string $fromNetwork = '',
        string $toNetwork = '',
        ?string $toAmount = null,
        ?string $extraId = null,
        string $refundAddress = '',
        ?string $refundExtraId = null,
        string $flow = 'standard',
        string $type = 'direct',
        ?string $payinAddress = null,
        ?string $payinExtraId = null,
        ?string $payoutAddress = null,
        ?string $payoutExtraId = null,
    ) {
        $this->fromCurrency = $fromCurrency;
        $this->toCurrency = $toCurrency;
        $this->fromNetwork = $fromNetwork;
        $this->toNetwork = $toNetwork;
        $this->fromAmount = $fromAmount;
        $this->toAmount = $toAmount;
        $this->address = $address;
        $this->extraId = $extraId;
        $this->refundAddress = $refundAddress;
        $this->refundExtraId = $refundExtraId;
        $this->flow = $flow;
        $this->type = $type;
        $this->payinAddress = $payinAddress;
        $this->payinExtraId = $payinExtraId;
        $this->payoutAddress = $payoutAddress;
        $this->payoutExtraId = $payoutExtraId;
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
        if ($this->payinAddress !== null) {
            $data['payinAddress'] = $this->payinAddress;
        }
        if ($this->payinExtraId !== null) {
            $data['payinExtraId'] = $this->payinExtraId;
        }
        if ($this->payoutAddress !== null) {
            $data['payoutAddress'] = $this->payoutAddress;
        }
        if ($this->payoutExtraId !== null) {
            $data['payoutExtraId'] = $this->payoutExtraId;
        }

        return $data;
    }
}
