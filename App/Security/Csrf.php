<?php

namespace App\Security;

use Random\RandomException;

final class Csrf
{
    /**
     * @throws RandomException
     */
    public static function token(): string
    {
        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        return $_SESSION['csrf_token'];
    }

    /**
     * @throws RandomException
     */
    public static function valid(mixed $value): bool
    {
        return is_string($value) && hash_equals(self::token(), $value);
    }

    /**
     * @throws RandomException
     */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::token() . '">';
    }
}