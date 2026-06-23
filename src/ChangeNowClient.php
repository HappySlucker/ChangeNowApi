<?php

declare(strict_types=1);

namespace ChangeNow;

use ChangeNow\Api\Common;
use ChangeNow\Api\ExchangeActions;
use ChangeNow\Api\FixedRateFlow;
use ChangeNow\Api\Markets;
use ChangeNow\Api\PrivateTransfer;
use ChangeNow\Api\StandardFlow;
use ChangeNow\Api\V2Exchange;
use ChangeNow\Api\Validate;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Main entry point for the ChangeNOW API library.
 *
 * Provides lazy-loaded access to all API service modules:
 * common, standardFlow, fixedRateFlow, markets, exchangeActions,
 * privateTransfer, validate, and v2Exchange.
 *
 * @see https://api.changenow.io
 */
class ChangeNowClient
{
    private const string BASE_URI = 'https://api.changenow.io';
    private const string V1_PATH = '/v1';
    private const string V2_PATH = '/v2';

    private ClientInterface $httpClient;

    private ?Common $common = null;
    private ?StandardFlow $standardFlow = null;
    private ?FixedRateFlow $fixedRateFlow = null;
    private ?ExchangeActions $exchangeActions = null;
    private ?PrivateTransfer $privateTransfer = null;
    private ?Markets $markets = null;
    private ?Validate $validate = null;
    private ?V2Exchange $v2Exchange = null;

    /**
     * @param string               $apiKey     Your ChangeNOW API key.
     * @param ClientInterface|null $httpClient Optional custom Guzzle client
     *                                         (useful for mocking in tests).
     */
    public function __construct(
        private readonly string $apiKey,
        ?ClientInterface $httpClient = null,
    ) {
        $this->httpClient = $httpClient ?? new GuzzleClient([
            'base_uri' => self::BASE_URI,
            'timeout' => 30.0,
            'http_errors' => false,
        ]);
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function getHttpClient(): ClientInterface
    {
        return $this->httpClient;
    }

    /**
     * Returns a service for V1 common endpoints:
     * currencies, currency info, transactions, status.
     */
    public function common(): Common
    {
        return $this->common ??= new Common($this);
    }

    /**
     * Returns a service for V1 standard (floating-rate) exchange flow:
     * estimates, pairs, min amount, range, exchange creation.
     */
    public function standardFlow(): StandardFlow
    {
        return $this->standardFlow ??= new StandardFlow($this);
    }

    /**
     * Returns a service for V1 fixed-rate exchange flow:
     * markets, estimates, range, exchange creation.
     */
    public function fixedRateFlow(): FixedRateFlow
    {
        return $this->fixedRateFlow ??= new FixedRateFlow($this);
    }

    /**
     * Returns a service for V2 exchange actions:
     * get available actions, continue, refund.
     */
    public function exchangeActions(): ExchangeActions
    {
        return $this->exchangeActions ??= new ExchangeActions($this);
    }

    /**
     * Returns a service for V2 private transfers:
     * estimate and create transfers between own addresses.
     */
    public function privateTransfer(): PrivateTransfer
    {
        return $this->privateTransfer ??= new PrivateTransfer($this);
    }

    /**
     * Returns a service for V2 market endpoints:
     * currencies, min amount, pairs, range, estimates, fiat/crypto.
     */
    public function markets(): Markets
    {
        return $this->markets ??= new Markets($this);
    }

    /**
     * Returns a service for V2 validation endpoints:
     * address validation and user address resolution (FIO/domain).
     */
    public function validate(): Validate
    {
        return $this->validate ??= new Validate($this);
    }

    /**
     * Returns a service for V2 exchange CRUD:
     * create, status, list by user, paginated list.
     */
    public function v2Exchange(): V2Exchange
    {
        return $this->v2Exchange ??= new V2Exchange($this);
    }

    /**
     * Performs a GET request to the given API path.
     *
     * @param string               $path  API path (e.g. "/v1/currencies").
     * @param array<string, mixed> $query Query parameters.
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function get(string $path, array $query = []): ResponseInterface
    {
        return $this->httpClient->request('GET', $path, [
            'query' => $query,
            'headers' => $this->buildHeaders(),
        ]);
    }

    /**
     * Performs a POST request to the given API path.
     *
     * @param string               $path API path (e.g. "/v2/exchange").
     * @param array<string, mixed> $body Request body as associative array.
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function post(string $path, array $body = []): ResponseInterface
    {
        return $this->httpClient->request('POST', $path, [
            'json' => $body,
            'headers' => $this->buildHeaders(),
        ]);
    }

    /**
     * Builds the default headers including the API key.
     *
     * @return array<string, string>
     */
    private function buildHeaders(): array
    {
        return [
            'x-api-key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ];
    }

    /**
     * Prepends the V1 path prefix to the given route.
     */
    public static function v1(string $path): string
    {
        return self::V1_PATH . $path;
    }

    /**
     * Prepends the V2 path prefix to the given route.
     */
    public static function v2(string $path): string
    {
        return self::V2_PATH . $path;
    }
}
