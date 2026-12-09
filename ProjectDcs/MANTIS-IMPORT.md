# MANTIS-IMPORT — Imported Mantis items for ksf_FA_Workflow

**Repo:** `ksf_FA_Workflow`  
**Source:** Mantis — https://fhsws002.ksfraser.com/infra/software-devel/mantis/  
**Source project(s):** Frontaccounting  
**Imported:** 2026-12-08 by opencode  
**Items:** 8 total (8 active, 0 resolved historical) — Idea 8

> **Import log, not a spec.** Each entry preserves the original Mantis id for traceability (source of truth). Items may be stale and/or superseded by newer requirements or code — verify before implementing, then mint a formal `BR-/FR-/UT-` doc (see AGENTS_ARCH.md) and link it back here.

**Legend:** BR=Business Requirement · FR=Functional Requirement · IDEA=idea/proposal · BUG=defect · HOWTO=developer note · UT/FT/AT=tests · MOD=module/architecture.  
**Disposition:** *Active* = needs assessment · *Historical* = resolved in Mantis · *Already documented* = existing ProjectDcs file(s) cover it.

## Ideas / Proposals

### Mantis #0000024 — Sales Order reminders
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000024 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=24
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Even though it should be part of our daily process, we should have a REMINDER function for outstanding Sales Orders.
> 
> Can we have an expected arrival/delivery for items on an item by item basis?
> 
> Notification methods:
> 
> Pop UP in FA
> 
> Cron triggered EMAIL
> 
> Push to CRM (create a task)
> 
> Generate a REMINDERS module... (related ticket)


### Mantis #0000025 — REMINDERS module
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000025 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=25
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Need a way to remind staff of outstanding items
> 
> Notification methods:
> 
> Pop UP in FA
> 
> Cron triggered EMAIL
> 
> Push to CRM (create a task)


