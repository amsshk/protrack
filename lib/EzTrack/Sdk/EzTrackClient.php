<?php

namespace EzTrack\Sdk;

class EzTrackClient
{
    private $config;

    public function __construct(Config $config = null)
    {
        $this->config = $config ?: new Config();
    }

    public function authenticate()
    {
        $result = $this->makeApiCall('GET', '');
        return is_array($result);
    }

    public function getVehicles()
    {
        $result = $this->makeApiCall('GET', 'vehicles');

        if (isset($result['vehicles']) && is_array($result['vehicles'])) {
            return $result['vehicles'];
        }

        return [];
    }

    public function getPositions($vehicleId = null)
    {
        $params = [];
        if ($vehicleId !== null) {
            $params['vehicleId'] = $vehicleId;
        }

        $result = $this->makeApiCall('GET', 'positions', $params);

        if (isset($result['positions']) && is_array($result['positions'])) {
            return $result['positions'];
        }

        // Local fleet feed compatibility: infer positions from vehicle payload.
        if (isset($result['vehicles']) && is_array($result['vehicles'])) {
            $positions = [];
            foreach ($result['vehicles'] as $vehicle) {
                if (!isset($vehicle['position']) || !is_array($vehicle['position'])) {
                    continue;
                }

                $positions[] = [
                    'deviceId' => $vehicle['id'] ?? null,
                    'latitude' => $vehicle['position']['lat'] ?? null,
                    'longitude' => $vehicle['position']['lng'] ?? null,
                    'timestamp' => $vehicle['lastUpdate'] ?? date('Y-m-d H:i:s'),
                ];
            }
            return $positions;
        }

        return [];
    }

    public function makeApiCall($method, $endpoint, $data = null)
    {
        $method = strtoupper($method);
        $url = $this->buildUrl($endpoint);
        $headers = [
            'Accept: application/json',
        ];

        $apiKey = $this->config->getApiKey();
        if (!empty($apiKey)) {
            $headers[] = 'Authorization: Bearer ' . $apiKey;
            $headers[] = 'X-API-Key: ' . $apiKey;
        }

        $timeout = (int) $this->config->getTimeout();
        if ($timeout < 1) {
            $timeout = 30;
        }

        $body = null;
        if (is_array($data)) {
            if ($method === 'GET') {
                $query = http_build_query($data);
                if ($query !== '') {
                    $url .= (strpos($url, '?') !== false ? '&' : '?') . $query;
                }
            } else {
                $body = json_encode($data);
                $headers[] = 'Content-Type: application/json';
            }
        }

        $raw = $this->request($method, $url, $headers, $body, $timeout);
        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        return ['raw' => $raw];
    }

    private function buildUrl($endpoint)
    {
        $base = rtrim($this->config->getApiUrl(), '/');
        $endpoint = ltrim((string) $endpoint, '/');

        if ($endpoint === '') {
            return $base;
        }

        return $base . '/' . $endpoint;
    }

    private function request($method, $url, array $headers, $body, $timeout)
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            if ($body !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            }

            $response = curl_exec($ch);
            $errno = curl_errno($ch);
            curl_close($ch);

            if ($errno !== 0 || $response === false) {
                return '';
            }

            return (string) $response;
        }

        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'header' => implode("\r\n", $headers),
                'content' => $body ?: '',
                'timeout' => $timeout,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return '';
        }

        return (string) $response;
    }
}
