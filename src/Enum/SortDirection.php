<?php

declare(strict_types=1);

namespace ChangeNow\Enum;

/**
 * Represents sort direction for listing endpoints.
 */
enum SortDirection: string
{
    case ASC = 'asc';
    case DESC = 'desc';
}
