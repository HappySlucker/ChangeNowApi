<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Model;

use ChangeNow\Model\Response\Currency;
use PHPUnit\Framework\TestCase;

class CurrencyTest extends TestCase
{
    public function testFromArray(): void
    {
        $data = [
            'ticker' => 'btc',
            'name' => 'Bitcoin',
            'image' => 'https://example.com/btc.png',
            'hasExternalId' => false,
            'isExtraIdSupported' => true,
            'isFiat' => false,
            'featured' => true,
            'isStable' => false,
            'supportsFixedRate' => true,
            'network' => 'btc',
            'tokenContract' => null,
            'buy' => true,
            'sell' => true,
            'legacyTicker' => '',
        ];

        $currency = Currency::fromArray($data);

        $this->assertSame('btc', $currency->ticker);
        $this->assertSame('Bitcoin', $currency->name);
        $this->assertFalse($currency->hasExternalId);
        $this->assertTrue($currency->isExtraIdSupported);
        $this->assertFalse($currency->isFiat);
        $this->assertTrue($currency->featured);
        $this->assertTrue($currency->supportsFixedRate);
    }

    public function testFromArrayWithDefaults(): void
    {
        $currency = Currency::fromArray(['ticker' => 'eth', 'name' => 'Ethereum']);

        $this->assertSame('eth', $currency->ticker);
        $this->assertSame('Ethereum', $currency->name);
        $this->assertFalse($currency->hasExternalId);
        $this->assertFalse($currency->isFiat);
        $this->assertSame('', $currency->network);
    }
}
