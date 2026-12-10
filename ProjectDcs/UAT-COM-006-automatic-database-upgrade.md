# UAT-COM-006 — Automatic database upgrade

@BABOK Related: UC-COM-020, BR-COM-010

| | |
|---|---|
| ID | UAT-COM-006 |
| Status | Draft — not executed |
| Module | ksf_FA_Common |
| Environment | FA 2.4.19 + ksf_FA_Common, MySQL |

## Use Cases

- `ksf_FA_Common/ProjectDcs/UC-COM-020-automatic-database-upgrade.md`

## Test Cases

### UAT-COM-006-001-auto-upgrade

**Given** the DB is behind shipped schema,
**When** the module activates,
**Then** upgrades run and the version is recorded.

### UAT-COM-006-002-error-leaves-version

**Given** a failing upgrade,
**When** it aborts,
**Then** the recorded version is unchanged and the error is shown.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/UC-COM-020-automatic-database-upgrade.md`
**Requirements covered:** BR-COM-010
**Tests:** _none_
