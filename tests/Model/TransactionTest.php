<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Model;

use ChangeNow\Enum\TransactionStatus;
use ChangeNow\Model\Response\Transaction;
use PHPUnit\Framework\TestCase;

class TransactionTest extends TestCase
{
    public function testFromArray(): void
    {
        $data = [
            'id' => 'tx123',
            'status' => 'finished',
            'payinAddress' => '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa',
            'payoutAddress' => '0xRecipient',
            'payinExtraId' => null,
            'payoutExtraId' => null,
            'fromCurrency' => 'btc',
            'toCurrency' => 'eth',
            'amountExpectedFrom' => '1',
            'amountExpectedTo' => '15.5',
            'amountToReceive' => '15.5',
            'amountToSend' => '1',
            'payinHash' => 'abc123',
            'payoutHash' => null,
            'networkFee' => '0.001',
            'payinFee' => '0',
            'payoutFee' => '0',
            'payinNetworkFee' => '0.0005',
            'payoutNetworkFee' => '0.0005',
            'createdAt' => '2024-01-01T00:00:00Z',
            'updatedAt' => null,
            'expiredAt' => null,
            'type' => 'direct',
            'flow' => 'standard',
        ];

        $tx = Transaction::fromArray($data);

        $this->assertSame('tx123', $tx->id);
        $this->assertSame(TransactionStatus::FINISHED, $tx->status);
        $this->assertSame('btc', $tx->fromCurrency);
        $this->assertSame('1', $tx->amountExpectedFrom);
        $this->assertSame('15.5', $tx->amountExpectedTo);
        $this->assertSame('abc123', $tx->payinHash);
    }
}
