<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Enum\ExchangeType;
use ChangeNow\Enum\Flow;
use ChangeNow\Model\Request\CreateExchangeRequest;
use ChangeNow\Model\Response\AvailablePair;
use ChangeNow\Model\Response\CreatedExchange;
use ChangeNow\Model\Response\EstimatedAmount;
use ChangeNow\Model\Response\ExchangeRange;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class StandardFlowTest extends TestCase
{
    private ClientInterface $httpClient;
    private ChangeNowClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->client = new ChangeNowClient('test-key', $this->httpClient);
    }

    public function testGetEstimatedAmount(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/exchange-amount', $this->callback(
                fn (array $options): bool =>
                ($options['query']['fromCurrency'] ?? '') === 'btc' &&
                ($options['query']['toCurrency'] ?? '') === 'eth' &&
                ($options['query']['fromAmount'] ?? '') === '1',
            ))
            ->willReturn(new Response(200, [], \json_encode([
                'estimatedAmount' => '15.5',
                'transactionSpeedForecast' => 'fast',
                'warningMessage' => null,
                'networkFee' => '0.001',
                'payinNetworkFee' => '0.0005',
                'payoutNetworkFee' => '0.0005',
                'payinFee' => '0',
                'payoutFee' => '0',
                'depositFee' => '0',
                'withdrawalFee' => '0',
                'isValid' => true,
            ])));

        $result = $this->client->standardFlow()->getEstimatedAmount('btc', 'eth', '1');

        $this->assertInstanceOf(EstimatedAmount::class, $result);
        $this->assertSame('15.5', $result->estimatedAmount);
        $this->assertTrue($result->isValid);
    }

    public function testGetAvailablePairs(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/market-info', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                ['from' => 'btc', 'to' => 'eth', 'flow' => 'standard', 'rate' => '15.5', 'minAmount' => '0.001', 'maxAmount' => '100'],
            ])));

        $pairs = $this->client->standardFlow()->getAvailablePairs();

        $this->assertCount(1, $pairs);
        $this->assertSame('btc', $pairs[0]->from);
        $this->assertInstanceOf(AvailablePair::class, $pairs[0]);
    }

    public function testGetMinAmount(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/min-amount', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'minAmount' => '0.001',
                'maxAmount' => '100',
            ])));

        $range = $this->client->standardFlow()->getMinAmount('btc', 'eth', flow: Flow::STANDARD, type: ExchangeType::DIRECT);

        $this->assertInstanceOf(ExchangeRange::class, $range);
        $this->assertSame('0.001', $range->minAmount);
        $this->assertSame('100', $range->maxAmount);
    }

    public function testGetExchangeRange(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/exchange-range', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'minAmount' => '0.01',
                'maxAmount' => '50',
            ])));

        $range = $this->client->standardFlow()->getExchangeRange('btc', 'eth');

        $this->assertSame('0.01', $range->minAmount);
    }

    public function testCreateExchange(): void
    {
        $request = new CreateExchangeRequest(
            fromCurrency: 'btc',
            toCurrency: 'eth',
            address: '0xRecipient',
            fromAmount: '1',
        );

        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v1/transactions/test-key', $this->callback(
                fn (array $options): bool =>
                ($options['json']['fromCurrency'] ?? '') === 'btc' &&
                ($options['json']['address'] ?? '') === '0xRecipient',
            ))
            ->willReturn(new Response(200, [], \json_encode([
                'payinAddress' => '1Payin',
                'payoutAddress' => '0xRecipient',
                'id' => 'tx123',
                'amountExpectedFrom' => '1',
                'amountExpectedTo' => '15.5',
                'fromCurrency' => 'btc',
                'toCurrency' => 'eth',
                'currencyFromNetwork' => 'btc',
                'currencyToNetwork' => 'eth',
                'status' => 'new',
                'type' => 'direct',
                'flow' => 'standard',
                'createdAt' => '2024-01-01T00:00:00Z',
            ])));

        $result = $this->client->standardFlow()->createExchange($request);

        $this->assertInstanceOf(CreatedExchange::class, $result);
        $this->assertSame('tx123', $result->id);
        $this->assertSame('1Payin', $result->payinAddress);
    }
}
