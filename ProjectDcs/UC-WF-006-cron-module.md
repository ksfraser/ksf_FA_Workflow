# UC-WF-006 — Cron Module

@BABOK Related: (standalone import — no BR ancestor) — imported from Mantis #0000033
Status: Imported (new / open) — needs review
Module: ksf_FA_Workflow
Imported as: Use Case (Mantis type: IDEA)

## Primary Actor

_To be determined when promoted (from Mantis #0000033)._

## Flow / Detail (from Mantis)

http://frontaccounting.com/punbb/viewtopic.php?id=6478

http://frontaccounting.com/punbb/viewtopic.php?id=6536







Make sure that the cron script has the necessary session values or hard code them into it and keep it beyond your webroot and an appropriately set $page_security and $path_to_root.





Thanks for hint, these variables are in hooks.php so I have included it inside hooks.php within Class as constructor and it worked smile sample code is below:



    public function __construct() {

        global $_SESSION;

        // if _CJ is defined, login user non interactively

        if (@$cron_request) {

            $_SESSION['wa_current_user']->login($comp, $usr, $pwd);

        }

    }



$cron_request is variable within cron.php file which is server cron accesses.





http://frontaccounting.com/fawiki/index.php?n=Devel.CronJobSample

The above code when included inside hooks.php within Class as constructor enables the script to work when outside the webroot as a cron job. 





 $page_security ="SA_OPEN"; 



// Here your code can go on. 



?>



You can use this file for corn job. It will grant you the access.

## Relationships

**Parent:** _none (root requirement)_
**Tests:** UAT-WF-006

**Children:** _none_

**Related:** `ksf_FA_Workflow/ProjectDcs/UC-WF-001-sales-order-reminders.md` ([#0000024](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=24)), `ksf_FA_Workflow/ProjectDcs/UC-WF-002-reminders-module.md` ([#0000025](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=25))

## Source & traceability

- **Mantis:** [#0000033](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=33) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-WF-006-cron-module.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived use case is promoted._
