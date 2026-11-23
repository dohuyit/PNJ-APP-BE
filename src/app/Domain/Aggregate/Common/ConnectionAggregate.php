<?php

namespace App\Domain\Aggregate\Common;

class ConnectionAggregate
{
    private int $statusCode = 500;
    private string $status = 'success';
    private string $body = '';
    private $exception = null;

    public function __construct(int $statusCode, string $body, $exception = null)
    {
        $this->statusCode = $statusCode;
        $this->body = $body;
        $this->exception = $exception;
    }

    public function getBodyString(): string
    {
        return $this->body;
    }

    public function getBody(): array
    {
        if (!empty($this->exception)) {
            return [];
        }
        $result = json_decode($this->getBodyString(), true);
        return $result ?: [];
    }

    public function isRequestSuccess(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode <= 299 && !$this->hasRequestException();
    }

    public function hasRequestException(): bool
    {
        return !empty($this->exception);
    }

    public function getRequestException()
    {
        return $this->exception;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }


}
