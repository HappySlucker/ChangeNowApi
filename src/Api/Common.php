<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Response\Currency;
use ChangeNow\Model\Response\CurrencyInfo;
use ChangeNow\Model\Response\Transaction;

class Common extends BaseApi
{
    /**
     * Returns a list of all available currencies on the ChangeNOW platform.
     *
     * @param bool|null $active    Filter by active status (default: no filter).
     * @param bool|null $fixedRate Filter by fixed-rate support (default: no filter).
     *
     * @return Currency[]
     *
     * @throws ChangeNowException
     */
    public function getCurrencies(?bool $active = null, ?bool $fixedRate = null): array
    {
        $query = [];
        if ($active !== null) {
            $query['active'] = $active;
        }
        if ($fixedRate !== null) {
            $query['fixedRate'] = $fixedRate;
        }

        $response = $this->client->get(ChangeNowClient::v1('/currencies'), $query);
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): Currency => Currency::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns currencies that can be obtained in exchange for the specified currency.
     *
     * @param string $currency Ticker of the source currency (e.g. "btc").
     *
     * @return Currency[]
     *
     * @throws ChangeNowException
     */
    public function getCurrenciesTo(string $currency): array
    {
        $response = $this->client->get(ChangeNowClient::v1('/currencies-to/' . \rawurlencode($currency)));
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): Currency => Currency::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns detailed information about a specific currency including
     * warnings, recommended wallets, and network details.
     *
     * @param string $currency Ticker of the currency (e.g. "btc").
     *
     * @throws ChangeNowException
     */
    public function getCurrencyInfo(string $currency): CurrencyInfo
    {
        $response = $this->client->get(ChangeNowClient::v1('/currency-info/' . \rawurlencode($currency)));
        $data = $this->decode($response);

        return CurrencyInfo::fromArray($data);
    }

    /**
     * Returns a list of all transactions associated with the current API key.
     *
     * @param int|null    $limit  Number of transactions per page (max: 50, default: 10).
     * @param int|null    $offset Number of transactions to skip (default: 0).
     * @param string|null $sort   Sort direction: "asc" or "desc" (default: "desc").
     *
     * @return Transaction[]
     *
     * @throws ChangeNowException
     */
    public function getTransactions(
        ?int $limit = null,
        ?int $offset = null,
        ?string $sort = null,
    ): array {
        $query = [];
        if ($limit !== null) {
            $query['limit'] = $limit;
        }
        if ($offset !== null) {
            $query['offset'] = $offset;
        }
        if ($sort !== null) {
            $query['sort'] = $sort;
        }

        $response = $this->client->get(ChangeNowClient::v1('/transactions/' . $this->client->getApiKey()), $query);
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): Transaction => Transaction::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns the current status of a transaction by its ID.
     *
     * @param string $transactionId The ID of the transaction (e.g. "abc123").
     *
     * @throws ChangeNowException
     */
    public function getTransactionStatus(string $transactionId): Transaction
    {
        $response = $this->client->get(ChangeNowClient::v1('/transactions/' . \rawurlencode($transactionId) . '/' . $this->client->getApiKey()));
        $data = $this->decode($response);

        return Transaction::fromArray($data);
    }
}
