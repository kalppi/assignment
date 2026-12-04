<?php

namespace MegaCorp3000\Invoice;

require_once __DIR__ . '/InvoiceParser.php';

class Finvoice implements InvoiceParser
{
    public function supports(string $file): bool
    {
        $document = new \DOMDocument();

        if (!@$document->loadXML($file, \LIBXML_NONET)) {
            return false;
        }

        return $document->documentElement !== null
            && $document->documentElement->localName === 'Finvoice';
    }

    public function parse(string $file): InvoiceDTO
    {
        throw new \LogicException('Finvoice parsing is not implemented yet.');
    }

}
