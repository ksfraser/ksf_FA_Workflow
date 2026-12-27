<?php

declare(strict_types=1);

/**
 * KSF FrontAccounting Module Hooks — ksf_FA_Workflow
 *
 * FA wrapper for ksfraser/ksf-workflow (generic workflow engine).
 *
 * This module owns:
 *   - install_access()  → declares SA_ksf_FA_WorkflowVIEW / MANAGE
 *   - activate_extension() → imports sql/install.sql (workflow_definitions,
 *     workflow_legs, workflow_leg_actions) and loads them into the service
 *   - hooks for traversing workflow legs:
 *       workflow_traverse_leg  → dispatched by modules when a state changes
 *
 * Other modules expose before_<entityType>_<action> / after_<entityType>_<action>
 * hooks and react to state transitions via hook_invoke_all() without knowing
 * about the workflow library.
 *
 * @package KsfFA_ksf_FA_Workflow
 * @version 1.0.0
 */

define('SS_ksf_FA_Workflow', 143 << 8);

// Load Composer autoloader (provides ksfraser/ksf-workflow).
$autoload = dirname(__FILE__) . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

class hooks_ksf_FA_Workflow extends hooks {
    var $module_name = 'ksf_FA_Workflow';
    var $version = '1.0.0';

    /** @var \ksfraser\FrontAccounting\Workflow\FaWorkflowService|null */
    private $service = null;

    /**
     * Add module tab.
     *
     * @param application|null $app
     * @return application|null
     */
    function install_tabs($app) {
        // Override in modules that add apps
    }

    /**
     * Add menu items to existing FA applications.
     *
     * @param application $app
     */
    function install_options($app) {
        // Override in modules that add menu items
    }

    /**
     * Define security areas.
     *
     * @return array [0] => $security_areas, [1] => $security_sections
     */
    function install_access() {
        $security_sections[SS_ksf_FA_Workflow] = _("Workflow");
        $security_areas['SA_ksf_FA_WorkflowVIEW'] = array(
            SS_ksf_FA_Workflow | 1,
            _("View Workflow")
        );
        $security_areas['SA_ksf_FA_WorkflowMANAGE'] = array(
            SS_ksf_FA_Workflow | 2,
            _("Manage Workflow")
        );
        $security_areas['SA_ksf_FA_WorkflowADMIN'] = array(
            SS_ksf_FA_Workflow | 3,
            _("Administer Workflow")
        );
        return array($security_areas, $security_sections);
    }

    /**
     * Activate extension: import SQL and load workflow definitions into the
     * generic service.
     *
     * @param int $company
     * @param bool $check_only
     * @return bool
     */
    function activate_extension($company, $check_only = true) {
        $this->ensure_composer_dependencies();

        if (file_exists(dirname(__FILE__) . '/sql/install.sql')) {
            $updates = array('install.sql' => array($this->module_name));
            $ok = $this->update_databases($company, $updates, $check_only);
        } else {
            $ok = true;
        }

        if (!$check_only && $ok) {
            $this->initService();
        }

        return $ok;
    }

    /**
     * Lazy-load the workflow service from the database.
     *
     * Called on activate_extension() and on first use.
     *
     * @return \ksfraser\FrontAccounting\Workflow\FaWorkflowService
     */
    public function getService(): \ksfraser\FrontAccounting\Workflow\FaWorkflowService {
        if ($this->service === null) {
            $this->service = new \ksfraser\FrontAccounting\Workflow\FaWorkflowService();
            $this->service->loadFromDatabase();
        }
        return $this->service;
    }

    /**
     * Initialize the service during activation.
     *
     * @return void
     */
    private function initService(): void {
        $this->getService();
    }

    /**
     * Traverse a workflow leg: execute all actions and dispatch FA hooks.
     *
     * Modules call this via hook_invoke_all('workflow_traverse_leg', $data)
     * when a state transition occurs:
     *
     *   $data = [
     *       'leg_id'      => 42,
     *       'from_state'  => 'new',
     *       'to_state'    => 'triaged',
     *       'entity_type' => 'ticket',
     *       'entity_id'   => 7,
     *       'entity'      => [...current row data...],
     *       'old_entity'  => [...previous row data...],
     *       'context'     => [],
     *   ];
     *   hook_invoke_all('workflow_traverse_leg', $data);
     *
     * The service dispatches before_<entityType>_<action> / after_<entityType>_<action>
     * hooks for each action on the leg.
     *
     * @param array &$data
     * @param array|null $opts
     * @return array|null
     */
    function workflow_traverse_leg(&$data, $opts = null) {
        if (!isset($data['leg_id']) || !isset($data['from_state']) || !isset($data['to_state'])) {
            $data['error'] = 'workflow_traverse_leg requires leg_id, from_state, to_state';
            return null;
        }

        $service = $this->getService();
        $result = $service->traverseLeg(
            (int) $data['leg_id'],
            (string) $data['from_state'],
            (string) $data['to_state'],
            (string) ($data['entity_type'] ?? 'record'),
            (int) ($data['entity_id'] ?? 0),
            (array) ($data['entity'] ?? []),
            (array) ($data['old_entity'] ?? null),
            (array) ($data['context'] ?? null),
        );

        $data['result'] = $result;
        return $result;
    }

    /**
     * Install composer dependencies if needed.
     */
    private function ensure_composer_dependencies() {
        $module_dir = dirname(__FILE__);
        $autoload_path = $module_dir . '/vendor/autoload.php';

        if (file_exists($autoload_path)) {
            return;
        }

        $composer_path = $module_dir . '/composer.json';
        if (!file_exists($composer_path)) {
            return;
        }

        chdir($module_dir);
        $output = array();
        $return_code = 0;
        exec('composer install --no-dev --no-interaction --prefer-dist 2>&1', $output, $return_code);
        if ($return_code !== 0) {
            if (function_exists('hook_invoke_all')) {
                $payload = [
                    'module' => $this->module_name,
                    'level' => 'error',
                    'message' => 'composer install failed',
                    'context' => ['output' => implode("\n", $output)],
                ];
                hook_invoke_all('ksf_log', $payload);
            }
        }
    }
}
