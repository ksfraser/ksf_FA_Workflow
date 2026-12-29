# UC-WF-005 — Dashboard - Yearly Activities

@BABOK Related: (standalone import — no BR ancestor) — imported from Mantis #0000032
Status: Imported (new / open) — needs review
Module: ksf_FA_Workflow
Imported as: Use Case (Mantis type: IDEA)

## Primary Actor

_To be determined when promoted (from Mantis #0000032)._

## Flow / Detail (from Mantis)

Internal Audit



Prepare the books for finalization



    Ensure all Customer Invoicing has been completed.

        Audit that all Sales Invoices and Payments have been printed and stapled

            sort all invoices by order number.

        Accrue any revenue that can't be billed

        update the allowance for any doubtful accounts

    Ensure Vendor Invoicing is complete

        Audit that all Vendor Invoices have been entered

            check that all Purchase Orders that are not outstanding have been received into Front and printed

            check that all POs have been Invoiced and printed

            check that all Invoices have been paid and printed

            ensure all have been stapled:

                Front version of Invoice on top

                Purchase Order

                Received printout if available

                Vendor Invoice

                Remittance

            sort by FA Invoice number

        Accrue any expenses that haven't had a Vendor Invoice for yet

    Audit that all bank account activity has been reconciled

        check Chequeing account against Front

        check Savings account against Front

        check ATB Mastercard statements against Front

        check Square Up against Front

        Check Paypal against Front

    Ensure Payroll is complete

        Accrue any wages

        Accrue any vacation banks

        Accrue benefits

        Calculate commissions

        Calculate Bonuses



Tax Reports

Generate reports for tax purposes



    Run Balance Sheet as of last day of year

        validate Assets and Liabilities

            compare against last year accounting for cash flow, purchases, sales, etc.

    Run Profit/Loss as of last day of year

        validate expenses.

            compare against budget

            compare against last year

    Transfer GST totals from Collected (2311)/Payed(2312) account into Payable (2685) on Jan 1st of next fiscal year so that reports run against the year has the EOY total.



Calculate totals that need to go on T2125/T5013



    Gross Income + Net GST

    Net GST Collected

    Adjusted Gross Sales (Gross - GST, taxes, adjustments, etc)

    Look up Closing Income from last year - becomes Opening Income for this year.

    Calculate Purchases during the year

    Calculate Subcontract costs

    Calculate other Costs

    Calculate Closing Inventory

    Calculate COGS

    Calculate Expenses

        Advertising

        Meals and Entertainment

        Bad Debts (check that process to qualify has been followed)

        Insurance

        Interest

        Business taxes, licenses, dues, memberships

        Office Expenses

        Supplies

        Legal, Accounting, Prof

        Management and Admin

        Rent

        Maintenance and Repairs

        Salaries and benefits

        Property Taxes

        Travel (Transportation, accomodations)

        Telephone and Utils

        Fuel (except auto)

        Delivery, Freight, Express

        Motor Vehicle Expenses that are calculated elsewhere on tax form

        CCA

            Depreciation

        Other Expenses (i.e. Highland Games entries)

    Calculate Net Income

    Calculate Income Taxes owed (corporation)



Calculate Assets and resulting CCA



    Class 8 (20%) (1820 -> 5952)

    Class 12 (100%) (1521, 1770 -> 5660)

    class 10 (30%) (1850 -> 5951)



Close Temporary Accounts



Income statement accounts:



    revenues,

    expenses,

    gains,

    losses



    transfer Owner Drawing Accounts to the Equity accounts

    transfer the CCA values

    transfer the Revenue and Expense accounts into a Retained Earnings account

        then transfer each owner's share of the Retained Earnings into their Equity account (partnerships ONLY. Corporations don't do this!)

    Update Company Setup for the current Fiscal Year

    Update the Fiscal Years to close the year that just finished.

## Relationships

**Parent:** _none (root requirement)_
**Tests:** UAT-WF-005

**Children:** _none_

**Related:** `ksf_FA_Workflow/ProjectDcs/UC-WF-003-dashboard-monthly-activities.md` ([#0000026](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=26)), `ksf_FA_Workflow/ProjectDcs/UC-WF-004-dashboard-daily-activities.md` ([#0000030](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=30)), `ksf_FA_Workflow/ProjectDcs/UC-WF-007-dashboard-weekly-activities.md` ([#0000045](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=45))

## Source & traceability

- **Mantis:** [#0000032](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=32) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-WF-005-dashboard-yearly-activities.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived use case is promoted._
