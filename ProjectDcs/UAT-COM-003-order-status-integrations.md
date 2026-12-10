# UAT-COM-003 — Order-status integrations

@BABOK Related: UC-COM-017, UC-COM-012, BR-COM-003

| | |
|---|---|
| ID | UAT-COM-003 |
| Status | Draft — not executed |
| Module | ksf_FA_Common |
| Environment | FA 2.4.19 + ksf_FA_Common, MySQL |

## Use Cases

- `ksf_FA_Common/ProjectDcs/UC-COM-017-trigger-integrations-on-order-status.md`
- `ksf_FA_Common/ProjectDcs/UC-COM-012-make-update-item-and-add-item-also-trigger-plugins.md`

## Test Cases

### UAT-COM-003-001-hook-on-status-change

**Given** a registered integration,
**When** an order status changes,
**Then** the hook receives the order and old/new status.

### UAT-COM-003-002-listener-error-isolated

**Given** two listeners and one fails,
**When** the status changes,
**Then** the other still runs and the failure is logged.

### UAT-COM-003-003-item-plugins

**Given** item add/update paths,
**When** they run,
**Then** they also pass through the plugin hooks.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/UC-COM-017-trigger-integrations-on-order-status.md`, `ksf_FA_Common/ProjectDcs/UC-COM-012-make-update-item-and-add-item-also-trigger-plugins.md`
**Requirements covered:** BR-COM-003
**Tests:** _none_
