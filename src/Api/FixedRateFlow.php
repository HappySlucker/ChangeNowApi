<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Request\CreateExchangeRequest;
use ChangeNow\Model\Response\CreatedExchange;
use ChangeNow\Model\Response\EstimatedAmount;
use ChangeNow\Model\Response\ExchangeRange;
use ChangeNow\Model\Response\FixedRateMarket;

class FixedRateFlow extends BaseApi
{
    /**
     * Returns a list of all available markets for fixed-rate exchanges.
     *
     * @return FixedRateMarket[]
     *
     * @throws ChangeNowException
     */
    public function getMarkets(): array
    {
        $response = $this->client->get(ChangeNowClient::v1('/market-info/fixed-rate'));
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): FixedRateMarket => FixedRateMarket::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns the estimated amount for a fixed-rate direct exchange
     * based on the amount you send.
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

        $response = $this->client->get(ChangeNowClient::v1('/exchange-amount/fixed-rate'), $query);
        $data = $this->decode($response);

        return EstimatedAmount::fromArray($data);
    }

    /**
     * Returns the estimated amount for a fixed-rate reverse exchange
     * based on the amount you want to receive.
     *
     * @param string      $fromCurrency Ticker of the currency to send.
     * @param string      $toCurrency   Ticker of the currency to receive.
     * @param string      $toAmount     Desired amount to receive.
     * @param string|null $fromNetwork  Network of the sending currency.
     * @param string|null $toNetwork    Network of the receiving currency.
     *
     * @throws ChangeNowException
     */
    public function getEstimatedAmountReverse(
        string $fromCurrency,
        string $toCurrency,
        string $toAmount,
        ?string $fromNetwork = null,
        ?string $toNetwork = null,
    ): EstimatedAmount {
        $query = [
            'fromCurrency' => $fromCurrency,
            'toCurrency' => $toCurrency,
            'toAmount' => $toAmount,
        ];
        if ($fromNetwork !== null) {
            $query['fromNetwork'] = $fromNetwork;
        }
        if ($toNetwork !== null) {
            $query['toNetwork'] = $toNetwork;
        }

        $response = $this->client->get(ChangeNowClient::v1('/exchange-amount/fixed-rate'), $query);
        $data = $this->decode($response);

        return EstimatedAmount::fromArray($data);
    }

    /**
     * Returns the minimum and maximum exchangeable amounts
     * for a fixed-rate exchange pair.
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

        $response = $this->client->get(ChangeNowClient::v1('/exchange-range/fixed-rate'), $query);
        $data = $this->decode($response);

        return ExchangeRange::fromArray($data);
    }

    /**
     * Creates a new fixed-rate exchange transaction.
     *
     * This method automatically sets the flow to "fixed-rate".
     * Set the `type` field on the request to "reverse" for a reverse fixed-rate exchange.
     *
     * @param CreateExchangeRequest $request The exchange details.
     *
     * @throws ChangeNowException
     */
    public function createExchange(CreateExchangeRequest $request): CreatedExchange
    {
        $body = $request->toArray();
        $body['flow'] = 'fixed-rate';

        $response = $this->client->post(ChangeNowClient::v1('/transactions/' . $this->client->getApiKey()), $body);
        $data = $this->decode($response);

        return CreatedExchange::fromArray($data);
    }
}
