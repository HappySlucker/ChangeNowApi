<?php

declare(strict_types=1);

namespace ChangeNow\Enum;

/**
 * Represents all possible states of an exchange transaction.
 */
enum TransactionStatus: string
{
    case NEW = 'new';
    case WAITING = 'waiting';
    case CONFIRMING = 'confirming';
    case EXCHANGING = 'exchanging';
    case SENDING = 'sending';
    case FINISHED = 'finished';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';
    case VERIFYING = 'verifying';
    case HOLD = 'hold';
    case EXPIRED = 'expired';
}
