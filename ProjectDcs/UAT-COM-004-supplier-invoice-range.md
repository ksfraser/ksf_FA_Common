# UAT-COM-004 — Supplier invoice range

@BABOK Related: UC-COM-018, BR-COM-004

| | |
|---|---|
| ID | UAT-COM-004 |
| Status | Draft — not executed |
| Module | ksf_FA_Common |
| Environment | FA 2.4.19 + ksf_FA_Common, MySQL |

## Use Cases

- `ksf_FA_Common/ProjectDcs/UC-COM-018-print-supplier-invoice-range.md`

## Test Cases

### UAT-COM-004-001-print-range

**Given** invoices 100..110,
**When** the range is printed,
**Then** all present invoices print in one run.

### UAT-COM-004-002-range-gap

**Given** a gap at 105,
**When** printed,
**Then** the gap is noted and the rest print.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/UC-COM-018-print-supplier-invoice-range.md`
**Requirements covered:** BR-COM-004
**Tests:** _none_
