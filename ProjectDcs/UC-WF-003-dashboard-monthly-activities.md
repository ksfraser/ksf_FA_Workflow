# UC-WF-003 — Dashboard - Monthly Activities

@BABOK Related: (standalone import — no BR ancestor) — imported from Mantis #0000026
Status: Imported (new / open) — needs review
Module: ksf_FA_Workflow
Imported as: Use Case (Mantis type: IDEA)

## Primary Actor

_To be determined when promoted (from Mantis #0000026)._

## Flow / Detail (from Mantis)

A place to launch the various reports and other processes?



    Check outstanding Purchase Orders

    Check outstanding Sales Orders

    Financial Adjustment

        record all transactions

            Accruals

            Amortization

            depreciation

    Calculate balances of accounts (especially bank accounts)

        Balance/reconcile cash box, square, etc

        Reconcile bank statement against journal entries

            May need to add bank charges, interest, etc

        calculate credits and debits for income and expense accounts

    Review trial balance (708)

    Review budget and compare to actuals

        determine why discrepancies between budget (assumptions) and actuals

    Review cash flow (do we have enough cash to cover next month?

    Reporting

        management reports, compare against previous periods

            Sales Reports

            balance sheets (706)

            Profit&Loss (707)

            Income and Expenses (114, ???)

            Operating Ratio (707 gives Expenses vs Income)

            Revenue/COGS (707 gives COGS vs Income)

        Financial Reports and Activities

            Accounts Receivable

                Print customer statements (101 shows customer balances, 108 is statements)

                Calculate over-due admin fees

                    Email statements requesting settlement

                Collections (108 shows aging on statements)

                Write-offs (bad debt) (Need papertrail showing attempts to collect)

            Accounts Payable

                Tax Report (Submit GST as required)

                Setup transfer for Mastercard

                Ensure all received shipments have been entered and invoiced

                Annotate invoices to indicate entry (in our case print out entries and staple)

                File invoices

                Affiliate Commissions due (Woocommerce WPAM plugin)

                    Any returns, refunds or order cancellations need to be checked against affiliates and referrers

                Pay invoices that have terms (we currently pay at time of purchase via CC to ALL suppliers).

        Inventory Management

            Monthly inventory forecast report (312)(modify to use financial management formulas)

            Monthly Inventory count

            Quarterly Inventory Forecast

    Payroll

        Ensure all employee data is entered.

        Employee salary payments

            Calculate Gross payments

                Contract specifics - salary or wage, tips, commission, overtime

                Exempt pay (reduces taxable)

                Deductions - agreements, dues, taxes, Retirement, health plans

                Net - Gross minus deductions

                Generate payroll cheque or ETF.

        Employee Expense payments

        Payroll tax submissions.

## Relationships

**Parent:** _none (root requirement)_
**Tests:** UAT-WF-003

**Children:** _none_

**Related:** `ksf_FA_Workflow/ProjectDcs/UC-WF-004-dashboard-daily-activities.md` ([#0000030](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=30)), `ksf_FA_Workflow/ProjectDcs/UC-WF-005-dashboard-yearly-activities.md` ([#0000032](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=32)), `ksf_FA_Workflow/ProjectDcs/UC-WF-007-dashboard-weekly-activities.md` ([#0000045](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=45))

## Source & traceability

- **Mantis:** [#0000026](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=26) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-WF-003-dashboard-monthly-activities.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived use case is promoted._
