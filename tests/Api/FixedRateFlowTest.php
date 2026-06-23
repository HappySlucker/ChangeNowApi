<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Model\Request\CreateExchangeRequest;
use ChangeNow\Model\Response\EstimatedAmount;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class FixedRateFlowTest extends TestCase
{
    private ClientInterface $httpClient;
    private ChangeNowClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->client = new ChangeNowClient('test-key', $this->httpClient);
    }

    public function testGetMarkets(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/market-info/fixed-rate', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                ['from' => 'btc', 'to' => 'eth', 'rate' => '15.5', 'minAmount' => '0.001', 'maxAmount' => '100'],
            ])));

        $markets = $this->client->fixedRateFlow()->getMarkets();

        $this->assertCount(1, $markets);
        $this->assertSame('btc', $markets[0]->from);
        $this->assertSame('15.5', $markets[0]->rate);
    }

    public function testGetEstimatedAmount(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/exchange-amount/fixed-rate', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'estimatedAmount' => '15.5',
                'transactionSpeedForecast' => 'fast',
                'warningMessage' => null,
                'networkFee' => '0.001',
                'payinNetworkFee' => '0',
                'payoutNetworkFee' => '0',
                'payinFee' => '0',
                'payoutFee' => '0',
                'depositFee' => '0',
                'withdrawalFee' => '0',
                'isValid' => true,
            ])));

        $result = $this->client->fixedRateFlow()->getEstimatedAmount('btc', 'eth', '1');

        $this->assertInstanceOf(EstimatedAmount::class, $result);
        $this->assertSame('15.5', $result->estimatedAmount);
    }

    public function testGetEstimatedAmountReverse(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/exchange-amount/fixed-rate', $this->callback(
                fn (array $options): bool =>
                isset($options['query']['toAmount']) && $options['query']['toAmount'] === '15',
            ))
            ->willReturn(new Response(200, [], \json_encode([
                'estimatedAmount' => '0.97',
                'transactionSpeedForecast' => 'fast',
                'warningMessage' => null,
                'networkFee' => '0',
                'payinNetworkFee' => '0',
                'payoutNetworkFee' => '0',
                'payinFee' => '0',
                'payoutFee' => '0',
                'depositFee' => '0',
                'withdrawalFee' => '0',
                'isValid' => true,
            ])));

        $result = $this->client->fixedRateFlow()->getEstimatedAmountReverse('btc', 'eth', '15');

        $this->assertSame('0.97', $result->estimatedAmount);
    }

    public function testGetExchangeRange(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/exchange-range/fixed-rate', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'minAmount' => '0.01',
                'maxAmount' => '50',
            ])));

        $range = $this->client->fixedRateFlow()->getExchangeRange('btc', 'eth');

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
                ($options['json']['flow'] ?? '') === 'fixed-rate',
            ))
            ->willReturn(new Response(200, [], \json_encode([
                'payinAddress' => '1Payin',
                'payoutAddress' => '0xRecipient',
                'id' => 'tx456',
                'amountExpectedFrom' => '1',
                'amountExpectedTo' => '15.5',
                'fromCurrency' => 'btc',
                'toCurrency' => 'eth',
                'currencyFromNetwork' => 'btc',
                'currencyToNetwork' => 'eth',
                'status' => 'new',
                'type' => 'direct',
                'flow' => 'fixed-rate',
                'createdAt' => '2024-01-01T00:00:00Z',
            ])));

        $result = $this->client->fixedRateFlow()->createExchange($request);

        $this->assertSame('tx456', $result->id);
        $this->assertSame('fixed-rate', $result->flow);
    }
}
