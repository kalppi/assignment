<?php

namespace MegaCorp3000\Payment;

use MegaCorp3000\Invoice\InvoiceDTO;
use MegaCorp3000\Validation\Validator;

require_once __DIR__ . '/InvoiceDTO.php';
require_once __DIR__ . '/Validator.php';

final class InvoiceCsvFormatter
{
    public function format(InvoiceDTO $invoice, string $separator = ';'): string
    {
        if (\strlen($separator) !== 1 || \strpbrk($separator, "\"\r\n") !== false) {
            throw new \InvalidArgumentException('CSV separator must be a single non-quote, non-newline character.');
        }

        $amount = Validator::decimal($invoice->paymentSum->amount, 'Invalid payment amount.');
        $fields = [
            $invoice->supplierBusinessId,
            $invoice->supplierName,
            $invoice->invoiceNumber,
            $invoice->bankAccount,
            $invoice->bankReferenceNumber,
            \str_replace(',', '.', $amount),
            $invoice->paymentDate->format('Y-m-d'),
        ];

        foreach ($fields as $field) {
            if (\strpbrk($field, $separator . "\"\r\n") !== false) {
                throw new \InvalidArgumentException('CSV fields cannot contain the separator, quotes, or newlines.');
            }
        }

        return \implode($separator, $fields);
    }
}
