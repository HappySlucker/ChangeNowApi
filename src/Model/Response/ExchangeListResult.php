<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents a paginated list of exchange transactions.
 */
final readonly class ExchangeListResult
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            transactions: \array_map(
                static fn (mixed $t): Transaction => Transaction::fromArray((array) $t),
                (array) ($data['transactions'] ?? []),
            ),
            total: (int) ($data['total'] ?? 0),
            skip: (int) ($data['skip'] ?? 0),
            limit: (int) ($data['limit'] ?? 0),
        );
    }

    /**
     * @param Transaction[] $transactions List of transactions on this page.
     * @param int           $total        Total number of transactions.
     * @param int           $skip         Number of items skipped.
     * @param int           $limit        Number of items per page.
     */
    public function __construct(
        /** @var Transaction[] */
        public array $transactions,
        public int $total,
        public int $skip,
        public int $limit,
    ) {
    }
}
