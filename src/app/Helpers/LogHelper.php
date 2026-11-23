<?php

namespace App\Helpers;

//use App\Events\Telegram\TelegramSendMessageEvent;
use Illuminate\Support\Str;
use Monolog\Formatter\LineFormatter;
use Monolog\Logger;
use Sentry\Severity;

class LogHelper
{

    /**
     * Sensitive keys are in lowercase
     */
    private const SENSITIVE_WORDS = [
        'password',
    ];


    /**
     * @var string
     */
    private static ?string $logId = null;

    /**
     * @return string
     */
    public static function getLogId(): string
    {
        return self::$logId ?? self::boot();
    }

    /**
     * @return string
     */
    public static function boot(): string
    {
        self::$logId = 'LANDING_OFFICIAL' . Str::random(10);
        return self::$logId;
    }

    /**
     * @param $logger Logger
     * @return void
     */
    public function __invoke($logger): void
    {
        $logId = self::getLogId();
        foreach ($logger->getHandlers() as $handler) {
            $handler->setFormatter(new LineFormatter(
                "[%datetime%] %channel% [_%level_name%_] [$logId] %message% %context% %extra%\n",
                "Y-m-d H:i:s"
            ));
        }

        $logger->pushProcessor(function ($record) {
            $filteredContext = $this->hideSensitiveData($record->context);
            return $record->with(context: $filteredContext);
        });

        $logger->listen(function ($e) use ($logId) {
            if ($e->level === 'error') {
                $msg = "[$logId] ";
                $msg .= $e->message ?? "- Log error: Unknown\n" . json_encode(['log_data' => $e->context ?? '']);

                $level = Severity::error();
                app('sentry')->captureMessage($msg, $level);

                // Disabled temporarily to avoid masking the original exception
                // when the Telegram event classes are unavailable in this app.
                // event(new TelegramSendMessageEvent($msg, TelegramHelper::getBotTokenRequestLogError()));
            }
        });
    }

    /**
     * - can't apply for float number
     *
     * @param array $data
     * @return array
     */
    public function hideSensitiveData(array $data): array
    {
        try {
            $str = json_encode($data, JSON_UNESCAPED_SLASHES);
            $joinWords = implode('|', self::SENSITIVE_WORDS);
            $pattern = '/(\\\\*"(' . $joinWords . ')\\\\*"):\s*(\\\\*"[a-zA-Z0-9_*-@\s\\\\]+"|\d+)/im';
            $total = preg_match_all($pattern, $str, $matches, PREG_PATTERN_ORDER, 0);
            if ($total > 0 && !empty($matches[0]) && !empty($matches[1])) {
                foreach ($matches[0] as $i => $match) {
                    $key = $matches[1][$i];
                    $val = $matches[3][$i];
                    $hideVal = '*****';
                    $firstDoubleQuote = strpos($val, '"', 0);
                    if ($firstDoubleQuote === 0) {
                        // if str hasn't backslash
                        $replace = $key . ':' . '"' . $hideVal . '"';
                    } elseif ($firstDoubleQuote > 0) {
                        // if str has multiple backslash
                        $delimiter = str_repeat('\\', $firstDoubleQuote) . '"';
                        $replace = $key . ':' . $delimiter . $hideVal . $delimiter;
                    } elseif ($firstDoubleQuote === false) {
                        if (!filter_var($val, FILTER_VALIDATE_INT)) { // if value is not integer
                            continue;
                        }

                        if (strpos($key, '\\') !== false) {
                            $replace = $key . ':\"******\"';
                        } else {
                            $replace = $key . ':"' . $hideVal . '"';
                        }
                    }
                    $str = str_replace($matches[0][$i], $replace, $str);
                }
            }
            $result = json_decode($str, true);

            if (is_array($result)) {
                return $result;
            }
        } catch (\Exception $e) {
            $logId = self::$logId;
            $msg = "[$logId] ";
            $msg .= $e->getMessage() ?? "- Log error: when hide sensitive key \n" . json_encode(['log_data' => $e->getMessage() ?? '']);
            $level = Severity::error();
            app('sentry')->captureMessage($msg, $level);
        }
        return $data;
    }
}
