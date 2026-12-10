# BR-COM-003 — Trigger integrations upon ORDER status change

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0000193
Status: Imported (new / open) — needs review
Module: ksf_FA_Common

## Business Requirement

Trigger integrations upon ORDER status change

## Detail (from Mantis)

Trigger integrations upon ORDER status change.



When an order is created, create appropriate items in integrations

*Order in WC (Pending status)

*Note or Order or Quote in SuiteCRM (need to determine process)



When Delivered

*Order in WC updated to Processing (imply's payment received)

*Update SuiteCRM. Push PDF of delivery to customer record

**Update Quote/Sales Order/Invoice as appropriate



When Invoiced

*Order in WC updated to complete

*Update SuiteCRM - push PDF to customer record

**Update Quote/Sales Order/Invoice as appropriate



When Payed

*Update payment tokens in WC?

*Update SuiteCRM

**Push receipt to customer record

**Update Quote/Sales Order/Invoice as appropriate

## Relationships

**Tests:** UAT-COM-003

**Use Cases:** `ksf_FA_Common/ProjectDcs/UC-COM-012-make-update-item-and-add-item-also-trigger-plugins.md`, `ksf_FA_Common/ProjectDcs/UC-COM-017-trigger-integrations-on-order-status.md`

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** `ksf_FA_Woocommerce/ProjectDcs/BR-WOO-005-synch-orders-beween-fa-and-woocommerce.md` ([#0000192](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=192))

## Source & traceability

- **Mantis:** [#0000193](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=193) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-COM-003-trigger-integrations-upon-order-status-change.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