### Mantis #0000026 — Dashboard - Monthly Activities
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000026 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=26
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> A place to launch the various reports and other processes?
> 
>     Check outstanding Purchase Orders
> 
>     Check outstanding Sales Orders
> 
>     Financial Adjustment
> 
>         record all transactions
> 
>             Accruals
> 
>             Amortization
> 
>             depreciation
> 
>     Calculate balances of accounts (especially bank accounts)
> 
>         Balance/reconcile cash box, square, etc
> 
>         Reconcile bank statement against journal entries
> 
>             May need to add bank charges, interest, etc
> 
>         calculate credits and debits for income and expense accounts
> 
>     Review trial balance (708)
> 
>     Review budget and compare to actuals
> 
>         determine why discrepancies between budget (assumptions) and actuals
> 
>     Review cash flow (do we have enough cash to cover next month?
> 
>     Reporting
> 
>         management reports, compare against previous periods
> 
>             Sales Reports
> 
>             balance sheets (706)
> 
>             Profit&Loss (707)
> 
>             Income and Expenses (114, ???)
> 
>             Operating Ratio (707 gives Expenses vs Income)
> 
>             Revenue/COGS (707 gives COGS vs Income)
> 
>         Financial Reports and Activities
> 
>             Accounts Receivable
> 
>                 Print customer statements (101 shows customer balances, 108 is statements)
> 
>                 Calculate over-due admin fees
> 
>                     Email statements requesting settlement
> 
>                 Collections (108 shows aging on statements)
> 
>                 Write-offs (bad debt) (Need papertrail showing attempts to collect)
> 
>             Accounts Payable
> 
>                 Tax Report (Submit GST as required)
> 
>                 Setup transfer for Mastercard
> 
>                 Ensure all received shipments have been entered and invoiced
> 
>                 Annotate invoices to indicate entry (in our case print out entries and staple)
> 
>                 File invoices
> 
>                 Affiliate Commissions due (Woocommerce WPAM plugin)
> 
>                     Any returns, refunds or order cancellations need to be checked against affiliates and referrers
> 
>                 Pay invoices that have terms (we currently pay at time of purchase via CC to ALL suppliers).
> 
>         Inventory Management
> 
>             Monthly inventory forecast report (312)(modify to use financial management formulas)
> 
>             Monthly Inventory count
> 
>             Quarterly Inventory Forecast
> 
>     Payroll
> 
>         Ensure all employee data is entered.
> 
>         Employee salary payments
> 
>             Calculate Gross payments
> 
>                 Contract specifics - salary or wage, tips, commission, overtime
> 
>                 Exempt pay (reduces taxable)
> 
>                 Deductions - agreements, dues, taxes, Retirement, health plans
> 
>                 Net - Gross minus deductions
> 
>                 Generate payroll cheque or ETF.
> 
>         Employee Expense payments
> 
>         Payroll tax submissions.


### Mantis #0000030 — Dashboard - Daily Activities
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000030 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=30
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Can many of these activities be put into the CRM? Tasks/workflow/...
> 
>     Check outstanding sales orders for ability to fulfill
> 
>         fulfill where possible
> 
>         confirm payment
> 
>         generate invoice/payment receipt/packing slip as appropriate
> 
>     Check outstanding purchase orders
> 
>         check for shipping/tracking
> 
>     Receive any inventory
> 
>     new sales orders
> 
>         check emails
> 
>         check woo
> 
>         produce quotes or invoices as appropriate
> 
>     Place purchase orders
> 
>     check emails for returns/exchanges/warranty
> 
>         validate returns policy
> 
>     Log into CRM
> 
>         check for appointments
> 
>         check for follow reminders
> 
>         action marketing campaign activities
> 
>     Marketing
> 
>         write copy as needed
> 
>         review upcoming campaigns
> 
>         action ongoing campaigns
> 
>             Social Media Posts
> 
>             paper letters
> 
>             phone calls


### Mantis #0000032 — Dashboard - Yearly Activities
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000032 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=32
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Internal Audit
> 
> Prepare the books for finalization
> 
>     Ensure all Customer Invoicing has been completed.
> 
>         Audit that all Sales Invoices and Payments have been printed and stapled
> 
>             sort all invoices by order number.
> 
>         Accrue any revenue that can't be billed
> 
>         update the allowance for any doubtful accounts
> 
>     Ensure Vendor Invoicing is complete
> 
>         Audit that all Vendor Invoices have been entered
> 
>             check that all Purchase Orders that are not outstanding have been received into Front and printed
> 
>             check that all POs have been Invoiced and printed
> 
>             check that all Invoices have been paid and printed
> 
>             ensure all have been stapled:
> 
>                 Front version of Invoice on top
> 
>                 Purchase Order
> 
>                 Received printout if available
> 
>                 Vendor Invoice
> 
>                 Remittance
> 
>             sort by FA Invoice number
> 
>         Accrue any expenses that haven't had a Vendor Invoice for yet
> 
>     Audit that all bank account activity has been reconciled
> 
>         check Chequeing account against Front
> 
>         check Savings account against Front
> 
>         check ATB Mastercard statements against Front
> 
>         check Square Up against Front
> 
>         Check Paypal against Front
> 
>     Ensure Payroll is complete
> 
>         Accrue any wages
> 
>         Accrue any vacation banks
> 
>         Accrue benefits
> 
>         Calculate commissions
> 
>         Calculate Bonuses
> 
> Tax Reports
> 
> Generate reports for tax purposes
> 
>     Run Balance Sheet as of last day of year
> 
>         validate Assets and Liabilities
> 
>             compare against last year accounting for cash flow, purchases, sales, etc.
> 
>     Run Profit/Loss as of last day of year
> 
>         validate expenses.
> 
>             compare against budget
> 
>             compare against last year
> 
>     Transfer GST totals from Collected (2311)/Payed(2312) account into Payable (2685) on Jan 1st of next fiscal year so that reports run against the year has the EOY total.
> 
> Calculate totals that need to go on T2125/T5013
> 
>     Gross Income + Net GST
> 
>     Net GST Collected
> 
>     Adjusted Gross Sales (Gross - GST, taxes, adjustments, etc)
> 
>     Look up Closing Income from last year - becomes Opening Income for this year.
> 
>     Calculate Purchases during the year
> 
>     Calculate Subcontract costs
> 
>     Calculate other Costs
> 
>     Calculate Closing Inventory
> 
>     Calculate COGS
> 
>     Calculate Expenses
> 
>         Advertising
> 
>         Meals and Entertainment
> 
>         Bad Debts (check that process to qualify has been followed)
> 
>         Insurance
> 
>         Interest
> 
>         Business taxes, licenses, dues, memberships
> 
>         Office Expenses
> 
>         Supplies
> 
>         Legal, Accounting, Prof
> 
>         Management and Admin
> 
>         Rent
> 
>         Maintenance and Repairs
> 
>         Salaries and benefits
> 
>         Property Taxes
> 
>         Travel (Transportation, accomodations)
> 
>         Telephone and Utils
> 
>         Fuel (except auto)
> 
>         Delivery, Freight, Express
> 
>         Motor Vehicle Expenses that are calculated elsewhere on tax form
> 
>         CCA
> 
>             Depreciation
> 
>         Other Expenses (i.e. Highland Games entries)
> 
>     Calculate Net Income
> 
>     Calculate Income Taxes owed (corporation)
> 
> Calculate Assets and resulting CCA
> 
>     Class 8 (20%) (1820 -> 5952)
> 
>     Class 12 (100%) (1521, 1770 -> 5660)
> 
>     class 10 (30%) (1850 -> 5951)
> 
> Close Temporary Accounts
> 
> Income statement accounts:
> 
>     revenues,
> 
>     expenses,
> 
>     gains,
> 
>     losses
> 
>     transfer Owner Drawing Accounts to the Equity accounts
> 
>     transfer the CCA values
> 
>     transfer the Revenue and Expense accounts into a Retained Earnings account
> 
>         then transfer each owner's share of the Retained Earnings into their Equity account (partnerships ONLY. Corporations don't do this!)
> 
>     Update Company Setup for the current Fiscal Year
> 
>     Update the Fiscal Years to close the year that just finished.


