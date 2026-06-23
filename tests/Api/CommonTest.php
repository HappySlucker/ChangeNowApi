<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Model\Response\CurrencyInfo;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class CommonTest extends TestCase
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
            ->with('GET', '/v1/currencies', $this->arrayHasKey('headers'))
            ->willReturn(new Response(200, [], \json_encode([
                ['ticker' => 'btc', 'name' => 'Bitcoin', 'image' => 'btc.png', 'hasExternalId' => false, 'isExtraIdSupported' => false, 'isFiat' => false, 'featured' => true, 'isStable' => false, 'supportsFixedRate' => true, 'network' => 'btc', 'tokenContract' => null, 'buy' => true, 'sell' => true, 'legacyTicker' => ''],
            ])));

        $currencies = $this->client->common()->getCurrencies();

        $this->assertCount(1, $currencies);
        $this->assertSame('btc', $currencies[0]->ticker);
        $this->assertSame('Bitcoin', $currencies[0]->name);
    }

    public function testGetCurrenciesWithFilters(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/currencies', $this->callback(
                fn (array $options): bool =>
                ($options['query']['active'] ?? null) === true &&
                ($options['query']['fixedRate'] ?? null) === true,
            ))
            ->willReturn(new Response(200, [], '[]'));

        $this->client->common()->getCurrencies(active: true, fixedRate: true);
    }

    public function testGetCurrenciesTo(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/currencies-to/btc', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                ['ticker' => 'eth', 'name' => 'Ethereum', 'image' => 'eth.png', 'hasExternalId' => false, 'isExtraIdSupported' => false, 'isFiat' => false, 'featured' => false, 'isStable' => false, 'supportsFixedRate' => true, 'network' => 'eth', 'tokenContract' => null, 'buy' => true, 'sell' => true, 'legacyTicker' => ''],
            ])));

        $currencies = $this->client->common()->getCurrenciesTo('btc');

        $this->assertCount(1, $currencies);
        $this->assertSame('eth', $currencies[0]->ticker);
    }

    public function testGetCurrencyInfo(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/currency-info/btc', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'warnings' => [['text' => 'Test warning', 'type' => 'info']],
                'wallets' => [['title' => 'Test Wallet', 'wallet' => '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa', 'network' => 'btc']],
            ])));

        $info = $this->client->common()->getCurrencyInfo('btc');

        $this->assertInstanceOf(CurrencyInfo::class, $info);
        $this->assertCount(1, $info->warnings);
        $this->assertSame('Test warning', $info->warnings[0]->text);
        $this->assertCount(1, $info->wallets);
        $this->assertSame('Test Wallet', $info->wallets[0]->title);
    }

    public function testGetTransactions(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/transactions/test-key', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                ['id' => 'tx1', 'status' => 'finished', 'payinAddress' => 'addr1', 'payoutAddress' => 'addr2', 'fromCurrency' => 'btc', 'toCurrency' => 'eth', 'amountExpectedFrom' => '1', 'amountExpectedTo' => '15', 'createdAt' => '2024-01-01', 'type' => 'direct', 'flow' => 'standard'],
            ])));

        $transactions = $this->client->common()->getTransactions(limit: 10);

        $this->assertCount(1, $transactions);
        $this->assertSame('tx1', $transactions[0]->id);
        $this->assertSame('finished', $transactions[0]->status->value);
    }

    public function testGetTransactionStatus(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v1/transactions/tx123/test-key', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'id' => 'tx123', 'status' => 'finished', 'payinAddress' => 'addr1', 'payoutAddress' => 'addr2', 'fromCurrency' => 'btc', 'toCurrency' => 'eth', 'amountExpectedFrom' => '1', 'amountExpectedTo' => '15', 'createdAt' => '2024-01-01', 'type' => 'direct', 'flow' => 'standard',
            ])));

        $tx = $this->client->common()->getTransactionStatus('tx123');

        $this->assertSame('tx123', $tx->id);
        $this->assertSame('finished', $tx->status->value);
    }

    public function testErrorResponse(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->willReturn(new Response(400, [], \json_encode([
                'message' => 'Invalid currency',
            ])));

        $this->expectException(\ChangeNow\Exception\ChangeNowException::class);
        $this->expectExceptionMessage('Invalid currency');

        $this->client->common()->getCurrencies();
    }
}
