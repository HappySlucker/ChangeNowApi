<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Model\Request\V2CreateExchangeRequest;
use ChangeNow\Model\Response\CreatedExchange;
use ChangeNow\Model\Response\ExchangeListResult;
use ChangeNow\Model\Response\Transaction;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class V2ExchangeTest extends TestCase
{
    private ClientInterface $httpClient;
    private ChangeNowClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->client = new ChangeNowClient('test-key', $this->httpClient);
    }

    public function testCreate(): void
    {
        $request = new V2CreateExchangeRequest(
            fromCurrency: 'btc',
            toCurrency: 'eth',
            fromNetwork: 'btc',
            toNetwork: 'eth',
            fromAmount: '1',
            address: '0xRecipient',
        );

        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/exchange', $this->callback(
                fn (array $options): bool =>
                ($options['json']['fromCurrency'] ?? '') === 'btc',
            ))
            ->willReturn(new Response(200, [], \json_encode([
                'payinAddress' => '1Payin',
                'payoutAddress' => '0xRecipient',
                'id' => 'v2tx123',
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

        $result = $this->client->v2Exchange()->create($request);

        $this->assertInstanceOf(CreatedExchange::class, $result);
        $this->assertSame('v2tx123', $result->id);
    }

    public function testGetStatus(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/exchange/by-id/v2tx123', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'id' => 'v2tx123',
                'status' => 'finished',
                'payinAddress' => '1Payin',
                'payoutAddress' => '0xRecipient',
                'fromCurrency' => 'btc',
                'toCurrency' => 'eth',
                'amountExpectedFrom' => '1',
                'amountExpectedTo' => '15.5',
                'createdAt' => '2024-01-01T00:00:00Z',
                'type' => 'direct',
                'flow' => 'standard',
            ])));

        $tx = $this->client->v2Exchange()->getStatus('v2tx123');

        $this->assertInstanceOf(Transaction::class, $tx);
        $this->assertSame('finished', $tx->status->value);
    }

    public function testGetByUser(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/exchange/by-user/user123', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                ['id' => 'tx1', 'status' => 'finished', 'payinAddress' => 'a', 'payoutAddress' => 'b', 'fromCurrency' => 'btc', 'toCurrency' => 'eth', 'amountExpectedFrom' => '1', 'amountExpectedTo' => '15', 'createdAt' => '2024-01-01', 'type' => 'direct', 'flow' => 'standard'],
            ])));

        $result = $this->client->v2Exchange()->getByUser('user123');

        $this->assertCount(1, $result);
        $this->assertSame('tx1', $result[0]->id);
    }

    public function testList(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', '/v2/exchange/10/0', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'transactions' => [
                    ['id' => 'tx1', 'status' => 'finished', 'payinAddress' => 'a', 'payoutAddress' => 'b', 'fromCurrency' => 'btc', 'toCurrency' => 'eth', 'amountExpectedFrom' => '1', 'amountExpectedTo' => '15', 'createdAt' => '2024-01-01', 'type' => 'direct', 'flow' => 'standard'],
                ],
                'total' => 1,
                'skip' => 0,
                'limit' => 10,
            ])));

        $result = $this->client->v2Exchange()->list(10, 0);

        $this->assertInstanceOf(ExchangeListResult::class, $result);
        $this->assertCount(1, $result->transactions);
        $this->assertSame(1, $result->total);
    }
}
