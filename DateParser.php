<?php

namespace MegaCorp3000\Date;

use DateTimeImmutable;
use InvalidArgumentException;

final class DateParser
{
    public static function parse(string $value, string $format): DateTimeImmutable
    {
        if ($format !== 'CCYYMMDD') {
            throw new InvalidArgumentException("Unsupported date format: {$format}");
        }

        if (\preg_match('/\A[0-9]{8}\z/', $value) !== 1) {
            throw new InvalidArgumentException("Invalid CCYYMMDD date: {$value}");
        }

        $date = DateTimeImmutable::createFromFormat('!Ymd', $value);
        if ($date === false || $date->format('Ymd') !== $value) {
            throw new InvalidArgumentException("Invalid CCYYMMDD date: {$value}");
        }

        return $date;
    }
}
