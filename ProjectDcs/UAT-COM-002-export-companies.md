# UAT-COM-002 — Export companies

@BABOK Related: UC-COM-016, BR-COM-002

| | |
|---|---|
| ID | UAT-COM-002 |
| Status | Draft — not executed |
| Module | ksf_FA_Common |
| Environment | FA 2.4.19 + ksf_FA_Common, MySQL |

## Use Cases

- `ksf_FA_Common/ProjectDcs/UC-COM-016-export-companies-to-integrated-software.md`

## Test Cases

### UAT-COM-002-001-export-selected

**Given** two companies selected,
**When** export runs,
**Then** both are delivered to the integrated software.

### UAT-COM-002-002-target-unavailable

**Given** the target is down,
**When** export runs,
**Then** the payload is retained and failure is reported.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/UC-COM-016-export-companies-to-integrated-software.md`
**Requirements covered:** BR-COM-002
**Tests:** _none_
