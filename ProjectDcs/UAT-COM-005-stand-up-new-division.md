# UAT-COM-005 — Stand up a new division

@BABOK Related: UC-COM-019, UC-COM-013, UC-COM-014, BR-COM-006, BR-COM-007, BR-COM-008, BR-COM-009

| | |
|---|---|
| ID | UAT-COM-005 |
| Status | Draft — not executed |
| Module | ksf_FA_Common |
| Environment | FA 2.4.19 + ksf_FA_Common, MySQL |

## Use Cases

- `ksf_FA_Common/ProjectDcs/UC-COM-019-stand-up-a-new-business-division.md`
- `ksf_FA_Common/ProjectDcs/UC-COM-013-howto-create-navigation-tables-with-data.md`
- `ksf_FA_Common/ProjectDcs/UC-COM-014-ajax-in-fa.md`

## Test Cases

### UAT-COM-005-001-template-store

**Given** template values,
**When** saved,
**Then** names and codes persist in the SQL store.

### UAT-COM-005-002-template-ui

**Given** the template screen,
**When** a value is edited,
**Then** the store updates.

### UAT-COM-005-003-division-ui

**Given** a division name and prefix/postfix,
**When** the UI is used,
**Then** GL codes and descriptions are made division-specific.

### UAT-COM-005-004-select-dimensions

**Given** a set of dimensions with Type 1/2,
**When** selected,
**Then** only selected ones are generated.

### UAT-COM-005-005-create-records

**Given** selected template values,
**When** generate runs,
**Then** each GL code and dimension is created in turn.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/UC-COM-019-stand-up-a-new-business-division.md`, `ksf_FA_Common/ProjectDcs/UC-COM-013-howto-create-navigation-tables-with-data.md`, `ksf_FA_Common/ProjectDcs/UC-COM-014-ajax-in-fa.md`
**Requirements covered:** BR-COM-006, BR-COM-007, BR-COM-008, BR-COM-009
**Tests:** _none_
