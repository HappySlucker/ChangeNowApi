<?php

declare(strict_types=1);

namespace ChangeNow\Enum;

/**
 * Represents the exchange transaction type.
 *
 * - DIRECT: You specify how much you send, the API calculates the receive amount.
 * - REVERSE: You specify how much you want to receive, the API calculates the send amount.
 */
enum ExchangeType: string
{
    case DIRECT = 'direct';
    case REVERSE = 'reverse';
}
