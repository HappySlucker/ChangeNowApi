<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Model\Request\CreatePrivateTransferRequest;
use ChangeNow\Model\Response\PrivateTransferCreated;
use ChangeNow\Model\Response\PrivateTransferEstimate;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class PrivateTransferTest extends TestCase
{
    private ClientInterface $httpClient;
    private ChangeNowClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->client = new ChangeNowClient('test-key', $this->httpClient);
    }

    public function testEstimate(): void
    {
        $request = new CreatePrivateTransferRequest(
            fromCurrency: 'btc',
            toCurrency: 'eth',
            fromNetwork: 'btc',
            toNetwork: 'eth',
            fromAmount: '1',
            payinAddress: '1Payin',
            payoutAddress: '0xPayout',
        );

        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/transfers/private-estimate', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'estimatedAmount' => '15.5',
                'payinFee' => '0',
                'payoutFee' => '0',
                'payinNetworkFee' => '0.0005',
                'payoutNetworkFee' => '0.0005',
                'isValid' => true,
            ])));

        $result = $this->client->privateTransfer()->estimate($request);

        $this->assertInstanceOf(PrivateTransferEstimate::class, $result);
        $this->assertSame('15.5', $result->estimatedAmount);
        $this->assertTrue($result->isValid);
    }

    public function testCreate(): void
    {
        $request = new CreatePrivateTransferRequest(
            fromCurrency: 'btc',
            toCurrency: 'eth',
            fromNetwork: 'btc',
            toNetwork: 'eth',
            fromAmount: '1',
            payinAddress: '1Payin',
            payoutAddress: '0xPayout',
        );

        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/transfers/private', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'id' => 'pt123',
                'payinAddress' => '1Payin',
                'payoutAddress' => '0xPayout',
                'amountExpectedFrom' => '1',
                'amountExpectedTo' => '15.5',
                'fromCurrency' => 'btc',
                'toCurrency' => 'eth',
                'payinFee' => '0',
                'payoutFee' => '0',
                'payinNetworkFee' => '0',
                'payoutNetworkFee' => '0',
                'status' => 'new',
                'createdAt' => '2024-01-01T00:00:00Z',
            ])));

        $result = $this->client->privateTransfer()->create($request);

        $this->assertInstanceOf(PrivateTransferCreated::class, $result);
        $this->assertSame('pt123', $result->id);
    }
}
