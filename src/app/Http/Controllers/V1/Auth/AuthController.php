<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        /** @var User|null $user */
        $user = User::where('email', mb_strtolower($validated['email']))->first();

        if (!$user || !Hash::check($validated['password'], $user->getAuthPassword())) {
            return $this->responseFail(message: 'Email hoặc mật khẩu không đúng');
        }

        if ($user->getStatus() === User::STATUS_BLOCKED) {
            return $this->responseFail(message: 'Tài khoản đã bị khoá');
        }
        if ($user->getDeletedAt()) {
            return $this->responseFail(message: 'Tài khoản đã bị xoá');
        }

        $user->forceFill(['last_login_at' => Carbon::now()->getTimestamp()])->save();

        $token = $user->createToken('Login')->plainTextToken;

        return $this->responseSuccess([
            'user' => [
                'id' => (string) $user->getId(),
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'phone' => $user->getPhone(),
                'status' => $user->getStatus(),
            ],
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user && method_exists($user, 'currentAccessToken')) {
            $tokenObj = $user->currentAccessToken();
            if ($tokenObj && method_exists($tokenObj, 'delete')) {
                $tokenObj->delete();
            }
        }
        Auth::logout();
        return $this->responseSuccess(message: 'Đăng xuất thành công');
    }
}
