<?php

namespace App\Security;

use DateTimeImmutable;

final class Validation {
    private const LOGIN_CHARS = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789._-';

    public static function login(string $value): bool
    {
        $length = strlen($value);

        return $length >= 3 && $length <= 30 && strspn($value, self::LOGIN_CHARS) === $length;
    }

    public static function decimal(string $value, int $digits, int $decimals): bool
    {
        return preg_match('/^\d{1,' . $digits . '}(?:\.\d{1,' . $decimals . '})?$/D', $value) === 1;
    }

    public static function text(string $value, int $maxLength, bool $required = false): bool
    {
        if ($value === '') {
            return !$required;
        }

        if (!mb_check_encoding($value, 'UTF-8') || mb_strlen($value, 'UTF-8') > $maxLength) {
            return false;
        }

        foreach (str_split($value) as $char) {
            if (ord($char) < 32 || ord($char) === 127) {
                return false;
            }
        }

        return true;
    }

    public static function date(string $value): bool
    {
        if (strlen($value) !== 10 || $value[0] === '0' || str_contains($value, "\0")) {
            return false;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }
}