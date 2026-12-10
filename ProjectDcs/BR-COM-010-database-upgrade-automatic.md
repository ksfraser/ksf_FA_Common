# BR-COM-010 — Database Upgrade automatic

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0000230
Status: Imported (new / open) — needs review
Module: ksf_FA_Common

## Business Requirement

Database Upgrade automatic

## Detail (from Mantis)

Have the ability in my MVC model class to check versions of the database and bring up to date.



Check Mediawiki to see if they hardcode the changes or do a seek.



Since we have a table definition in the class, we could do a table alter on each field. We should probably check for the existance, check the type, and the size. Will want to do the same with indexes.



Log existance, correct/incorrect type and difference in size.



Only change the size to make bigger. Making smaller could lead to data loss.

## Relationships

**Tests:** UAT-COM-006

**Use Cases:** `ksf_FA_Common/ProjectDcs/UC-COM-020-automatic-database-upgrade.md`

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** _none_

## Source & traceability

- **Mantis:** [#0000230](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=230) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-COM-010-database-upgrade-automatic.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
