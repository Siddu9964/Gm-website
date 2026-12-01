<?php

declare(strict_types=1);

namespace GM\Framework\Http;

use GM\Shared\Helpers\BranchHelper;

/**
 * Immutable HTTP Request value object used uniformly by the API Gateway and all microservices.
 */
final class Request
{
    /** @var array<string, string> */
    private array $headers;

    /** @var array<string, mixed> */
    private array $query;

    /** @var array<string, mixed> */
    private array $body;

    /** @var array<string, string> */
    private array $routeParams;

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $body
     * @param array<string, string> $headers
     * @param array<string, string> $routeParams
     */
    public function __construct(
        private readonly string $method,
        private readonly string $path,
        array $query = [],
        array $body = [],
        array $headers = [],
        array $routeParams = []
    ) {
        $normalizedHeaders = [];
        foreach ($headers as $k => $v) {
            $normalizedHeaders[strtolower((string) $k)] = (string) $v;
        }
        $this->headers = $normalizedHeaders;
        $this->query = $query;
        $this->body = $body;
        $this->routeParams = $routeParams;
    }

    /**
     * Build a Request instance from PHP SAPI globals.
     */
    public static function fromGlobals(string $stripPrefix = ''): self
    {
        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $rawUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $parsedPath = (string) (parse_url($rawUri, PHP_URL_PATH) ?: '/');

        if ($stripPrefix !== '') {
            $prefix = '/' . trim($stripPrefix, '/');
            if ($prefix !== '/' && str_starts_with($parsedPath, $prefix)) {
                $parsedPath = substr($parsedPath, strlen($prefix)) ?: '/';
            }
        }

        $parsedPath = '/' . ltrim($parsedPath, '/');
        if ($parsedPath !== '/') {
            $parsedPath = rtrim($parsedPath, '/');
        }

        $headers = [];
        if (function_exists('getallheaders')) {
            foreach ((array) getallheaders() as $name => $value) {
                $headers[strtolower((string) $name)] = (string) $value;
            }
        } else {
            foreach ($_SERVER as $key => $value) {
                if (str_starts_with($key, 'HTTP_')) {
                    $headerName = strtolower(str_replace('_', '-', substr($key, 5)));
                    $headers[$headerName] = (string) $value;
                }
            }
        }

        $body = [];
        $rawBody = @file_get_contents('php://input');
        if (is_string($rawBody) && trim($rawBody) !== '') {
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) {
                $body = $decoded;
            }
        }
        if ($body === [] && $_POST !== []) {
            $body = $_POST;
        }

        return new self($method, $parsedPath, $_GET, $body, $headers);
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function withPath(string $path): self
    {
        $clean = '/' . ltrim($path, '/');
        if ($clean !== '/') {
            $clean = rtrim($clean, '/');
        }
        return new self($this->method, $clean, $this->query, $this->body, $this->headers, $this->routeParams);
    }

    /**
     * @param array<string, string> $params
     */
    public function withRouteParams(array $params): self
    {
        return new self($this->method, $this->path, $this->query, $this->body, $this->headers, $params);
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function allQuery(): array
    {
        return $this->query;
    }

    /**
     * @return array<string, mixed>
     */
    public function body(): array
    {
        return $this->body;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function header(string $name, ?string $default = null): ?string
    {
        return $this->headers[strtolower($name)] ?? $default;
    }

    /**
     * @return array<string, string>
     */
    public function headers(): array
    {
        return $this->headers;
    }

    public function routeParam(string $key, mixed $default = null): mixed
    {
        return $this->routeParams[$key] ?? $default;
    }

    /**
     * Resolve active hospital branch consistently from body, query, header, or cookie.
     */
    public function branch(): string
    {
        $raw = $this->body['branch']
            ?? $this->query['branch']
            ?? $this->header('x-hospital-branch')
            ?? ($_COOKIE['gm_branch'] ?? 'nagarabhavi');

        return BranchHelper::normalize((string) $raw);
    }
}

