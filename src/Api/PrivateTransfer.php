<?php

declare(strict_types=1);

namespace ChangeNow\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Exception\ChangeNowException;
use ChangeNow\Model\Request\CreatePrivateTransferRequest;
use ChangeNow\Model\Response\PrivateTransferCreated;
use ChangeNow\Model\Response\PrivateTransferEstimate;

class PrivateTransfer extends BaseApi
{
    /**
     * Returns an estimate for a private transfer between two addresses
     * that belong to the same user (both addresses must be owned by you).
     *
     * @param CreatePrivateTransferRequest $request Details of the transfer including
     *                                              currencies, networks, amounts and addresses.
     *
     * @throws ChangeNowException
     */
    public function estimate(CreatePrivateTransferRequest $request): PrivateTransferEstimate
    {
        $response = $this->client->post(
            ChangeNowClient::v2('/transfers/private-estimate'),
            $request->toArray(),
        );
        $data = $this->decode($response);

        return PrivateTransferEstimate::fromArray($data);
    }

    /**
     * Creates a private transfer between two addresses owned by the same user.
     * Both the source and destination addresses must belong to your API key.
     *
     * @param CreatePrivateTransferRequest $request Details of the transfer.
     *
     * @throws ChangeNowException
     */
    public function create(CreatePrivateTransferRequest $request): PrivateTransferCreated
    {
        $response = $this->client->post(
            ChangeNowClient::v2('/transfers/private'),
            $request->toArray(),
        );
        $data = $this->decode($response);

        return PrivateTransferCreated::fromArray($data);
    }
}
