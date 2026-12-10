# UAT-COM-007 — SQL queries from the GUI

@BABOK Related: UC-COM-021, BR-COM-011

| | |
|---|---|
| ID | UAT-COM-007 |
| Status | Draft — not executed |
| Module | ksf_FA_Common |
| Environment | FA 2.4.19 + ksf_FA_Common, MySQL |

## Use Cases

- `ksf_FA_Common/ProjectDcs/UC-COM-021-sql-queries-from-gui.md`

## Test Cases

### UAT-COM-007-001-select-displays-grid

**Given** an admin and a SELECT,
**When** it runs,
**Then** the result grid is shown and exportable.

### UAT-COM-007-002-non-select-rejected

**Given** an UPDATE statement,
**When** submitted,
**Then** it is rejected.

### UAT-COM-007-003-error-handled

**Given** a malformed query,
**When** it runs,
**Then** a safe error is shown.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/UC-COM-021-sql-queries-from-gui.md`
**Requirements covered:** BR-COM-011
**Tests:** _none_
