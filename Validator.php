<?php

namespace MegaCorp3000\Validation;

use InvalidArgumentException;

final class Validator
{
    public static function required(string $value, string $message): string
    {
        $value = \trim($value);
        if ($value === '') {
            throw new InvalidArgumentException($message);
        }

        return $value;
    }

    public static function decimal(string $value, string $message): string
    {
        $value = \trim($value);
        if (\preg_match('/\A-?[0-9]+(?:[,.][0-9]+)?\z/', $value) !== 1) {
            throw new InvalidArgumentException($message);
        }

        return $value;
    }
}
