<?php

namespace App\Domain\Aggregate\Common;

use App\Helpers\ErrorHelper;
use Illuminate\Support\Facades\Log;

class ErrorCodeAggregate
{
    private string $code;
    private string $message;

    public function __construct(string $code = ErrorHelper::FAILED, string $message = '')
    {
        $this->code = $code;
        if ($message) {
            $this->message = $message;
        } else {
            $this->message = __("error.$code");
        }
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function setResultSuccess(?string $message = ''): void
    {
        $this->code = ErrorHelper::SUCCESS;
        $this->message = $message ?: ErrorHelper::getMessage($this->code);
    }

    public function isSuccessCode(): bool
    {
        return $this->code === ErrorHelper::SUCCESS;
    }

}
