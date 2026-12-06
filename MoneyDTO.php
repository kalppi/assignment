<?php

namespace MegaCorp3000\Money;

require_once __DIR__ . '/CurrencyDTO.php';

final readonly class MoneyDTO
{
    public function __construct(
        public string $amount,
        public CurrencyDTO $currency,
    ) {
    }
}
