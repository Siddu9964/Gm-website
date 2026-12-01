<?php

declare(strict_types=1);

namespace GM\Framework\Http;

/**
 * Immutable HTTP Response abstraction shared across Gateway and Microservices.
 */
final class Response
{
    /** @var array<string, string> */
    private array $headers;

    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        private readonly int $statusCode,
        private readonly string $body,
        array $headers = [],
        private readonly ?array $jsonPayload = null
    ) {
        $this->headers = $headers;
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    public static function json(array $payload, int $statusCode = 200, array $headers = []): self
    {
        $encoded = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
        );
        if ($encoded === false) {
            $encoded = '{"success":false,"error":"JSON serialization failed"}';
            $statusCode = 500;
        }

        $mergedHeaders = array_merge(
            [
                'Content-Type' => 'application/json; charset=utf-8',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ],
            $headers
        );

        return new self($statusCode, $encoded, $mergedHeaders, $payload);
    }

    /**
     * @param array<string, mixed> $extra
     */
    public static function error(string $message, int $statusCode = 400, array $extra = []): self
    {
        return self::json(array_merge(['success' => false, 'error' => $message], $extra), $statusCode);
    }

    /**
     * @param array<string, string> $headers
     */
    public static function html(string $html, int $statusCode = 200, array $headers = []): self
    {
        $mergedHeaders = array_merge(['Content-Type' => 'text/html; charset=utf-8'], $headers);
        return new self($statusCode, $html, $mergedHeaders);
    }

    /**
     * @param array<string, string> $headers
     */
    public static function text(string $text, int $statusCode = 200, array $headers = []): self
    {
        $mergedHeaders = array_merge(['Content-Type' => 'text/plain; charset=utf-8'], $headers);
        return new self($statusCode, $text, $mergedHeaders);
    }

    public function statusCode(): int
    {
        return $this->statusCode;
    }

    public function body(): string
    {
        return $this->body;
    }

    /**
     * @return array<string, string>
     */
    public function headers(): array
    {
        return $this->headers;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function decodeJson(): ?array
    {
        if ($this->jsonPayload !== null) {
            return $this->jsonPayload;
        }
        $decoded = json_decode($this->body, true);
        return is_array($decoded) ? $decoded : null;
    }

    public function isSuccess(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode < 300;
    }

    /**
     * Emit HTTP status, CORS/content headers, and response body to client.
     */
    public function send(bool $withCors = true): void
    {
        if (!headers_sent()) {
            http_response_code($this->statusCode);
            if ($withCors) {
                header('Access-Control-Allow-Origin: *');
                header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
                header('Access-Control-Allow-Headers: Content-Type, Accept, X-Hospital-Branch, X-Correlation-ID');
            }
            foreach ($this->headers as $name => $value) {
                header("{$name}: {$value}");
            }
        }

        echo $this->body;
    }
}

