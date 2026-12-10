# UC-COM-016 — Export companies to integrated software

@BABOK Related: UC-COM-016, BR-COM-002

Status: Draft — design only
Module: ksf_FA_Common

## Summary
Company data is exported to integrated software for synchronisation.

## Actors
- Administrator

## Preconditions
- Companies exist; integration target configured.

## Main flow
1. Select the companies to export.
2. Build the export payload in the required format.
3. Send/write the export to the integrated software.
4. Record the result per company.

## Alternate flows
- **3a. Target unavailable:** retain the payload and report failure.

## Postconditions
- The integrated software receives current company data.

## Acceptance
- Selection, payload and delivery per UAT-COM-002.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/BR-COM-002-export-companies-to-integrated-software.md`
**Children:** _none_
**Requirements covered:** BR-COM-002
**Tests:** UAT-COM-002
