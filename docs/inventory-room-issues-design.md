# Room inventory and utility expenditure: implementation design

## Scope

Extend the existing inventory system rather than creating a second stock ledger. Staff need to record consumables issued to a room and reusable items issued to and returned from a room. Utility and service expenses are kept in a separate register; inventory purchases are not copied into it automatically.

The source workbook has monthly amenities and linen tables and a separate utility and maintenance purchase sheet. The workbook is a reference, not an instruction to import historical data. Some linen rows show purchased, used and balance quantities that do not reconcile, so historical opening balances need verification before import.

## Inventory

- Catalogue items need an explicit consumable/reusable classification; existing items must retain their current consumable behavior unless deliberately reclassified.
- A room issue records the room, property, item, date, quantity and optional note. The room must belong to the selected property. Existing property-level issues remain supported.
- Reuse the existing purchase-lot allocation and transaction locking. An issue can span multiple lots, and each allocation must remain traceable to its source lot and unit cost.
- Reusable returns must reference the original allocation, allow partial returns, and reject a return exceeding the amount still issued. Record the return date and user. Returned quantities increase available stock at the original property's lot, rather than creating a purchase.
- Show issue and return history, quantities currently held by each room, and stock available at each property. Consumable issues permanently reduce stock; reusable issues reduce available stock while the items are out. Avoid counting repeated issue and return cycles as permanent consumption costs.
- Preserve the original meaning and historical totals of existing issues. Handle concurrent issues and returns using the same item-level transaction lock. Validate dates and expiry against the applicable lot.
- Clarify how damaged or missing reusable items are written off before adding that workflow; they must not be silently returned to usable stock.

## Utility and service expenditures

- Keep an independent register by property with expense date, category, description, amount, currency, supplier/payee and optional reference or notes. Use integer minor units for amounts.
- Support configurable or free-form categories so electricity, water, internet, laundry and maintenance can be recorded without hardcoding one property's arrangements.
- Show a searchable, date-filtered list and period totals grouped by currency. Do not convert currencies or add the same inventory purchase automatically.
- Use the existing inventory access policy as the starting point: administrator access for cost information. Every mutation requires authorization, CSRF protection and server-side validation.

## Validation before release

- Cover issue allocation, partial/multiple returns, over-return, property mismatch, expiry, concurrent stock changes and cost summaries. Verify no migration reinterprets existing transactions.
- Cover expenditure validation, authorization, CSRF, filtering and currency grouping. Add English and German translations.
- Provide a reviewed, non-destructive Doctrine migration and a documented rollback strategy. Run unit and static checks; run database-resetting functional checks only when expressly requested, per repository instructions.
- Verify the desktop and narrow-screen flows and check that data is not imported from the workbook without a separate decision.
