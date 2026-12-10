# UC-COM-017 — Trigger integrations on ORDER status change

@BABOK Related: UC-COM-017, BR-COM-003

Status: Draft — design only
Module: ksf_FA_Common

## Summary
When an ORDER changes status, registered integrations are triggered so external
systems stay in step.

## Actors
- Order system
- Integration listeners

## Preconditions
- Integrations are registered for order events.

## Main flow
1. Capture the status change (old -> new).
2. Invoke the integration hook(s) with the order and status data.
3. Each listener performs its sync.
4. Failures are isolated so one listener cannot block the order.

## Alternate flows
- **3a. Listener error:** logged; other listeners still run.

## Postconditions
- External systems observe the order status transition.

## Acceptance
- Hook fired on status change and failure isolation per UAT-COM-003.

## Relationships

**Parent:** `ksf_FA_Common/ProjectDcs/BR-COM-003-trigger-integrations-upon-order-status-change.md`
**Children:** _none_
**Requirements covered:** BR-COM-003
**Tests:** UAT-COM-003
