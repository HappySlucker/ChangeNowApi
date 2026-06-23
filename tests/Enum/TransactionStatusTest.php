<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Enum;

use ChangeNow\Enum\TransactionStatus;
use PHPUnit\Framework\TestCase;

class TransactionStatusTest extends TestCase
{
    public function testValues(): void
    {
        $this->assertSame('new', TransactionStatus::NEW->value);
        $this->assertSame('waiting', TransactionStatus::WAITING->value);
        $this->assertSame('confirming', TransactionStatus::CONFIRMING->value);
        $this->assertSame('exchanging', TransactionStatus::EXCHANGING->value);
        $this->assertSame('sending', TransactionStatus::SENDING->value);
        $this->assertSame('finished', TransactionStatus::FINISHED->value);
        $this->assertSame('failed', TransactionStatus::FAILED->value);
        $this->assertSame('refunded', TransactionStatus::REFUNDED->value);
        $this->assertSame('verifying', TransactionStatus::VERIFYING->value);
        $this->assertSame('hold', TransactionStatus::HOLD->value);
        $this->assertSame('expired', TransactionStatus::EXPIRED->value);
    }
}
