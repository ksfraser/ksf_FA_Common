# UC-COM-019 — Stand up a new business division

@BABOK Related: UC-COM-019, BR-COM-006, BR-COM-007, BR-COM-008, BR-COM-009

Status: Draft — design only
Module: ksf_FA_Common

## Summary
Administrators maintain a template of common GL/dimension values and use it to
create a new division's accounting codes, dimensions and related records.

## Actors
- Administrator

## Preconditions
- Template values exist for common GL/dimension titles.

## Main flow
1. Maintain the SQL store of template values (names and codes, e.g. freight
   and express - 9275).
2. Edit those values on a dedicated screen.
3. On the division UI, apply a prefix/postfix to make GL codes division-specific
   and a division-name modifier to descriptions.
4. Select/unselect template values to generate.
5. Add/remove dimensions to generate, selecting Type 1/2.
6. Create each selected GL code and dimension in turn.

## Alternate flows
- **4a. Nothing selected:** no records are created and the user is warned.

## Postconditions
- The new division has its GL codes and dimensions derived from the template.

## Acceptance
- Template store/UI and division generation per UAT-COM-005.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/BR-COM-006-stand-up-a-new-business-division-store-template-values.md`
**Children:** _none_
**Requirements covered:** BR-COM-006, BR-COM-007, BR-COM-008, BR-COM-009
**Tests:** UAT-COM-005
