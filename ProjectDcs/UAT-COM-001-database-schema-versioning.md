# UAT-COM-001 — Database schema versioning

@BABOK Related: UC-COM-015, BR-COM-001

| | |
|---|---|
| ID | UAT-COM-001 |
| Status | Draft — not executed |
| Module | ksf_FA_Common |
| Environment | FA 2.4.19 + ksf_FA_Common, MySQL |

## Use Cases

- `ksf_FA_Common/ProjectDcs/UC-COM-015-database-schema-versioning.md`

## Test Cases

### UAT-COM-001-001-current-version-noop

**Given** the DB is at the target schema version,
**When** the module boots,
**Then** no migrations run.

### UAT-COM-001-002-apply-pending

**Given** an older schema version,
**When** the module boots,
**Then** pending migrations apply in order and the version updates.

### UAT-COM-001-003-idempotent-rerun

**Given** a completed upgrade,
**When** it runs again,
**Then** already-applied migrations are skipped.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/UC-COM-015-database-schema-versioning.md`
**Requirements covered:** BR-COM-001
**Tests:** _none_
