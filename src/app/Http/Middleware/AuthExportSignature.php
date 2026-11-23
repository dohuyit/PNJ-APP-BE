<?php

namespace App\Http\Middleware;

use App\Helpers\Signature;
use App\Repositories\UserRepository;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuthExportSignature
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */

    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $all = $request->all();
        $sign = $all['sign'] ?? null;
        unset($all['sign']);

        $secretKey = env('APP_KEY');
        $isValid = Signature::verifyAuthSignature(
            clientSignature: $sign,
            dataSign: $all,
            secretKey: $secretKey
        );
        if (!$isValid) {
            return abort(403, 'Liên kết không hợp lệ');
        }

        $exp = Carbon::createFromTimestamp($all['expired_at'], config('app.timezone'));
        if ($exp->lessThan(Carbon::now())) {
            return abort(403, 'Liên kết đã hết hạn');
        }

        $user = Auth::user();
        if (!$user) {
            if (!isset($all['user_gen_id'])) {
                return abort(401, 'Vui lòng đăng nhập để tải file');
            }
            $user = $this->userRepository->getByConditions(['_id' => $all['user_gen_id']]);
            if (!$user) {
                return abort(401, 'Người dùng không tồn tại');
            }
        }

        Auth::setUser($user);
        return $next($request);
    }
}
