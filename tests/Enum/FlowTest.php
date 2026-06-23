<?php

declare(strict_types=1);

namespace ChangeNow\Tests\Enum;

use ChangeNow\Enum\Flow;
use PHPUnit\Framework\TestCase;

class FlowTest extends TestCase
{
    public function testValues(): void
    {
        $this->assertSame('standard', Flow::STANDARD->value);
        $this->assertSame('fixed-rate', Flow::FIXED_RATE->value);
    }
}
