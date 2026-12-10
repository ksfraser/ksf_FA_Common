# UC-COM-021 — Run SQL queries from within the GUI

@BABOK Related: UC-COM-021, BR-COM-011

Status: Draft — design only
Module: ksf_FA_Common

## Summary
An authorised user runs read-only SQL from a GUI screen and sees the result set.

## Actors
- Administrator

## Preconditions
- User has the appropriate security area.

## Main flow
1. Enter a query in the GUI.
2. Validate it is read-only.
3. Execute and display the result grid.
4. Allow export of the result.

## Alternate flows
- **2a. Non-SELECT statement:** rejected.
- **3a. Query error:** shown without exposing internals.

## Postconditions
- The query result is displayed; no data is modified.

## Acceptance
- Read-only enforcement and result display per UAT-COM-007.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/BR-COM-011-sql-queries-from-within-gui.md`
**Children:** _none_
**Requirements covered:** BR-COM-011
**Tests:** UAT-COM-007
