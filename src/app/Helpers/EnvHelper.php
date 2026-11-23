<?php

namespace App\Helpers;

/**
 * Class EnvHelper
 * @package App\Helpers
 */
class EnvHelper
{
    /**
     * @return bool
     */
    public static function isProduction(): bool
    {
        return  env("APP_ENV") === 'production';
    }

    /**
     * @return bool
     */
    public static function isDevelop(): bool
    {
        return env("APP_ENV") === "develop";
    }

    /**
     * @return bool
     */
    public static function isLocal(): bool
    {
        return env("APP_ENV") === "local";
    }

    public static function getEnv(): string
    {
        return env("APP_ENV", '');
    }


}
