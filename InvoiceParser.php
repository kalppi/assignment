<?php

require_once('InvoiceDTO.php');

interface InvoiceParser
{
    public function parse(string $file): InvoiceDTO;
}
