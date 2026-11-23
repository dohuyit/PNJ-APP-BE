<?php

namespace App\Providers;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use App\Helpers\LogHelper;
use App\Models\Permission;
use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->useLangPath(base_path('lang'));
    }

    public function boot(): void
    {
        if (!\App\Helpers\EnvHelper::isLocal()) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
        LogHelper::boot();
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
        $this->checkPermission();
        $this->configureRateLimiting();
    }

    private function checkPermission(): void
    {
        Gate::before(function (User $user, string $ability) {
            // Tài khoản bị khoá / đã xoá — chặn mọi quyền.
            if ($user->getStatus() === User::STATUS_BLOCKED || $user->getDeletedAt()) {
                return false;
            }
            // Super Admin — bypass.
            if ($user->isSuperAdmin()) {
                return true;
            }
            // null = không can thiệp, để Gate::define quyết.
            return null;
        });

        // Đăng ký Gate cho mọi "module.action" derive từ Permission::getDefaultModules().
        foreach (Permission::getAllAbilities() as $ability) {
            Gate::define($ability, function (User $user) use ($ability) {
                return in_array($ability, $user->getPermissionCodes(), true)
                    ? Response::allow()
                    : Response::deny('Không có quyền truy cập: ' . $ability);
            });
        }
    }

    /**
     * Giới hạn request API public của landing theo IP: landing (đọc nội dung / tracking)
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('landing', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip());
        });
    }
}
