<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Contains detailed information about a currency,
 * including warnings and recommended wallets.
 */
final readonly class CurrencyInfo
{
    /**
     * Creates a CurrencyInfo from API response data.
     *
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            warnings: \array_map(
                static fn (mixed $w): Warning => Warning::fromArray((array) $w),
                (array) ($data['warnings'] ?? []),
            ),
            wallets: \array_map(
                static fn (mixed $w): Wallet => Wallet::fromArray((array) $w),
                (array) ($data['wallets'] ?? []),
            ),
        );
    }

    /**
     * @param Warning[] $warnings List of warnings about the currency.
     * @param Wallet[]  $wallets  List of recommended wallets.
     */
    public function __construct(
        /** @var Warning[] */
        public array $warnings,
        /** @var Wallet[] */
        public array $wallets,
    ) {
    }
}

/**
 * A warning message regarding a currency (e.g. network issues).
 */
final readonly class Warning
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
            type: (string) ($data['type'] ?? ''),
        );
    }

    /**
     * @param string $text Warning description.
     * @param string $type Warning severity or category.
     */
    public function __construct(
        public string $text,
        public string $type,
    ) {
    }
}

/**
 * A recommended wallet for storing a currency.
 */
final readonly class Wallet
{
    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            wallet: (string) ($data['wallet'] ?? ''),
            network: (string) ($data['network'] ?? ''),
        );
    }

    /**
     * @param string $title   Wallet name.
     * @param string $wallet  Wallet address.
     * @param string $network Network identifier.
     */
    public function __construct(
        public string $title,
        public string $wallet,
        public string $network,
    ) {
    }
}
