<?php

namespace App\Libraries;

class ApiAuthContext
{
    private static ?array $currentUser  = null;
    private static ?string $currentToken = null;

    public static function set(?array $user, ?string $token = null): void
    {
        self::$currentUser  = $user;
        self::$currentToken = $token;
    }

    public static function user(): ?array
    {
        return self::$currentUser;
    }

    public static function token(): ?string
    {
        return self::$currentToken;
    }

    public static function reset(): void
    {
        self::$currentUser  = null;
        self::$currentToken = null;
    }
}
