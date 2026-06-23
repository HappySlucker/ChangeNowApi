<?php

declare(strict_types=1);

namespace ChangeNow\Model\Request;

/**
 * Represents a request to perform an action on an exchange (V2).
 *
 * Used for both "continue" and "refund" actions.
 */
final class ExchangeActionRequest
{
    /**
     * @param string      $id            The exchange transaction ID.
     * @param string      $action        Action type: "continue" or "refund".
     * @param string      $address       New payout address (for continue) or refund address.
     * @param string|null $extraId       Extra ID / memo for the address.
     * @param string|null $refundAddress Alternative refund address.
     * @param string|null $refundExtraId Extra ID for the refund address.
     */
    public function __construct(
        public string $id,
        public string $action,
        public string $address,
        public ?string $extraId = null,
        public ?string $refundAddress = null,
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
            'id' => $this->id,
            'action' => $this->action,
            'address' => $this->address,
            'extraId' => $this->extraId,
            'refundAddress' => $this->refundAddress,
            'refundExtraId' => $this->refundExtraId,
        ];
    }
}
