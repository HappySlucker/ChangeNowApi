<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Api;

use ChangeNow\ChangeNowClient;
use ChangeNow\Model\Response\AddressValidation;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class ValidateTest extends TestCase
{
    private ClientInterface $httpClient;
    private ChangeNowClient $client;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->client = new ChangeNowClient('test-key', $this->httpClient);
    }

    public function testAddress(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/validate/address', $this->callback(
                fn (array $options): bool =>
                ($options['json']['currency'] ?? '') === 'btc' &&
                ($options['json']['address'] ?? '') === '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa',
            ))
            ->willReturn(new Response(200, [], \json_encode([
                'result' => true,
                'message' => 'valid',
            ])));

        $result = $this->client->validate()->address('btc', '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa');

        $this->assertInstanceOf(AddressValidation::class, $result);
        $this->assertTrue($result->result);
    }

    public function testUserAddress(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('request')
            ->with('POST', '/v2/validate/user-address', $this->anything())
            ->willReturn(new Response(200, [], \json_encode([
                'result' => true,
                'address' => 'resolved_address',
            ])));

        $result = $this->client->validate()->userAddress('btc', 'user.domain');

        $this->assertTrue($result['result']);
        $this->assertSame('resolved_address', $result['address']);
    }
}
