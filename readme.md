# Toteutuksesta

## Ajaminen

```bash
$ php parseFiles.php
$ cat payments.csv
```

## Toteutus

Toteutuksessa on käytetty tekoälyä koodin generointiin. Kokonaisen ratkaisun sijasta generoitu vaiheittain, mikä näkyy ilmi commiteista, jos niitä katsoo (https://github.com/kalppi/assignment).


# Assignment

1. Read all files from invoices/ -folder
2. Try to parse them as Finvoice XML. If successfull, generate a payment list containing the following information
   - Supplier Business ID (SellerPartyIdentifier)
   - Supplier Name (SellerOrganisationName)
   - Invoice number (InvoiceNumber)
   - Bank account (EpiAccountID)
   - Bank reference number (EpiRemittanceInfoIdentifier)
   - Payment sum (EpiInstructedAmount)
     - Use "." as decimal point, no thousand separator
   - Payment/due date (EpiDateOptionDate)
     - Format YYYY-MM-DD
3. Output the payment list in CSV-format, ";" as delimiter, no field enclosure (see example below)
   - Skip duplicates (ie. same invoice number from a same supplier)
   - Sort the invoices by due date (desceding order)
4. Note! When designing the Finvoice class, take into account that there might be parsers for other electronic invoice formats as well, ie. parseFiles.php should not be concerned about Finvoice internal structure etc.

You are free to refactor the code.

The script should be able to run like this:

```
$ php parseFiles.php
Generated X payments
Skipped X duplicates

$ cat payments.csv
0114162-2;Stockmann Oyj Abp;100946;FI3843224649000556 . . .
```
