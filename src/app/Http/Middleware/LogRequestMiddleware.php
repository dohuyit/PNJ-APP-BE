<?php

namespace App\Http\Middleware;

use App\Repositories\ApplicationRepositoryInterface;
use App\Services\ApplicationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class LogRequestMiddleware
{
    /** Key nhạy cảm bị che khi ghi log (so khớp không phân biệt hoa thường). */
    private const SENSITIVE_KEYS = [
        'password', 'pass', 'old_password', 'new_password', 'token', 'access_token',
        'refresh_token', 'access_token_decoded', 'authorization', 'secret', 'secret_key',
        'client_secret', 'sign', 'signature', 'hmac', 'otp', 'api_key', 'apikey',
        'private_key', 'credential', 'pin', 'cvv',
    ];

    public function handle(Request $request, Closure $next)
    {
        Log::info('[LogRequestMiddleware] --Request', [
            'uri' => $request->path(),
            'params' => $this->redactSensitive($request->all()),
//            'headers' => $request->header(),
            'ip' => $request->getClientIp(),
        ]);

        ## set language
        $language = $request->header('Language')
            ?? $request->header('x-language')
            ?? $request->query('lang');
        $language = in_array($language, ['vi', 'en', 'bn', 'ur', 'pt', 'id', 'fil', 'zh']) ? $language : 'vi';
        App::setLocale($language);

        $response = $next($request);
        Log::info('[LogRequestMiddleware] --Response', [$this->redactSensitive(json_decode($response->getContent(), true))]);
        return $response;
    }

    /**
     * Che giá trị của các key nhạy cảm (đệ quy) trước khi ghi log.
     */
    private function redactSensitive(mixed $data): mixed
    {
        if (!is_array($data)) {
            return $data;
        }

        $redacted = [];
        foreach ($data as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), self::SENSITIVE_KEYS, true)) {
                $redacted[$key] = '***';
            } else {
                $redacted[$key] = $this->redactSensitive($value);
            }
        }

        return $redacted;
    }

}
