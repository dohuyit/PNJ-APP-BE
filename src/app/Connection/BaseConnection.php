<?php
namespace App\Connection;

use App\Domain\Aggregate\Common\ConnectionAggregate;
use App\Helpers\ConnectionHelper;

abstract class BaseConnection
{
    public function sendRequest(string $url, array $params, string $method = 'GET', array $headers = [], array $optionOverride = []): ConnectionAggregate
    {
        return ConnectionHelper::sendRequest($url, $params, $method, $headers, $optionOverride);
    }

}
