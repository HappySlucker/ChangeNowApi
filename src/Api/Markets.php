<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Response\AvailablePair;
use ChangeNow\Model\Response\Currency;
use ChangeNow\Model\Response\EstimatedAmount;
use ChangeNow\Model\Response\ExchangeRange;
use ChangeNow\Model\Response\MarketEstimate;

class Markets extends BaseApi
{
    /**
     * Returns a list of available currencies with optional filters
     * for active status, buy support, and sell support.
     *
     * @param bool      $active Filter by active currencies (default: true).
     * @param bool|null $buy    Filter by currencies available for buying.
     * @param bool|null $sell   Filter by currencies available for selling.
     *
     * @return Currency[]
     *
     * @throws ChangeNowException
     */
    public function getCurrencies(
        bool $active = true,
        ?bool $buy = null,
        ?bool $sell = null,
    ): array {
        $query = ['active' => $active];
        if ($buy !== null) {
            $query['buy'] = $buy;
        }
        if ($sell !== null) {
            $query['sell'] = $sell;
        }

        $response = $this->client->get(ChangeNowClient::v2('/currencies'), $query);
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): Currency => Currency::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns the minimum exchangeable amount for a given currency pair (V2).
     *
     * @param string      $fromCurrency Ticker of the currency to send.
     * @param string      $toCurrency   Ticker of the currency to receive.
     * @param string|null $fromNetwork  Network of the sending currency.
     * @param string|null $toNetwork    Network of the receiving currency.
     *
     * @throws ChangeNowException
     */
    public function getMinAmount(
        string $fromCurrency,
        string $toCurrency,
        ?string $fromNetwork = null,
        ?string $toNetwork = null,
    ): ExchangeRange {
        $query = [
            'fromCurrency' => $fromCurrency,
            'toCurrency' => $toCurrency,
        ];
        if ($fromNetwork !== null) {
            $query['fromNetwork'] = $fromNetwork;
        }
        if ($toNetwork !== null) {
            $query['toNetwork'] = $toNetwork;
        }

        $response = $this->client->get(ChangeNowClient::v2('/min-amount'), $query);
        $data = $this->decode($response);

        return ExchangeRange::fromArray($data);
    }

    /**
     * Returns a list of all available trading pairs with current exchange rates (V2).
     *
     * @return AvailablePair[]
     *
     * @throws ChangeNowException
     */
    public function getAvailablePairs(): array
    {
        $response = $this->client->get(ChangeNowClient::v2('/market-info'));
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): AvailablePair => AvailablePair::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns the minimum and maximum exchangeable amounts for a given pair (V2).
     *
     * @param string      $fromCurrency Ticker of the currency to send.
     * @param string      $toCurrency   Ticker of the currency to receive.
     * @param string|null $fromNetwork  Network of the sending currency.
     * @param string|null $toNetwork    Network of the receiving currency.
     *
     * @throws ChangeNowException
     */
    public function getExchangeRange(
        string $fromCurrency,
        string $toCurrency,
        ?string $fromNetwork = null,
        ?string $toNetwork = null,
    ): ExchangeRange {
        $query = [
            'fromCurrency' => $fromCurrency,
            'toCurrency' => $toCurrency,
        ];
        if ($fromNetwork !== null) {
            $query['fromNetwork'] = $fromNetwork;
        }
        if ($toNetwork !== null) {
            $query['toNetwork'] = $toNetwork;
        }

        $response = $this->client->get(ChangeNowClient::v2('/exchange-range'), $query);
        $data = $this->decode($response);

        return ExchangeRange::fromArray($data);
    }

    /**
     * Returns the estimated exchange amount for a given pair (V2).
     *
     * @param string      $fromCurrency Ticker of the currency to send.
     * @param string      $toCurrency   Ticker of the currency to receive.
     * @param string      $fromAmount   Amount to send.
     * @param string|null $fromNetwork  Network of the sending currency.
     * @param string|null $toNetwork    Network of the receiving currency.
     *
     * @throws ChangeNowException
     */
    public function getEstimatedAmount(
        string $fromCurrency,
        string $toCurrency,
        string $fromAmount,
        ?string $fromNetwork = null,
        ?string $toNetwork = null,
    ): EstimatedAmount {
        $query = [
            'fromCurrency' => $fromCurrency,
            'toCurrency' => $toCurrency,
            'fromAmount' => $fromAmount,
        ];
        if ($fromNetwork !== null) {
            $query['fromNetwork'] = $fromNetwork;
        }
        if ($toNetwork !== null) {
            $query['toNetwork'] = $toNetwork;
        }

        $response = $this->client->get(ChangeNowClient::v2('/exchange-amount'), $query);
        $data = $this->decode($response);

        return EstimatedAmount::fromArray($data);
    }

    /**
     * Returns an estimate for a fiat-to-crypto or crypto-to-fiat exchange.
     *
     * @param string      $fromCurrency Ticker of the source currency (fiat or crypto).
     * @param string      $toCurrency   Ticker of the target currency (crypto or fiat).
     * @param string      $fromAmount   Amount in the source currency.
     * @param string|null $fromNetwork  Network of the source currency.
     * @param string|null $toNetwork    Network of the target currency.
     *
     * @throws ChangeNowException
     */
    public function estimateFiatCrypto(
        string $fromCurrency,
        string $toCurrency,
        string $fromAmount,
        ?string $fromNetwork = null,
        ?string $toNetwork = null,
    ): MarketEstimate {
        $body = [
            'fromCurrency' => $fromCurrency,
            'toCurrency' => $toCurrency,
            'fromAmount' => $fromAmount,
        ];
        if ($fromNetwork !== null) {
            $body['fromNetwork'] = $fromNetwork;
        }
        if ($toNetwork !== null) {
            $body['toNetwork'] = $toNetwork;
        }

        $response = $this->client->post(
            ChangeNowClient::v2('/market/estimate-fiat-crypto'),
            $body,
        );
        $data = $this->decode($response);

        return MarketEstimate::fromArray($data);
    }
}
