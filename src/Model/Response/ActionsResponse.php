<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Contains a list of available actions for an exchange transaction.
 */
final readonly class ActionsResponse
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            actions: \array_map(
                static fn (mixed $a): Action => Action::fromArray((array) $a),
                (array) ($data['actions'] ?? []),
            ),
        );
    }

    /**
     * @param Action[] $actions List of available actions.
     */
    public function __construct(
        /** @var Action[] */
        public array $actions,
    ) {
    }
}

/**
 * Represents a single action available for an exchange.
 */
final readonly class Action
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            value: (string) ($data['value'] ?? '0'),
            price: (string) ($data['price'] ?? '0'),
            deposit: (string) ($data['deposit'] ?? '0'),
            depositFee: (string) ($data['depositFee'] ?? '0'),
            withdrawalFee: (string) ($data['withdrawalFee'] ?? '0'),
            payinFee: (string) ($data['payinFee'] ?? '0'),
            payoutFee: (string) ($data['payoutFee'] ?? '0'),
            payinNetworkFee: (string) ($data['payinNetworkFee'] ?? '0'),
            payoutNetworkFee: (string) ($data['payoutNetworkFee'] ?? '0'),
            minAmount: (string) ($data['minAmount'] ?? '0'),
            maxAmount: (string) ($data['maxAmount'] ?? '0'),
        );
    }

    /**
     * @param string $id               Action identifier.
     * @param string $type             Action type ("continue" / "refund").
     * @param string $value            Action value in the destination currency.
     * @param string $price            Exchange rate for this action.
     * @param string $deposit          Deposit amount requested.
     * @param string $depositFee       Fee for processing the deposit.
     * @param string $withdrawalFee    Fee for processing the withdrawal.
     * @param string $payinFee         Fee charged on the payin side.
     * @param string $payoutFee        Fee charged on the payout side.
     * @param string $payinNetworkFee  Network fee for the deposit.
     * @param string $payoutNetworkFee Network fee for the payout.
     * @param string $minAmount        Minimum amount for this action.
     * @param string $maxAmount        Maximum amount for this action.
     */
    public function __construct(
        public string $id,
        public string $type,
        public string $value,
        public string $price,
        public string $deposit,
        public string $depositFee,
        public string $withdrawalFee,
        public string $payinFee,
        public string $payoutFee,
        public string $payinNetworkFee,
        public string $payoutNetworkFee,
        public string $minAmount,
        public string $maxAmount,
    ) {
    }
}
