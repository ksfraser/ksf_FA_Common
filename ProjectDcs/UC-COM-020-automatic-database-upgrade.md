# UC-COM-020 — Automatic database upgrade

@BABOK Related: UC-COM-020, BR-COM-010

Status: Draft — design only
Module: ksf_FA_Common

## Summary
On activation/upgrade the module upgrades its database automatically to the
shipped schema.

## Actors
- Module administrator (system)

## Preconditions
- Module files updated; database reachable.

## Main flow
1. Detect that the database is behind the shipped schema.
2. Run the upgrade scripts in order.
3. Record the new version.
4. Report success.

## Alternate flows
- **2a. Upgrade error:** abort, leave version unchanged, surface the error.

## Postconditions
- The database matches the shipped schema without manual SQL.

## Acceptance
- Automatic upgrade and safe abort per UAT-COM-006.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/BR-COM-010-database-upgrade-automatic.md`
**Children:** _none_
**Requirements covered:** BR-COM-010
**Tests:** UAT-COM-006
