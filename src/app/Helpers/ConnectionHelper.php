<?php

namespace App\Helpers;

use App\Domain\Aggregate\Common\ConnectionAggregate;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class ConnectionHelper
{
    protected static $enableLogging = true;

    /**
     * @param string $url
     * @param array $params
     * @param string $method
     * @param array $headers
     * @param array $optionOverride
     * @return array
     * @throws GuzzleException
     */
    public static function sendRequest(string $url, array $params, string $method = 'GET', array $headers = [], array $optionOverride = []): ConnectionAggregate
    {
        try {
            $start_time = microtime(true);
            $options = [
                'connect_timeout' => 10,
                'timeout' => 10,
                'http_errors' => false,
            ];

            if (!empty($headers)) {
                $options['headers'] = $headers;
            }
            if (!empty($optionOverride)) {
                $options = array_merge($options, $optionOverride);
            }
            $logBody = [
                'url' => $url,
                'method' => $method,
                'params' => $params,
                'headers' => $headers,
            ];
            self::logger('[ConnectionHelper@sendRequest] Request', $logBody, 'info');
            $client = new Client($options);
            if ($method === 'GET') {
                $response = $client->request('GET', $url, ['query' => http_build_query($params)]);
            } elseif ($method === 'POST') {
                if (!empty($optionOverride['multipart'])) {
                    $response = $client->request('POST', $url, $options);
                } else {
                    $response = $client->request('POST', $url, ['form_params' => $params]);
                }
            } elseif ($method === 'POST_RAW') {
                $response = $client->request('POST', $url, ['body' => $params]);
            } elseif ($method === 'POST_JSON') {
                $response = $client->request('POST', $url, ['body' => json_encode($params)]);
            } elseif ($method === 'POST_XML') {
                $response = $client->request('POST', $url, ['body' => $params]);
            } elseif ($method === 'DELETE') {
                $response = $client->request('DELETE', $url, ['body' => json_encode($params)]);
            } elseif ($method === 'PUT_JSON') {
                $response = $client->request('PUT', $url, ['body' => json_encode($params)]);
            } elseif ($method === 'PATCH_JSON') {
                $response = $client->request('PATCH', $url, ['body' => json_encode($params)]);
            } elseif ($method === 'POST_MULTIPART'){
                $response = $client->request('POST', $url, ['multipart' => $params]);
            }

            $logBody = [
                'url' => $url,
                'code' => $response->getStatusCode(),
                'response' => (string)$response->getBody(),
                'request_time' => microtime(true) - $start_time,
            ];
            self::logger('[ConnectionHelper@sendRequest] Response', $logBody, 'info');
            $result = new ConnectionAggregate($response->getStatusCode(), (string)$response->getBody());
            return $result;
        } catch (RequestException $e) {
            $status_code = ($e->getResponse() !== null) ? $e->getResponse()->getStatusCode() : 500;
            $error_message = $e->getMessage() ?: 'Request Error';
            $logBody = ['url' => $url, 'method' => $method, 'params' => $params];
            self::logger("[ConnectionHelper@sendRequest] RequestException - $error_message", $logBody, 'error');
            $result = new ConnectionAggregate($status_code, '', $e);
            return $result;
        } catch (ConnectException $e) {
            $status_code = 500;
            $error_message = ($e->getMessage() !== null) ? $e->getMessage() : 'Connect Error';
            $logBody = ['url' => $url, 'method' => $method, 'params' => $params];
            self::logger("[ConnectionHelper@sendRequest] ConnectException - $error_message", $logBody, 'warning');
            $result = new ConnectionAggregate($status_code, '', $e);
            return $result;
        }
    }

    private static function logger(string $message, array $params, string $type = 'info')
    {
        switch ($type) {
            case 'info':
                Log::info($message, $params);
                break;
            case 'error':
                Log::error($message, $params);
                break;
            case 'warning':
                Log::warning($message, $params);
                break;
            default:
                Log::info($message, $params);
        }
    }

    public static function disableLogging()
    {
        self::$enableLogging = false;
    }


    public static function isEnableLogging(): bool
    {
        return self::$enableLogging;
    }


}
