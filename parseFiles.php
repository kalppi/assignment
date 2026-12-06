<?php

namespace MegaCorp3000\Payment;

use MegaCorp3000\Invoice\Finvoice;
use MegaCorp3000\Invoice\InvoiceDTO;
use MegaCorp3000\Invoice\InvoiceParserException;

require_once __DIR__ . '/Finvoice.php';
require_once __DIR__ . '/InvoiceCsvFormatter.php';
/*
hello
*/

PaymentListGenerator::run();


class PaymentListGenerator
{
    public static $input_folder = 'invoices/';
    public static $output_file = 'payments.csv';
    public static $csv_separator = ';';
    public static $csv_enclosure = '';

    private static $input_files = [];
    private static $payment_list = [];
    private static $errors = [];

    public static function run()
    {
        static::readAllFiles();
        $unsupported_files_count = static::parseFiles();

        $error_count = \count(static::$errors);

        $duplicates_count = static::removeDuplicates();
        static::sortPayments();

        static::outputList();

        $payments_count = \count(static::$payment_list);
        echo "Generated {$payments_count} payments.\n";
        echo "Skipped {$duplicates_count} duplicates.\n";
        echo "Skipped {$unsupported_files_count} unrecognized files.\n";
        echo "Skipped {$error_count} invalid invoices.\n";
    }

    protected static function readAllFiles()
    {
        $inputFiles = [];
        foreach (new \DirectoryIterator(static::$input_folder) as $entry) {
            if (!$entry->isFile()) {
                continue;
            }

            $contents = @\file_get_contents($entry->getPathname());
            if ($contents === false) {
                throw new \RuntimeException('Could not read input file: ' . $entry->getPathname());
            }

            $inputFiles[$entry->getPathname()] = $contents;
        }

        static::$input_files = $inputFiles;
    }

    protected static function parseFiles()
    {
        // Empty $payment_list
        static::$payment_list = [];
        static::$errors = [];
    
        $unsupported_files_count = 0;
        $parsers = [
            new Finvoice(),
        ];

        foreach (static::$input_files as $path => $file)
        {
            $parser = \array_find(
                $parsers,
                fn ($candidate) => $candidate->supports($file)
            );

            if ($parser === null) {
                $unsupported_files_count++;
                continue;
            }

            try {
                $data = $parser->parse($file);
            } catch (InvoiceParserException $exception) {
                static::$errors[] = 'Skipped invalid invoice ' . $path . ': ' . $exception->getMessage();
                continue;
            }

            static::$payment_list[] = $data;
        }

        return $unsupported_files_count;
    }

    protected static function removeDuplicates(): int
    {
        $seen = [];
        $unique = [];
        $duplicates = 0;

        foreach (static::$payment_list as $invoice) {
            if (!isset($seen[$invoice->supplierBusinessId])) {
                $seen[$invoice->supplierBusinessId] = [];
            }

            if (isset($seen[$invoice->supplierBusinessId][$invoice->invoiceNumber])) {
                $duplicates++;
                continue;
            }

            $seen[$invoice->supplierBusinessId][$invoice->invoiceNumber] = true;
            $unique[] = $invoice;
        }

        static::$payment_list = $unique;
        return $duplicates;
    }

    protected static function sortPayments(): void
    {
        \usort(
            static::$payment_list,
            static fn (InvoiceDTO $a, InvoiceDTO $b): int => \strcmp(
                $b->paymentDate->format('Y-m-d'),
                $a->paymentDate->format('Y-m-d'),
            ),
        );
    }

    protected static function outputList()
    {
        $formatter = new InvoiceCsvFormatter();
        $lines = [];
        foreach (static::$payment_list as $item) {
            $lines[] = $formatter->format($item, static::$csv_separator);
        }

        $output = $lines === [] ? '' : \implode("\n", $lines) . "\n";

        @\file_put_contents(static::$output_file, $output);
    }

}
