# UC-COM-015 — Database schema versioning

@BABOK Related: UC-COM-015, BR-COM-001

Status: Draft — design only
Module: ksf_FA_Common

## Summary
The module records the database schema version and applies only the migrations
needed to reach the current version.

## Actors
- Module administrator (system)

## Preconditions
- Module installed; schema version table available.

## Main flow
1. On boot/upgrade, read the recorded schema version.
2. Compare with the module's target version.
3. Apply pending migrations in order and update the recorded version.
4. Skip migrations already applied.

## Alternate flows
- **3a. Migration fails:** stop and leave the recorded version unchanged.

## Postconditions
- Schema version and migration state agree; re-running is idempotent.

## Acceptance
- Version detection and idempotent upgrade per UAT-COM-001.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/BR-COM-001-reqr-database-schema-versioning.md`
**Children:** _none_
**Requirements covered:** BR-COM-001
**Tests:** UAT-COM-001
