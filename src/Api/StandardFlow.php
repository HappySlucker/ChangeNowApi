<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Enum\ExchangeType;
use ChangeNow\Enum\Flow;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Request\CreateExchangeRequest;
use ChangeNow\Model\Response\AvailablePair;
use ChangeNow\Model\Response\CreatedExchange;
use ChangeNow\Model\Response\EstimatedAmount;
use ChangeNow\Model\Response\ExchangeRange;

class StandardFlow extends BaseApi
{
    /**
     * Returns the estimated exchange amount for a standard (floating-rate)
     * direct exchange based on the amount you send.
     *
     * @param string      $fromCurrency        Ticker of the currency to send (e.g. "btc").
     * @param string      $toCurrency          Ticker of the currency to receive (e.g. "eth").
     * @param string      $fromAmount          Amount to send (e.g. "1.5").
     * @param string|null $toCurrencyNetwork   Network of the receiving currency (e.g. "erc20").
     * @param string|null $fromCurrencyNetwork Network of the sending currency (e.g. "btc").
     *
     * @throws ChangeNowException
     */
    public function getEstimatedAmount(
        string $fromCurrency,
        string $toCurrency,
        string $fromAmount,
        ?string $toCurrencyNetwork = null,
        ?string $fromCurrencyNetwork = null,
    ): EstimatedAmount {
        $query = [
            'fromCurrency' => $fromCurrency,
            'toCurrency' => $toCurrency,
            'fromAmount' => $fromAmount,
        ];
        if ($toCurrencyNetwork !== null) {
            $query['toCurrencyNetwork'] = $toCurrencyNetwork;
        }
        if ($fromCurrencyNetwork !== null) {
            $query['fromCurrencyNetwork'] = $fromCurrencyNetwork;
        }

        $response = $this->client->get(ChangeNowClient::v1('/exchange-amount'), $query);
        $data = $this->decode($response);

        return EstimatedAmount::fromArray($data);
    }

    /**
     * Returns a list of all available trading pairs with their current
     * exchange rates for the standard (floating-rate) flow.
     *
     * @return AvailablePair[]
     *
     * @throws ChangeNowException
     */
    public function getAvailablePairs(): array
    {
        $response = $this->client->get(ChangeNowClient::v1('/market-info'));
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): AvailablePair => AvailablePair::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns the minimum exchangeable amount for a given pair of currencies.
     *
     * @param string            $fromCurrency Ticker of the currency to send.
     * @param string            $toCurrency   Ticker of the currency to receive.
     * @param string|null       $fromNetwork  Network of the sending currency.
     * @param string|null       $toNetwork    Network of the receiving currency.
     * @param Flow|null         $flow         Exchange flow: "standard" or "fixed-rate".
     * @param ExchangeType|null $type         Exchange type: "direct" or "reverse".
     *
     * @throws ChangeNowException
     */
    public function getMinAmount(
        string $fromCurrency,
        string $toCurrency,
        ?string $fromNetwork = null,
        ?string $toNetwork = null,
        ?Flow $flow = null,
        ?ExchangeType $type = null,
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
        if ($flow !== null) {
            $query['flow'] = $flow->value;
        }
        if ($type !== null) {
            $query['type'] = $type->value;
        }

        $response = $this->client->get(ChangeNowClient::v1('/min-amount'), $query);
        $data = $this->decode($response);

        return ExchangeRange::fromArray($data);
    }

    /**
     * Returns the minimum and maximum exchangeable amounts for a given pair.
     *
     * @param string            $fromCurrency Ticker of the currency to send.
     * @param string            $toCurrency   Ticker of the currency to receive.
     * @param string|null       $fromNetwork  Network of the sending currency.
     * @param string|null       $toNetwork    Network of the receiving currency.
     * @param Flow|null         $flow         Exchange flow: "standard" or "fixed-rate".
     * @param ExchangeType|null $type         Exchange type: "direct" or "reverse".
     *
     * @throws ChangeNowException
     */
    public function getExchangeRange(
        string $fromCurrency,
        string $toCurrency,
        ?string $fromNetwork = null,
        ?string $toNetwork = null,
        ?Flow $flow = null,
        ?ExchangeType $type = null,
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
        if ($flow !== null) {
            $query['flow'] = $flow->value;
        }
        if ($type !== null) {
            $query['type'] = $type->value;
        }

        $response = $this->client->get(ChangeNowClient::v1('/exchange-range'), $query);
        $data = $this->decode($response);

        return ExchangeRange::fromArray($data);
    }

    /**
     * Creates a new standard (floating-rate) exchange transaction.
     *
     * @param CreateExchangeRequest $request The exchange details.
     *
     * @throws ChangeNowException
     */
    public function createExchange(CreateExchangeRequest $request): CreatedExchange
    {
        $response = $this->client->post(ChangeNowClient::v1('/transactions/' . $this->client->getApiKey()), $request->toArray());
        $data = $this->decode($response);

        return CreatedExchange::fromArray($data);
    }
}
