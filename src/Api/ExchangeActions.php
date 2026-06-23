<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Request\ExchangeActionRequest;
use ChangeNow\Model\Response\ActionsResponse;
use ChangeNow\Model\Response\ContinueResponse;
use ChangeNow\Model\Response\RefundResponse;

class ExchangeActions extends BaseApi
{
    /**
     * Returns a list of available actions for a specific exchange transaction.
     * Actions represent options the user can take (e.g. continue, refund).
     *
     * @param string $transactionId The ID of the exchange transaction.
     *
     * @throws ChangeNowException
     */
    public function getAvailableActions(string $transactionId): ActionsResponse
    {
        $response = $this->client->post(
            ChangeNowClient::v2('/exchange-actions/' . \rawurlencode($transactionId)),
        );
        $data = $this->decode($response);

        return ActionsResponse::fromArray($data);
    }

    /**
     * Continues an exchange that was put on hold.
     * Provide a new payout address or extra ID if required.
     *
     * @param ExchangeActionRequest $request The action details including the transaction ID,
     *                                       action type "continue", address and optional extra ID.
     *
     * @throws ChangeNowException
     */
    public function continueExchange(ExchangeActionRequest $request): ContinueResponse
    {
        $response = $this->client->post(
            ChangeNowClient::v2('/exchange-actions/continue'),
            $request->toArray(),
        );
        $data = $this->decode($response);

        return ContinueResponse::fromArray($data);
    }

    /**
     * Refunds an exchange that cannot be completed.
     * The funds will be sent to the specified refund address.
     *
     * @param ExchangeActionRequest $request The action details including the transaction ID,
     *                                       action type "refund" and refund address.
     *
     * @throws ChangeNowException
     */
    public function refundExchange(ExchangeActionRequest $request): RefundResponse
    {
        $response = $this->client->post(
            ChangeNowClient::v2('/exchange-actions/refund'),
            $request->toArray(),
        );
        $data = $this->decode($response);

        return RefundResponse::fromArray($data);
    }
}
