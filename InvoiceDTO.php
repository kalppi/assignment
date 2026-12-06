<?php

namespace MegaCorp3000\Invoice;

use MegaCorp3000\Money\MoneyDTO;

require_once __DIR__ . '/MoneyDTO.php';

final readonly class InvoiceDTO
{
    public function __construct(
        public string $supplierBusinessId,
        public string $supplierName,
        public string $invoiceNumber,
        public string $bankAccount,
        public string $bankReferenceNumber,
        public MoneyDTO $paymentSum,
        public \DateTimeImmutable $paymentDate,
    ) {
    }
}
