<?php

require_once('InvoiceParser.php');

class Finvoice implements InvoiceParser
{
    public function parse(string $file): InvoiceDTO
    {
        throw new LogicException('Finvoice parsing is not implemented yet.');
    }

}
