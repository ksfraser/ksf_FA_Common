# MANTIS-IMPORT — Imported Mantis items for ksf_FA_Common

**Repo:** `ksf_FA_Common`  
**Source:** Mantis — https://fhsws002.ksfraser.com/infra/software-devel/mantis/  
**Source project(s):** Frontaccounting  
**Imported:** 2026-12-08 by opencode  
**Items:** 16 total (16 active, 0 resolved historical) — Business Requirement 11, Idea 2, Defect 2, HOWTO / Note 1

> **Import log, not a spec.** Each entry preserves the original Mantis id for traceability (source of truth). Items may be stale and/or superseded by newer requirements or code — verify before implementing, then mint a formal `BR-/FR-/UT-` doc (see AGENTS_ARCH.md) and link it back here.

**Legend:** BR=Business Requirement · FR=Functional Requirement · IDEA=idea/proposal · BUG=defect · HOWTO=developer note · UT/FT/AT=tests · MOD=module/architecture.  
**Disposition:** *Active* = needs assessment · *Historical* = resolved in Mantis · *Already documented* = existing ProjectDcs file(s) cover it.

## Business Requirements

### Mantis #0000184 — REQR Database Schema Versioning
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000184 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=184
- **Source project:** Frontaccounting
- **Note:** Core schema versioning.
- **Disposition:** Active — verify against current code (may be superseded)

> Have a way to indicate in the MODEL classes what version of DB Schema for the class the model is for, as well as a way to check the DB itself for needing an upgrade.
> 
> WordPress has a way of checking (especially WooCommerce).


### Mantis #0000190 — [BREQ] Export Companies to Integrated software
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000190 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=190
- **Source project:** Frontaccounting
- **Note:** Cross-cutting observer/export (WooCommerce + SuiteCRM).
- **Disposition:** Active — verify against current code (may be superseded)

> This should probably be a ->ObserverNotify type of action.
> 
> Export a Company and related Contacts to external integrations such as WooCommerce and SuiteCRM.
> 
> This requirement is independent of Auto exports of NEW company/contact


### Mantis #0000193 — [BREQ] Trigger integrations upon ORDER status change
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000193 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=193
- **Source project:** Frontaccounting
- **Note:** Cross-cutting integration hook (observer/notify).
- **Disposition:** Active — verify against current code (may be superseded)

