<?php

namespace Fennoa\Assignment;
require_once('Finvoice.php');
use Finvoice;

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
        static::parseFiles();

        // @TODO Duplicates and sorting

        static::outputList();

        $payments_count = 0;
        $duplicates_count = 0;

        echo "Generated {$payments_count} payments.\n";
        echo "Skipped {$duplicates_count} duplicates.\n";
    }

    protected static function readAllFiles()
    {
        // @TODO: Read contents of the $input_folder into $input_files
    }

    protected static function parseFiles()
    {
        // Empty $payment_list
        static::$payment_list = [];

        foreach (static::$input_files as $file)
        {

            // @TODO: What if the input file is not a Finvoice but TEAPPS or not an invoice at all?
            $parser = new Finvoice();

            // @TODO: Error handling to finvoices
            $data = $parser->parse($file);

            $payment_list[] = [
                // @TODO: Fill with actual data
            ];
        }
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
