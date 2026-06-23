<?php

declare(strict_types=1);

namespace ChangeNow\Model\Response;

/**
 * Represents a currency available on the ChangeNOW platform.
 */
final readonly class Currency
{
    /**
     * Creates a Currency from API response data.
     *
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            ticker: (string) ($data['ticker'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            image: (string) ($data['image'] ?? ''),
            hasExternalId: (bool) ($data['hasExternalId'] ?? false),
            isExtraIdSupported: (bool) ($data['isExtraIdSupported'] ?? false),
            isFiat: (bool) ($data['isFiat'] ?? false),
            featured: (bool) ($data['featured'] ?? false),
            isStable: (bool) ($data['isStable'] ?? false),
            supportsFixedRate: (bool) ($data['supportsFixedRate'] ?? false),
            network: (string) ($data['network'] ?? ''),
            tokenContract: (string) ($data['tokenContract'] ?? null),
            buy: (bool) ($data['buy'] ?? false),
            sell: (bool) ($data['sell'] ?? false),
            legacyTicker: (string) ($data['legacyTicker'] ?? ''),
        );
    }

    /**
     * @param string      $ticker             Currency ticker symbol (e.g. "btc").
     * @param string      $name               Full currency name (e.g. "Bitcoin").
     * @param string      $image              URL to the currency logo.
     * @param bool        $hasExternalId      Whether the currency requires an extra ID.
     * @param bool        $isExtraIdSupported Whether the currency supports extra IDs.
     * @param bool        $isFiat             Whether the currency is fiat.
     * @param bool        $featured           Whether the currency is featured.
     * @param bool        $isStable           Whether the currency is a stablecoin.
     * @param bool        $supportsFixedRate  Whether fixed-rate is supported.
     * @param string      $network            Network identifier (e.g. "btc", "erc20").
     * @param string|null $tokenContract      Contract address of the token (if any).
     * @param bool        $buy                Whether buying via ChangeNOW is available.
     * @param bool        $sell               Whether selling via ChangeNOW is available.
     * @param string      $legacyTicker       Legacy ticker if the currency was renamed.
     */
    public function __construct(
        public string $ticker,
        public string $name,
        public string $image,
        public bool $hasExternalId,
        public bool $isExtraIdSupported,
        public bool $isFiat,
        public bool $featured,
        public bool $isStable,
        public bool $supportsFixedRate,
        public string $network,
        public ?string $tokenContract,
        public bool $buy,
        public bool $sell,
        public string $legacyTicker,
    ) {
    }
}
