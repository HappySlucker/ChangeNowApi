<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Model\Request\ExchangeActionRequest;
use ChangeNow\Model\Response\ActionsResponse;
use ChangeNow\Model\Response\ContinueResponse;
use ChangeNow\Model\Response\RefundResponse;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class ExchangeActionsTest extends TestCase
{
    private ClientInterface $httpClient;
    private ChangeNowClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->client = new ChangeNowClient('test-key', $this->httpClient);
    }

    public function testGetAvailableActions(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/exchange-actions/tx123', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'actions' => [
                    [
                        'id' => 'act1',
                        'type' => 'continue',
                        'value' => '15',
                        'price' => '15.5',
                        'deposit' => '1',
                        'depositFee' => '0',
                        'withdrawalFee' => '0',
                        'payinFee' => '0',
                        'payoutFee' => '0',
                        'payinNetworkFee' => '0',
                        'payoutNetworkFee' => '0',
                        'minAmount' => '0.001',
                        'maxAmount' => '100',
                    ],
                ],
            ])));

        $response = $this->client->exchangeActions()->getAvailableActions('tx123');

        $this->assertInstanceOf(ActionsResponse::class, $response);
        $this->assertCount(1, $response->actions);
        $this->assertSame('continue', $response->actions[0]->type);
    }

    public function testContinueExchange(): void
    {
        $request = new ExchangeActionRequest(
            id: 'tx123',
            action: 'continue',
            address: '0xNewAddress',
        );

        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/exchange-actions/continue', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'id' => 'tx123',
                'status' => 'exchanging',
                'type' => 'direct',
                'fromCurrency' => 'btc',
                'toCurrency' => 'eth',
                'deposit' => '1',
                'depositFee' => '0',
                'withdrawalFee' => '0',
                'payinFee' => '0',
                'payoutFee' => '0',
                'payinNetworkFee' => '0',
                'payoutNetworkFee' => '0',
                'amountExpectedFrom' => '1',
                'payinAddress' => '1Payin',
                'payoutAddress' => '0xNewAddress',
            ])));

        $result = $this->client->exchangeActions()->continueExchange($request);

        $this->assertInstanceOf(ContinueResponse::class, $result);
        $this->assertSame('tx123', $result->id);
        $this->assertSame('exchanging', $result->status);
    }

    public function testRefundExchange(): void
    {
        $request = new ExchangeActionRequest(
            id: 'tx123',
            action: 'refund',
            address: '1RefundAddress',
        );

        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/exchange-actions/refund', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'id' => 'tx123',
                'status' => 'refunded',
                'amountExpectedTo' => '14.5',
                'amountToSend' => null,
                'amountToReceive' => null,
                'payinExtraId' => null,
                'payoutExtraId' => null,
            ])));

        $result = $this->client->exchangeActions()->refundExchange($request);

        $this->assertInstanceOf(RefundResponse::class, $result);
        $this->assertSame('tx123', $result->id);
        $this->assertSame('refunded', $result->status);
    }
}
