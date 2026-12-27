<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\Workflow;

use Ksfraser\Workflow\Entity\WorkflowDefinition;
use Ksfraser\Workflow\Entity\WorkflowLeg;
use Ksfraser\Workflow\Entity\WorkflowLegAction;
use Ksfraser\Workflow\Service\WorkflowService;

/**
 * FaWorkflowService — FrontAccounting wrapper for ksfraser/ksf-workflow.
 *
 * Loads workflow definitions, legs, and leg actions from the FA database,
 * instantiates the generic WorkflowService, and dispatches FA hooks for
 * before_<entityType>_<action> / after_<entityType>_<action> when legs are
 * traversed.
 *
 * Modules (helpdesk, CRM, opportunities, etc.) expose
 * before_<action> / after_<action> hooks and react to state transitions
 * without knowing about the workflow library.
 *
 * PHP 8.1 compatible.
 *
 * @package ksfraser\FrontAccounting\Workflow
 * @since   1.0.0
 */
class FaWorkflowService
{
    /** @var WorkflowService */
    private $service;

    /** @var array<int, WorkflowDefinition> */
    private $definitions = [];

    /** @var array<int, array<int, WorkflowLeg>> */
    private $legsByDefinition = [];

    /** @var array<int, array<int, WorkflowLegAction>> */
    private $actionsByLeg = [];

    public function __construct()
    {
        $this->service = new WorkflowService();
    }

    /**
     * Load all workflow definitions, legs, and leg actions from the database
     * and register them with the generic WorkflowService.
     *
     * @return void
     */
    public function loadFromDatabase(): void
    {
        global $db_connections;

        if (!defined('TB_PREF')) {
            define('TB_PREF', $db_connections[0]['tbpref'] ?? '0_');
        }

        // Load definitions
        $defs = db_query(
            'SELECT * FROM workflow_definitions WHERE is_active = 1',
            'Cannot load workflow definitions'
        );
        while (($row = db_fetch_assoc($defs)) !== false && $row !== null) {
            $def = new WorkflowDefinition();
            $def->id = (int) $row['id'];
            $def->name = $row['name'];
            $def->entityType = $row['entity_type'];
            $def->initialState = $row['initial_state'];
            $def->isActive = (bool) $row['is_active'];
            $def->states = is_string($row['states'] ?? null)
                ? json_decode($row['states'], true) ?? []
                : (array) ($row['states'] ?? []);
            $this->definitions[$def->id] = $def;
        }

        // Load legs
        $legs = db_query(
            'SELECT * FROM workflow_legs WHERE is_active = 1',
            'Cannot load workflow legs'
        );
        while (($row = db_fetch_assoc($legs)) !== false && $row !== null) {
            $leg = new WorkflowLeg();
            $leg->id = (int) $row['id'];
            $leg->definitionId = (int) $row['definition_id'];
            $leg->fromState = $row['from_state'];
            $leg->toState = $row['to_state'];
            $leg->condition = is_string($row['condition'] ?? null)
                ? json_decode($row['condition'], true) ?? null
                : ($row['condition'] ?? null);
            $leg->isActive = (bool) $row['is_active'];
            $this->service->addLeg($leg);
            $this->legsByDefinition[$leg->definitionId][] = $leg;
        }

        // Load leg actions
        $actions = db_query(
            'SELECT * FROM workflow_leg_actions WHERE is_active = 1 ORDER BY leg_id, sort_order',
            'Cannot load workflow leg actions'
        );
        while (($row = db_fetch_assoc($actions)) !== false && $row !== null) {
            $action = new WorkflowLegAction();
            $action->id = (int) $row['id'];
            $action->legId = (int) $row['leg_id'];
            $action->name = $row['name'];
            $action->actionType = $row['action_type'];
            $action->actionConfig = is_string($row['action_config'] ?? null)
                ? json_decode($row['action_config'], true) ?? []
                : ($row['action_config'] ?? []);
            $action->sortOrder = (int) ($row['sort_order'] ?? 0);
            $action->isActive = (bool) $row['is_active'];
            $this->service->addLegAction($action);
            $this->actionsByLeg[$action->legId][] = $action;
        }
    }

