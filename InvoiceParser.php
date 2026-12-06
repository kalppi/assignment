<?php

namespace MegaCorp3000\Invoice;

require_once __DIR__ . '/InvoiceDTO.php';
require_once __DIR__ . '/InvoiceParserException.php';

interface InvoiceParser
{
    public function supports(string $file): bool;

    /** @throws InvoiceParserException If the invoice cannot be parsed. */
    public function parse(string $file): InvoiceDTO;
}
