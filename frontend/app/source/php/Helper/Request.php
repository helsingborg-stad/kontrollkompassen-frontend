<?php /** @noinspection PhpComposerExtensionStubsInspection */

declare(strict_types=1);

namespace KoKoP\Helper;

use KoKoP\Interfaces\AbstractRequest;
use KoKoP\Interfaces\AbstractResponse;

class Request implements AbstractRequest
{
    public function get(string $url, array $queryParams = [], array $headers = []): AbstractResponse {
        return $this->send(
            'GET',
            $this->setQueryParams($url, $queryParams),
            null,
            $headers
        );
    }

    public function post(string $url, array $data = [], array $headers = []): AbstractResponse {
        return $this->send(
            'POST',
            $url,
            $data,
            $headers
        );
    }

    protected function setHeaders(array $headers): array {
        return empty($headers)
            ? []
            : array_map(fn($k, $v) => "$k: $v", array_keys($headers), $headers);
    }

    protected function setQueryParams(string $url, array $queryParams = []): string {
        return empty($queryParams)
            ? $url
            : $url . '?' . http_build_query($queryParams);
    }

    protected function send(string $method, string $url, mixed $data = null, $headers = null): AbstractResponse {
        $ch = curl_init();

        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $this->setHeaders($headers),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT        => 3000,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4, //User authentication api misconfigured. Remove when ipv6 is working.
        ];

        if ($method === 'POST' && !empty($data)) {
            $options[CURLOPT_POSTFIELDS] = json_encode($data);
            $options[CURLOPT_HTTPHEADER][] = 'Content-Type: application/json';
        }

        curl_setopt_array($ch, $options);

        $response = null;
        if (($json = curl_exec($ch)) !== false) {
            $response = json_decode($json);
        }

        return $this->createResponse(
            curl_getinfo($ch, CURLINFO_HTTP_CODE),
            $response
        );
    }

    protected function createResponse(int $statusCode, mixed $content): AbstractResponse {
        if ($statusCode === 0 || $statusCode >= 400) {
            return new Response($statusCode ?: 503, null, (object) [
                'status'   => $statusCode,
                'error'    => "Request failed with status code: $statusCode",
                'response' => (object) $content,
            ]);
        }
        return new Response(200, null, (object) $content);
    }
}