    /**
     * Get a workflow definition by ID.
     *
     * @param int $id
     * @return WorkflowDefinition|null
     */
    public function getDefinition(int $id): ?WorkflowDefinition
    {
        return $this->definitions[$id] ?? null;
    }

    /**
     * Get all active definitions.
     *
     * @return WorkflowDefinition[]
     */
    public function getDefinitions(): array
    {
        return array_values($this->definitions);
    }

    /**
     * Get the legs for a definition.
     *
     * @param int $definitionId
     * @return WorkflowLeg[]
     */
    public function getLegsForDefinition(int $definitionId): array
    {
        return $this->legsByDefinition[$definitionId] ?? [];
    }

    /**
     * Traverse a leg: execute all actions and dispatch FA hooks.
     *
     * Dispatches:
     *   before_<entityType>_<action>  via hook_invoke_all()
     *   after_<entityType>_<action>   via hook_invoke_all()
     *
     * @param int $legId
     * @param string $fromState
     * @param string $toState
     * @param string $entityType
     * @param int $entityId
     * @param array $entity
     * @param array|null $oldEntity
     * @param array|null $context
     * @return array
     */
    public function traverseLeg(
        int $legId,
        string $fromState,
        string $toState,
        string $entityType,
        int $entityId,
        array $entity,
        ?array $oldEntity = null,
        ?array $context = null
    ): array {
        // Find the leg by ID from our loaded legs
        $leg = null;
        foreach ($this->legsByDefinition as $defLegs) {
            foreach ($defLegs as $candidate) {
                if ($candidate->id === $legId) {
                    $leg = $candidate;
                    break 2;
                }
            }
        }

        if ($leg === null) {
            return [
                'leg_id' => $legId,
                'from' => $fromState,
                'to' => $toState,
                'actions_executed' => 0,
                'errors' => ["Leg {$legId} not found"],
                'action_results' => [],
            ];
        }

        // Find the definition
        $definition = $this->definitions[$leg->definitionId] ?? null;
        if ($definition === null) {
            return [
                'leg_id' => $legId,
                'from' => $fromState,
                'to' => $toState,
                'actions_executed' => 0,
                'errors' => ["Definition {$leg->definitionId} not found"],
                'action_results' => [],
            ];
        }

        $result = $this->service->traverseLeg(
            $leg,
            $definition,
            $fromState,
            $toState,
            $entityType,
            $entityId,
            $entity,
            $oldEntity,
            $context
        );

        // Dispatch before/after module hooks for each action.
        // Modules register hooks named before_<entityType>_<action> and
        // after_<entityType>_<action> (e.g. before_ticket_resolve,
        // after_ticket_resolve) and react via hook_invoke_all() without
        // knowing about the workflow library.
        $actions = $this->service->getActionsForLeg($legId);
        foreach ($actions as $action) {
            $actionName = $action->name ?? $action->actionType ?? 'unknown';

            $beforeHook = 'before_' . strtolower($entityType) . '_' . strtolower($actionName);
            $beforePayload = [
                'hook' => $beforeHook,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'leg_id' => $leg->id,
                'action' => $actionName,
                'action_type' => $action->actionType,
                'action_config' => $action->actionConfig,
                'context' => $context ?? [],
            ];
            if (function_exists('hook_invoke_all')) {
                hook_invoke_all($beforeHook, $beforePayload);
            }

            $afterHook = 'after_' . strtolower($entityType) . '_' . strtolower($actionName);
            $afterPayload = [
                'hook' => $afterHook,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'leg_id' => $leg->id,
                'action' => $actionName,
                'action_type' => $action->actionType,
                'action_config' => $action->actionConfig,
                'context' => $context ?? [],
            ];
            if (function_exists('hook_invoke_all')) {
                hook_invoke_all($afterHook, $afterPayload);
            }
        }

        return $result;
    }

    /**
     * Get the generic WorkflowService instance (for advanced use).
     *
     * @return WorkflowService
     */
    public function getService(): WorkflowService
    {
        return $this->service;
    }
}
