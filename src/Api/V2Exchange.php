<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Request\V2CreateExchangeRequest;
use ChangeNow\Model\Response\CreatedExchange;
use ChangeNow\Model\Response\ExchangeListResult;
use ChangeNow\Model\Response\Transaction;

class V2Exchange extends BaseApi
{
    /**
     * Creates a new exchange transaction using the V2 API.
     *
     * Supports both standard and fixed-rate flows, as well as direct and reverse types.
     *
     * @param V2CreateExchangeRequest $request The exchange details.
     *
     * @throws ChangeNowException
     */
    public function create(V2CreateExchangeRequest $request): CreatedExchange
    {
        $response = $this->client->post(
            ChangeNowClient::v2('/exchange'),
            $request->toArray(),
        );
        $data = $this->decode($response);

        return CreatedExchange::fromArray($data);
    }

    /**
     * Returns the current status of a V2 exchange transaction by its ID.
     *
     * @param string $id The exchange transaction ID.
     *
     * @throws ChangeNowException
     */
    public function getStatus(string $id): Transaction
    {
        $response = $this->client->get(
            ChangeNowClient::v2('/exchange/by-id/' . \rawurlencode($id)),
        );
        $data = $this->decode($response);

        return Transaction::fromArray($data);
    }

    /**
     * Returns all exchange transactions associated with a given external user ID.
     *
     * @param string $externalId Your external user identifier.
     *
     * @return Transaction[]
     *
     * @throws ChangeNowException
     */
    public function getByUser(string $externalId): array
    {
        $response = $this->client->get(
            ChangeNowClient::v2('/exchange/by-user/' . \rawurlencode($externalId)),
        );
        $data = $this->decode($response);

        return \array_map(
            static fn (mixed $item): Transaction => Transaction::fromArray((array) $item),
            $data,
        );
    }

    /**
     * Returns a paginated list of all exchange transactions associated with the API key (V2).
     *
     * @param int $limit  Number of transactions per page (default: 10).
     * @param int $offset Number of transactions to skip (default: 0).
     *
     * @throws ChangeNowException
     */
    public function list(int $limit = 10, int $offset = 0): ExchangeListResult
    {
        $response = $this->client->get(
            ChangeNowClient::v2('/exchange/' . $limit . '/' . $offset),
        );
        $data = $this->decode($response);

        return ExchangeListResult::fromArray($data);
    }
}
