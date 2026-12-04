<?php

namespace MegaCorp3000\Invoice;

require_once __DIR__ . '/InvoiceDTO.php';

interface InvoiceParser
{
    public function supports(string $file): bool;

    public function parse(string $file): InvoiceDTO;
}