### Mantis #0000033 — Cron Module
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000033 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=33
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> http://frontaccounting.com/punbb/viewtopic.php?id=6478
> 
> http://frontaccounting.com/punbb/viewtopic.php?id=6536
> 
> Make sure that the cron script has the necessary session values or hard code them into it and keep it beyond your webroot and an appropriately set $page_security and $path_to_root.
> 
> Thanks for hint, these variables are in hooks.php so I have included it inside hooks.php within Class as constructor and it worked smile sample code is below:
> 
>     public function __construct() {
> 
>         global $_SESSION;
> 
>         // if _CJ is defined, login user non interactively
> 
>         if (@$cron_request) {
> 
>             $_SESSION['wa_current_user']->login($comp, $usr, $pwd);
> 
>         }
> 
>     }
> 
> $cron_request is variable within cron.php file which is server cron accesses.
> 
> http://frontaccounting.com/fawiki/index.php?n=Devel.CronJobSample
> 
> The above code when included inside hooks.php within Class as constructor enables the script to work when outside the webroot as a cron job. 
> 
>  $page_security ="SA_OPEN"; 
> 
> // Here your code can go on. 
> 
> ?>
> 
> You can use this file for corn job. It will grant you the access.


### Mantis #0000045 — Dashboard - Weekly Activities
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000045 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=45
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> How much can become calendar or CRM task entries?
> 
> FHS End of Week Process
> 
>     Balance Cash Box (Wallet)
> 
>     Check bank accounts. Reconcile into FA
> 
>     Prep article for next month's newsletter
> 
>     Prep next week's weekly sale item.
> 
>         Create coupon or Discount
> 
>         Publish to weekly sales letter


### Mantis #0000063 — Enhance PO process to include reviews/approvals
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000063 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=63
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a Draft/Reviewed/Submitted status
> 
> Tie into suggested purchase orders (go to draft)

## Promoted requirement docs (individual files)

Minted per AGENTS.md (one requirement per file). Each doc carries the
Mantis source link and points back to this import log.

| Mantis | Type | Doc |
|---|---|---|
| [#0000024](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=24) | UC | [`UC-WF-001-sales-order-reminders.md`](UC-WF-001-sales-order-reminders.md) |
| [#0000025](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=25) | UC | [`UC-WF-002-reminders-module.md`](UC-WF-002-reminders-module.md) |
| [#0000026](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=26) | UC | [`UC-WF-003-dashboard-monthly-activities.md`](UC-WF-003-dashboard-monthly-activities.md) |
| [#0000030](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=30) | UC | [`UC-WF-004-dashboard-daily-activities.md`](UC-WF-004-dashboard-daily-activities.md) |
| [#0000032](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=32) | UC | [`UC-WF-005-dashboard-yearly-activities.md`](UC-WF-005-dashboard-yearly-activities.md) |
| [#0000033](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=33) | UC | [`UC-WF-006-cron-module.md`](UC-WF-006-cron-module.md) |
| [#0000045](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=45) | UC | [`UC-WF-007-dashboard-weekly-activities.md`](UC-WF-007-dashboard-weekly-activities.md) |
| [#0000063](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=63) | UC | [`UC-WF-008-enhance-po-process-to-include-reviews-approvals.md`](UC-WF-008-enhance-po-process-to-include-reviews-approvals.md) |
