<?php

declare(strict_types=1);

namespace ChangeNow\Enum;

/**
 * Represents the exchange flow type.
 *
 * - STANDARD: Floating-rate exchange (rate changes with market).
 * - FIXED_RATE: Fixed-rate exchange (rate locked at creation).
 */
enum Flow: string
{
    case STANDARD = 'standard';
    case FIXED_RATE = 'fixed-rate';
}
