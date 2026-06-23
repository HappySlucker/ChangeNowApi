<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Model\Response\MarketEstimate;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class MarketsTest extends TestCase
{
    private ClientInterface $httpClient;
    private ChangeNowClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->client = new ChangeNowClient('test-key', $this->httpClient);
    }

    public function testGetCurrencies(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/currencies', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                ['ticker' => 'btc', 'name' => 'Bitcoin', 'image' => '', 'hasExternalId' => false, 'isExtraIdSupported' => false, 'isFiat' => false, 'featured' => true, 'isStable' => false, 'supportsFixedRate' => true, 'network' => 'btc', 'tokenContract' => null, 'buy' => true, 'sell' => true, 'legacyTicker' => ''],
            ])));

        $currencies = $this->client->markets()->getCurrencies();

        $this->assertCount(1, $currencies);
        $this->assertSame('btc', $currencies[0]->ticker);
    }

    public function testGetMinAmount(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/min-amount', $this->anything())
            ->willReturn(new Response(200, [], \json_encode(['minAmount' => '0.001', 'maxAmount' => '100'])));

        $range = $this->client->markets()->getMinAmount('btc', 'eth');

        $this->assertSame('0.001', $range->minAmount);
    }

    public function testGetAvailablePairs(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/market-info', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                ['from' => 'btc', 'to' => 'eth', 'flow' => 'standard', 'rate' => '15.5', 'minAmount' => '0.001', 'maxAmount' => '100'],
            ])));

        $pairs = $this->client->markets()->getAvailablePairs();

        $this->assertCount(1, $pairs);
        $this->assertSame('btc', $pairs[0]->from);
    }

    public function testGetExchangeRange(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/exchange-range', $this->anything())
            ->willReturn(new Response(200, [], \json_encode(['minAmount' => '0.01', 'maxAmount' => '50'])));

        $range = $this->client->markets()->getExchangeRange('btc', 'eth');

        $this->assertSame('0.01', $range->minAmount);
    }

    public function testGetEstimatedAmount(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/exchange-amount', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'estimatedAmount' => '15.5',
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

        $result = $this->client->markets()->getEstimatedAmount('btc', 'eth', '1');

        $this->assertSame('15.5', $result->estimatedAmount);
    }

    public function testEstimateFiatCrypto(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/market/estimate-fiat-crypto', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'estimatedAmount' => '50000',
                'isValid' => true,
                'networkFee' => '0.001',
            ])));

        $result = $this->client->markets()->estimateFiatCrypto('usd', 'btc', '50000');

        $this->assertInstanceOf(MarketEstimate::class, $result);
        $this->assertSame('50000', $result->estimatedAmount);
        $this->assertTrue($result->isValid);
    }
}