> Trigger integrations upon ORDER status change.
> 
> When an order is created, create appropriate items in integrations
> 
> *Order in WC (Pending status)
> 
> *Note or Order or Quote in SuiteCRM (need to determine process)
> 
> When Delivered
> 
> *Order in WC updated to Processing (imply's payment received)
> 
> *Update SuiteCRM. Push PDF of delivery to customer record
> 
> **Update Quote/Sales Order/Invoice as appropriate
> 
> When Invoiced
> 
> *Order in WC updated to complete
> 
> *Update SuiteCRM - push PDF to customer record
> 
> **Update Quote/Sales Order/Invoice as appropriate
> 
> When Payed
> 
> *Update payment tokens in WC?
> 
> *Update SuiteCRM
> 
> **Push receipt to customer record
> 
> **Update Quote/Sales Order/Invoice as appropriate


### Mantis #0000195 — [BREQ] Print Suppier Invoice range
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000195 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=195
- **Source project:** Frontaccounting
- **Note:** Purchasing (candidate new module ksf_FA_Purchasing).
- **Disposition:** Active — verify against current code (may be superseded)

> Currently there is no way to print a range of supplier invoices.
> 
> The official workaround (after the fact) is to manually type in the view_supp_invoice.php?trans_no=### URL. 
> 
> Have a report similar to print customer invoices to select a range of supplier invoices.
> 
> Reuse the code in view_supp_invoice.php so that we have a uniform appearance of the invoices.


### Mantis #0000225 — [BREQ] Stand up a new Business Division
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000225 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=225
- **Source project:** Frontaccounting
- **Note:** Business Division (candidate new module ksf_FA_BusinessDivision).
- **Disposition:** Active — verify against current code (may be superseded)

> Each division will have a set of accounting codes, dimensions and other back end records that need to be created.
> 
> Have a module that takes those values against a set of "common" GL/dim titles and create each in turn.


### Mantis #0000226 — [FREQ] Stand up a new Business Division - store template values
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000226 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=226
- **Source project:** Frontaccounting
- **Note:** Business Division (candidate new module).
- **Disposition:** Active — verify against current code (may be superseded)

> Have an SQL store of the template values that are expected to be common division to division.
> 
> This should be a list of values and names. i.e. freight and express - 9275


### Mantis #0000227 — [FREQ] Stand up a new Business Division - store template values UI
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000227 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=227
- **Source project:** Frontaccounting
- **Note:** Business Division (candidate new module).
- **Disposition:** Active — verify against current code (may be superseded)

> Have a screen to edit the values placed into the SQL store.
> 
> This should be a list of values and names. i.e. freight and express - 9275


### Mantis #0000228 — [FREQ] Stand up a new Business Division - UI
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000228 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=228
- **Source project:** Frontaccounting
- **Note:** Business Division (candidate new module).
- **Disposition:** Active — verify against current code (may be superseded)

> Using the template values stored:
> 
> Take the prefix/postfix value to alter the GL code to make it division specific.
> 
> Take a "Division Name" modifier for the template description.
> 
> Select/unselect the template values to generate.
> 
> Add/remove a list of dimensions to generate for the division. Select Type (1/2)


### Mantis #0000229 — [MOD] Stand up a new Business Division
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000229 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=229
- **Source project:** Frontaccounting
- **Note:** Business Division (candidate new module).
- **Disposition:** Active — verify against current code (may be superseded)

> Each division will have a set of accounting codes, dimensions and other back end records that need to be created.
> 
> Have a module that takes those values against a set of "common" GL/dim titles and create each in turn.


### Mantis #0000230 — [BREQ] Database Upgrade automatic
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000230 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=230
- **Source project:** Frontaccounting
- **Note:** Core automatic DB upgrade.
- **Disposition:** Active — verify against current code (may be superseded)

> Have the ability in my MVC model class to check versions of the database and bring up to date.
> 
> Check Mediawiki to see if they hardcode the changes or do a seek.
> 
> Since we have a table definition in the class, we could do a table alter on each field. We should probably check for the existance, check the type, and the size. Will want to do the same with indexes.
> 
> Log existance, correct/incorrect type and difference in size.
> 
> Only change the size to make bigger. Making smaller could lead to data loss.


### Mantis #0002153 — [BReq] SQL Queries from within GUI
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002153 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2153
- **Source project:** Frontaccounting
- **Note:** Ad-hoc SQL tool (core).
- **Disposition:** Active — verify against current code (may be superseded)

> Similar to how SuiteCRM has a plugin to allow ad-hoc SQL queries from the gui, allow the same in FA.
> 
> As a plugin - security roles.
> 
> Do we need to do data cleaning? SQL Injection handling?
> 
> Do we need to filter out INSERT/REPLACE/DELETE/DROP statements?



## Ideas / Proposals

### Mantis #0000011 — Make Update_Item and Add_Item also trigger plugins
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000011 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=11
- **Source project:** Frontaccounting
- **Note:** Core hook coverage.
- **Disposition:** Active — verify against current code (may be superseded)

> make update_item, add_item, update_record go through the plugins.
> 
> called by inventory/manage/items.php


### Mantis #0000636 — AJAX in FA
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000636 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=636
- **Source project:** Frontaccounting
- **Note:** Developer note (core AJAX).
- **Disposition:** Active — verify against current code (may be superseded)

> https://frontaccounting.com/fawiki/index.php?n=Devel.AjaxInFA



## Defects

### Mantis #0000803 — Direct Invoice (Purchase) failing
- **Type:** Defect (BUG)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0000803 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=803
- **Source project:** Frontaccounting
- **Note:** Purchasing (candidate new module ksf_FA_Purchasing).
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> Screen loads items fine. Submit appears to work fine, but goes to PO screen instead of recognizing the Delivery and Invoicing. Menu lets print the invoice, which then has a blank invoice number and the invoicing data (e.g. Cost, transactions) aren't being recorded.


### Mantis #0003108 — Voiding Funds Transfer doesn't call hooks
- **Type:** Defect (BUG)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003108 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3108
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> "gl/includes/db/gl_db_bank_trans.inc" 
> 
> function void_bank_trans($type, $type_no, $nested=false)
> 
> {
> 
>         if (!$nested)
> 
>                 begin_transaction();
> 
>         $sql = "UPDATE ".TB_PREF."bank_trans
> 
>                         SET amount=0
> 
>                         WHERE type=".db_escape($type)." AND trans_no=".db_escape($type_no);
> 
>         db_query($sql, "could not void bank transactions for type=$type and trans_no=$type_no");
> 
>       void_gl_trans($type, $type_no, true);
> 
>         // in case it's a customer trans - probably better to check first
> 
>         void_cust_allocations($type, $type_no);
> 
>         void_customer_trans($type, $type_no);
> 
>         // in case it's a supplier trans - probably better to check first
> 
>         void_supp_allocations($type, $type_no);
> 
>         void_supp_trans($type, $type_no);
> 
>         void_trans_tax_details($type, $type_no);



## HOWTOs / Developer Notes

### Mantis #0000631 — HOWTO create navigation tables with data
- **Type:** HOWTO / Note (HOWTO)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000631 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=631
- **Source project:** Frontaccounting
- **Note:** Developer HOWTO (core).
- **Disposition:** Active — verify against current code (may be superseded)

> https://www.kvcodes.com/2014/08/create-page-navigation-tables-frontaccounting/

## Promoted requirement docs (individual files)

Minted per AGENTS.md (one requirement per file). Each doc carries the
Mantis source link and points back to this import log.

| Mantis | Type | Doc |
|---|---|---|
| [#0000011](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=11) | UC | [`UC-COM-012-make-update-item-and-add-item-also-trigger-plugins.md`](UC-COM-012-make-update-item-and-add-item-also-trigger-plugins.md) |
| [#0000184](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=184) | BR | [`BR-COM-001-reqr-database-schema-versioning.md`](BR-COM-001-reqr-database-schema-versioning.md) |
| [#0000190](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=190) | BR | [`BR-COM-002-export-companies-to-integrated-software.md`](BR-COM-002-export-companies-to-integrated-software.md) |
| [#0000193](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=193) | BR | [`BR-COM-003-trigger-integrations-upon-order-status-change.md`](BR-COM-003-trigger-integrations-upon-order-status-change.md) |
| [#0000195](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=195) | BR | [`BR-COM-004-print-suppier-invoice-range.md`](BR-COM-004-print-suppier-invoice-range.md) |
| [#0000225](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=225) | BR | [`archive/BR-COM-005-stand-up-a-new-business-division.md`](archive/BR-COM-005-stand-up-a-new-business-division.md) |
| [#0000226](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=226) | BR | [`BR-COM-006-stand-up-a-new-business-division-store-template-values.md`](BR-COM-006-stand-up-a-new-business-division-store-template-values.md) |
| [#0000227](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=227) | BR | [`BR-COM-007-stand-up-a-new-business-division-store-template-values-ui.md`](BR-COM-007-stand-up-a-new-business-division-store-template-values-ui.md) |
| [#0000228](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=228) | BR | [`BR-COM-008-stand-up-a-new-business-division-ui.md`](BR-COM-008-stand-up-a-new-business-division-ui.md) |
| [#0000229](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=229) | BR | [`BR-COM-009-stand-up-a-new-business-division.md`](BR-COM-009-stand-up-a-new-business-division.md) |
| [#0000230](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=230) | BR | [`BR-COM-010-database-upgrade-automatic.md`](BR-COM-010-database-upgrade-automatic.md) |
| [#0000631](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=631) | UC | [`UC-COM-013-howto-create-navigation-tables-with-data.md`](UC-COM-013-howto-create-navigation-tables-with-data.md) |
| [#0000636](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=636) | UC | [`UC-COM-014-ajax-in-fa.md`](UC-COM-014-ajax-in-fa.md) |
| [#0002153](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2153) | BR | [`BR-COM-011-sql-queries-from-within-gui.md`](BR-COM-011-sql-queries-from-within-gui.md) |
