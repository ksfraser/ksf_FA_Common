# UC-COM-018 — Print a range of supplier invoices

@BABOK Related: UC-COM-018, BR-COM-004

Status: Draft — design only
Module: ksf_FA_Common

## Summary
A user prints a contiguous range of supplier invoices from a selection screen.

## Actors
- Accounts payable user

## Preconditions
- Supplier invoices exist for the supplier/period.

## Main flow
1. Choose supplier and low..high invoice range.
2. Fetch the matching invoices.
3. Render them for printing (batch).
4. Report any missing numbers.

## Alternate flows
- **2a. Gap in range:** missing invoices are noted, others print.

## Postconditions
- The requested invoices print in one run.

## Acceptance
- Range selection and print output per UAT-COM-004.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/BR-COM-004-print-suppier-invoice-range.md`
**Children:** _none_
**Requirements covered:** BR-COM-004
**Tests:** UAT-COM-004
