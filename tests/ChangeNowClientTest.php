<?php

declare(strict_types=1);

namespace ChangeNow\Tests;

use ChangeNow\Api\Common;
use ChangeNow\Api\ExchangeActions;
use ChangeNow\Api\FixedRateFlow;
use ChangeNow\Api\Markets;
use ChangeNow\Api\PrivateTransfer;
use ChangeNow\Api\StandardFlow;
use ChangeNow\Api\V2Exchange;
use ChangeNow\Api\Validate;
use ChangeNow\ChangeNowClient;
use GuzzleHttp\ClientInterface;
use PHPUnit\Framework\TestCase;

class ChangeNowClientTest extends TestCase
{
    public function testConstructorWithApiKey(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $this->assertSame('test-api-key', $client->getApiKey());
    }

    public function testConstructorWithCustomHttpClient(): void
    {
        $httpClient = $this->createMock(ClientInterface::class);
        $client = new ChangeNowClient('test-api-key', $httpClient);
        $this->assertSame($httpClient, $client->getHttpClient());
    }

    public function testCommonReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $common1 = $client->common();
        $common2 = $client->common();
        $this->assertInstanceOf(Common::class, $common1);
        $this->assertSame($common1, $common2);
    }

    public function testStandardFlowReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $sf1 = $client->standardFlow();
        $sf2 = $client->standardFlow();
        $this->assertInstanceOf(StandardFlow::class, $sf1);
        $this->assertSame($sf1, $sf2);
    }

    public function testFixedRateFlowReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $fr1 = $client->fixedRateFlow();
        $fr2 = $client->fixedRateFlow();
        $this->assertInstanceOf(FixedRateFlow::class, $fr1);
        $this->assertSame($fr1, $fr2);
    }

    public function testExchangeActionsReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $ea1 = $client->exchangeActions();
        $ea2 = $client->exchangeActions();
        $this->assertInstanceOf(ExchangeActions::class, $ea1);
        $this->assertSame($ea1, $ea2);
    }

    public function testPrivateTransferReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $pt1 = $client->privateTransfer();
        $pt2 = $client->privateTransfer();
        $this->assertInstanceOf(PrivateTransfer::class, $pt1);
        $this->assertSame($pt1, $pt2);
    }

    public function testMarketsReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $m1 = $client->markets();
        $m2 = $client->markets();
        $this->assertInstanceOf(Markets::class, $m1);
        $this->assertSame($m1, $m2);
    }

    public function testValidateReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $v1 = $client->validate();
        $v2 = $client->validate();
        $this->assertInstanceOf(Validate::class, $v1);
        $this->assertSame($v1, $v2);
    }

    public function testV2ExchangeReturnsSingleton(): void
    {
        $client = new ChangeNowClient('test-api-key');
        $v1 = $client->v2Exchange();
        $v2 = $client->v2Exchange();
        $this->assertInstanceOf(V2Exchange::class, $v1);
        $this->assertSame($v1, $v2);
    }
}
