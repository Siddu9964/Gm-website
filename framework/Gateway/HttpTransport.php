<?php

declare(strict_types=1);

namespace GM\Framework\Gateway;

use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;

/**
 * Distributed HTTP/JSON microservice transport powered by PHP cURL (including curl_multi concurrency).
 */
final class HttpTransport implements TransportInterface
{
    /**
     * @param array<string, array<string, mixed>> $services
     */
    public function __construct(
        private readonly array $services,
        private readonly int $timeoutMs = 5000
    ) {
    }

    public function mode(): string
    {
        return 'http';
    }

    public function send(string $serviceName, Request $request): Response
    {
        $res = $this->sendBatch(['single' => ['service' => $serviceName, 'request' => $request]]);
        return $res['single'] ?? Response::error("Microservice {$serviceName} failed", 502);
    }

    /**
     * @param array<string, array{service: string, request: Request}> $calls
     * @return array<string, Response>
     */
    public function sendBatch(array $calls): array
    {
        if (!function_exists('curl_multi_init')) {
            $out = [];
            foreach ($calls as $key => $call) {
                $out[$key] = $this->sendWithStreams($call['service'], $call['request']);
            }
            return $out;
        }

        $mh = curl_multi_init();
        $handles = [];
        $responses = [];

        foreach ($calls as $key => $call) {
            $serviceName = $call['service'];
            $request = $call['request'];
            $meta = $this->services[$serviceName] ?? null;

            if (!is_array($meta) || empty($meta['url'])) {
                $responses[$key] = Response::error("Unknown microservice: {$serviceName}", 502);
                continue;
            }

            $baseUrl = rtrim((string) $meta['url'], '/');
            $query = $request->allQuery();
            $qs = $query !== [] ? ('?' . http_build_query($query)) : '';
            $targetUrl = $baseUrl . $request->path() . $qs;

            $ch = curl_init($targetUrl);
            if ($ch === false) {
                $responses[$key] = Response::error("Failed to initialize HTTP client for {$serviceName}", 502);
                continue;
            }

            $headers = [
                'Accept: application/json',
                'X-Hospital-Branch: ' . $request->branch(),
                'X-Forwarded-By: gm-api-gateway',
            ];
            if ($request->header('x-correlation-id')) {
                $headers[] = 'X-Correlation-ID: ' . $request->header('x-correlation-id');
            }

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $request->method());
            curl_setopt($ch, CURLOPT_TIMEOUT_MS, $this->timeoutMs);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT_MS, min(1500, $this->timeoutMs));

            if ($request->method() === 'POST') {
                $payload = json_encode($request->body(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $headers[] = 'Content-Type: application/json';
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload ?: '{}');
            }

            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_multi_add_handle($mh, $ch);
            $handles[$key] = ['handle' => $ch, 'service' => $serviceName];
        }

        if ($handles !== []) {
            do {
                $status = curl_multi_exec($mh, $active);
                if ($active) {
                    curl_multi_select($mh, 0.05);
                }
            } while ($active && $status === CURLM_OK);

            foreach ($handles as $key => $info) {
                $ch = $info['handle'];
                $serviceName = $info['service'];
                $raw = curl_multi_getcontent($ch);
                $err = curl_error($ch);

                if ($raw === null || $raw === '' && $err !== '') {
                    $responses[$key] = Response::error("Microservice {$serviceName} unavailable: {$err}", 503, [
                        'service' => $serviceName,
                    ]);
                } else {
                    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 502;
                    $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
                    $body = substr((string) $raw, $headerSize);
                    $decoded = json_decode($body, true);
                    $responses[$key] = new Response(
                        $httpCode,
                        $body,
                        ['Content-Type' => 'application/json; charset=utf-8', 'X-Microservice' => $serviceName],
                        is_array($decoded) ? $decoded : null
                    );
                }

                curl_multi_remove_handle($mh, $ch);
                curl_close($ch);
            }
        }

        curl_multi_close($mh);
        return $responses;
    }

    private function sendWithStreams(string $serviceName, Request $request): Response
    {
        $meta = $this->services[$serviceName] ?? null;
        if (!is_array($meta) || empty($meta['url'])) {
            return Response::error("Unknown microservice: {$serviceName}", 502);
        }

        $baseUrl = rtrim((string) $meta['url'], '/');
        $query = $request->allQuery();
        $qs = $query !== [] ? ('?' . http_build_query($query)) : '';
        $targetUrl = $baseUrl . $request->path() . $qs;

        $headers = "Accept: application/json\r\nX-Hospital-Branch: " . $request->branch() . "\r\n";
        $opts = [
            'http' => [
                'method' => $request->method(),
                'timeout' => max(1, (int) ceil($this->timeoutMs / 1000)),
                'ignore_errors' => true,
            ],
        ];
        if ($request->method() === 'POST') {
            $headers .= "Content-Type: application/json\r\n";
            $opts['http']['content'] = json_encode($request->body(), JSON_UNESCAPED_UNICODE) ?: '{}';
        }
        $opts['http']['header'] = $headers;

        $ctx = stream_context_create($opts);
        $body = @file_get_contents($targetUrl, false, $ctx);
        if ($body === false) {
            return Response::error("Microservice {$serviceName} unavailable", 503);
        }

        $status = 200;
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $status = (int) $m[1];
        }
        $decoded = json_decode($body, true);

        return new Response(
            $status,
            $body,
            ['Content-Type' => 'application/json; charset=utf-8', 'X-Microservice' => $serviceName],
            is_array($decoded) ? $decoded : null
        );
    }
}
