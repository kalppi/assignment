<?php

namespace MegaCorp3000\Invoice;

use MegaCorp3000\Date\DateParser;
use MegaCorp3000\Money\CurrencyDTO;
use MegaCorp3000\Money\MoneyDTO;
use MegaCorp3000\Validation\Validator;
use MegaCorp3000\Xml\XmlElement;

require_once __DIR__ . '/DateParser.php';
require_once __DIR__ . '/MoneyDTO.php';
require_once __DIR__ . '/InvoiceParser.php';
require_once __DIR__ . '/XmlElement.php';

class Finvoice implements InvoiceParser
{
    public function supports(string $file): bool
    {
        try {
            $root = XmlElement::fromString($file);
        } catch (\InvalidArgumentException) {
            return false;
        }

        return $this->isFinvoice($root);
    }

    private function isFinvoice(XmlElement $root): bool
    {
        return $root->name() === 'Finvoice';
    }

    public function parse(string $file): InvoiceDTO
    {
        try {
            $root = XmlElement::fromString($file);
            if (!$this->isFinvoice($root)) {
                throw new InvoiceParserException('The XML document is not a Finvoice invoice.');
            }

            $sellerDetails = $this->readSellerPartyDetails($root);
            $invoiceNumber = $this->readInvoiceDetails($root);
            $epiDetails = $this->readEpiDetails($root);

            return new InvoiceDTO(
                supplierBusinessId: $sellerDetails['supplierBusinessId'],
                supplierName: $sellerDetails['supplierName'],
                invoiceNumber: $invoiceNumber,
                bankAccount: $epiDetails['bankAccount'],
                bankReferenceNumber: $epiDetails['bankReferenceNumber'],
                paymentSum: $epiDetails['paymentSum'],
                paymentDate: $epiDetails['paymentDate'],
            );
        } catch (\InvalidArgumentException $exception) {
            throw new InvoiceParserException($exception->getMessage(), 0, $exception);
        }
    }

    /** @return array{supplierBusinessId: string, supplierName: string} */
    private function readSellerPartyDetails(XmlElement $root): array
    {
        $sellerDetails = $root->child('SellerPartyDetails');

        return [
            'supplierBusinessId' => $sellerDetails->child('SellerPartyIdentifier')->requiredText(),
            'supplierName' => $sellerDetails->child('SellerOrganisationName')->requiredText(),
        ];
    }

    private function readInvoiceDetails(XmlElement $root): string
    {
        return $root->child('InvoiceDetails')->child('InvoiceNumber')->requiredText();
    }

    /** @return array{bankAccount: string, bankReferenceNumber: string, paymentSum: MoneyDTO, paymentDate: \DateTimeImmutable} */
    private function readEpiDetails(XmlElement $root): array
    {
        $epiDetails = $root->child('EpiDetails');
        $beneficiaryDetails = $epiDetails->child('EpiPartyDetails')->child('EpiBeneficiaryPartyDetails');
        $paymentDetails = $epiDetails->child('EpiPaymentInstructionDetails');

        $amountElement = $paymentDetails->child('EpiInstructedAmount');
        $currency = Validator::required(
            $amountElement->attribute('AmountCurrencyIdentifier'),
            'EpiInstructedAmount is missing its currency.',
        );
        $amount = $amountElement->text();
        $amount = Validator::decimal($amount, "Invalid instructed amount: {$amount}");

        $dateElement = $paymentDetails->child('EpiDateOptionDate');
        $paymentDate = DateParser::parse(
            $dateElement->text(),
            $dateElement->attribute('Format'),
        );

        return [
            'bankAccount' => $beneficiaryDetails->child('EpiAccountID')->requiredText(),
            'bankReferenceNumber' => $paymentDetails->child('EpiRemittanceInfoIdentifier')->requiredText(),
            'paymentSum' => new MoneyDTO(
                amount: \str_replace(',', '.', $amount),
                currency: new CurrencyDTO($currency),
            ),
            'paymentDate' => $paymentDate,
        ];
    }

}
