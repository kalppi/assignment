<?php

namespace MegaCorp3000\Payment;

use MegaCorp3000\Invoice\Finvoice;

require_once __DIR__ . '/Finvoice.php';
/*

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

    public static function run()
    {
        static::readAllFiles();
        $unsupported_files_count = static::parseFiles();

        // @TODO Duplicates and sorting

        static::outputList();

        $payments_count = 0;
        $duplicates_count = 0;

        echo "Generated {$payments_count} payments.\n";
        echo "Skipped {$duplicates_count} duplicates.\n";
        echo "Skipped {$unsupported_files_count} unrecognized files.\n";
    }

    protected static function readAllFiles()
    {
        // @TODO: Read contents of the $input_folder into $input_files
    }

    protected static function parseFiles()
    {
        // Empty $payment_list
        static::$payment_list = [];
        $unsupported_files_count = 0;
        $parsers = [
            new Finvoice(),
        ];

        foreach (static::$input_files as $file)
        {
            $parser = \array_find(
                $parsers,
                fn ($candidate) => $candidate->supports($file)
            );

            if ($parser === null) {
                $unsupported_files_count++;
                continue;
            }

            // @TODO: Error handling to finvoices
            $data = $parser->parse($file);

            $payment_list[] = [
                // @TODO: Fill with actual data
            ];
        }

        return $unsupported_files_count;
    }

    protected static function outputList()
    {
        // @TODO: Error handling to file operations

        $fh = fopen(static::$output_file, 'w');
        foreach (static::$payment_list as $item) {

            // @TODO: Output
        }
        fclose($fh);
    }

}
