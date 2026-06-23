<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Response\AddressValidation;

class Validate extends BaseApi
{
    /**
     * Validates a cryptocurrency address to ensure it is correct
     * and belongs to the specified currency network.
     *
     * @param string      $currency Ticker of the currency (e.g. "btc").
     * @param string      $address  The wallet address to validate.
     * @param string|null $extraId  Optional extra ID / memo / tag.
     *
     * @throws ChangeNowException
     */
    public function address(string $currency, string $address, ?string $extraId = null): AddressValidation
    {
        $body = [
            'currency' => $currency,
            'address' => $address,
        ];
        if ($extraId !== null) {
            $body['extraId'] = $extraId;
        }

        $response = $this->client->post(
            ChangeNowClient::v2('/validate/address'),
            $body,
        );
        $data = $this->decode($response);

        return AddressValidation::fromArray($data);
    }

    /**
     * Resolves a user address via FIO, domain, or other naming services.
     *
     * @param string $currency Ticker of the currency.
     * @param string $address  The human-readable name or domain to resolve.
     *
     * @return array<string, mixed>
     *
     * @throws ChangeNowException
     */
    public function userAddress(string $currency, string $address): array
    {
        $body = [
            'currency' => $currency,
            'address' => $address,
        ];

        $response = $this->client->post(
            ChangeNowClient::v2('/validate/user-address'),
            $body,
        );

        return $this->decode($response);
    }
}
