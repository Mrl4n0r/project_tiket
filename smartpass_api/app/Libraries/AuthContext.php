<?php

namespace App\Libraries;

// Menyimpan user & token yang sedang terautentikasi pada request saat ini
class AuthContext
{
    private static ?array $user = null;
    private static ?string $token = null;

    public static function set(array $user, string $token): void
    {
        self::$user  = $user;
        self::$token = $token;
    }

    public static function user(): ?array
    {
        return self::$user;
    }

    public static function token(): ?string
    {
        return self::$token;
    }

    public static function clear(): void
    {
        self::$user  = null;
        self::$token = null;
    }
}
