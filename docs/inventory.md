# Inventory and purchasing

The Booking Journal > Inventory page is available to users with the Cash journal permission at `/operations/inventory` after running migration `Version20261027063155`. Inventory is grouped by property (`Subsidiary`), while item codes and units are shared across properties.

## Daily use

1. Add each stocked item with a unique code, unit, and reorder level.
2. Record each purchase for the receiving property. Enter quantity, unit cost, three-letter currency code, purchase date, and an optional expiry date, supplier, and reference. A purchase creates a new lot; its original cost and quantity are preserved.
3. Record stock used at a property. The service allocates units from the earliest expiring usable lots first. It rejects a request when the property has insufficient unexpired stock.
4. Review the overview for low stock and lots that expire within 30 days or are already expired. The page also shows this month's purchase and usage costs grouped by currency. Costs use the price recorded on the purchase lot; the module does not convert between currencies.

An expiry date is valid through that calendar day. Expired units remain in physical on-hand stock, but do not count as usable stock. The expiry alert is displayed when an administrator opens the page; this version does not send email or scheduled notifications.

Purchase and usage records are append-only through the UI. Correcting a mistaken record currently requires an administrator to handle the data outside this workflow. The page requires `ROLE_CASHJOURNAL` and displays purchase costs across properties. No property-specific authorization is defined for inventory yet.

## Room issues and reusable stock

When adding an item, select **Reusable item** for linen and other items that return to storage. Existing items retain their original consumable classification; classification cannot currently be edited. Create a separately coded reusable item when needed and reconcile any existing stock with an administrator.

Opening balances represent stock already on hand at an agreed date; they are labelled separately and excluded from purchase totals. A lot can have an unknown unit cost. Unknown costs are displayed explicitly and excluded from usage-cost totals, with a warning if such stock is issued during the period. The optional item category helps identify related stock. Opening balances are currently created by a controlled import rather than the purchase form.

Choose a room when issuing stock to record its destination. The property must match the room. The available balance decreases immediately. For reusable items, select the room and today's date; the room issue history shows the outstanding quantity and allows a partial or complete return to its original purchase lot. Returns are recorded for today and increase storage stock. The **In rooms** column shows outstanding reusable quantities; existing general property issues do not have a room. Reusable circulation is excluded from the monthly consumed-cost figure to avoid charging the same linen repeatedly. Record damaged or missing items outside this workflow until a write-off feature is available.

## Utility expenditure

Cash journal users can open **Booking Journal > Utility expenditure** to record property bills and service expenses. The register supports a date, property, free-text category and description, amount, currency, and optional supplier and reference. Filter by date, property or search text; totals are grouped by currency. This register is independent of inventory purchases and does not post to the booking journal. Entries currently cannot be edited or deleted through the page, so review them before saving.

## Local sample data

After configuring at least one guest house and applying migrations, load the sample inventory into a local development database with:

```bash
php bin/console doctrine:fixtures:load --append --group=inventory
```

The `--append` option preserves existing database records. The fixture creates four clearly marked `[SAMPLE]` items and purchase lots for each configured guest house, including low stock, upcoming expiry, expired stock and usage. Example costs are in LKR and do not change the application currency setting. Re-running the fixture skips its existing sample lots; it does not reset quantities or replace edited data. If a sample item code already belongs to another item, loading stops instead of altering it. Sample transactions appear in inventory totals and are not removable through the current UI, so use this group only in a disposable development database.
