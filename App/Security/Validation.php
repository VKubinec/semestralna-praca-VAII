<?php

namespace App\Security;

final class Validation
{
    public static function text(string $value, int $maxLength, bool $required = false): bool
    {
        if ($value === '') {
            return !$required;
        }
        return preg_match('/^[^\x00-\x1F\x7F]{1,' . $maxLength . '}$/uD', $value) === 1;
    }

    public static function date(string $value): bool
    {
        if (preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $value) !== 1) {
            return false;
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
