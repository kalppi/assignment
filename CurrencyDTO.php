<?php

namespace MegaCorp3000\Money;

final readonly class CurrencyDTO
{
    public function __construct(
        public string $code,
    ) {
    }
}
