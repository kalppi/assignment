<?php

require_once('InvoiceDTO.php');

interface InvoiceParser
{
    public function supports(string $file): bool;

    public function parse(string $file): InvoiceDTO;
}
