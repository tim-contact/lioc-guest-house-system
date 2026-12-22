# LIOC Guest Houses: staff user guide

This guide explains the main pages in the LIOC Guest House Management System and how they fit into a guest's stay. Sign in, then use the navigation bar at the top of the screen. Your account permissions determine which pages and actions you can see. An administrator can help if you need access.

## The usual flow

1. Check room availability and make a booking in **Reservations**.
2. Find or create the guest's profile in **Guests**, and record any dietary preference.
3. Use **Operations → Frontdesk** and **Housekeeping** to prepare for the guest's arrival and manage the stay.
4. Record meals in **Operations → Meals** and manage supplies in **Booking Journal → Inventory**.
5. Prepare the bill in **Invoice Overview** and record the appropriate invoice status.
6. Use **Registration Book** for guest registration records, **Operations → Reports** for operational documents, and **Booking Journal** for accounting entries when required by your finance process.

The order can vary: for example, you can create a guest while making a reservation. A booking, a registration entry, an invoice and a journal entry are different records; check each one needed for your workflow.

## 1. Reservations

**Open:** [Reservations](https://lioc-guest-house-system-production.up.railway.app/reservation/)

This is the room calendar and the main place to manage bookings. Rooms appear in rows and dates appear across the calendar. Coloured bookings and the status legend help you see the reservation status. Use the date controls to move to the period you need, and the property and other available filters to narrow the view. The daily briefing and handover areas provide a quick view of the day's activity.

### Make a reservation

1. Choose **New reservation**.
2. Enter the arrival and departure dates and select an available room.
3. Find an existing booker or create a guest, and add the other guests where applicable.
4. Review the guest count, booking details, price and status, then save.
5. Open the saved booking to review its details and use the available correspondence or invoice actions.

Open a booking on the calendar to view or update its details. Use the room-blocking controls when a room must be unavailable for a period, such as for maintenance. Review dates and availability before saving any changes. The available actions depend on your permissions.

## 2. Guests

**Open:** [Guests](https://lioc-guest-house-system-production.up.railway.app/customers/)

The guest directory stores information about people who book or stay at the guest houses. Search before creating a profile to avoid duplicates. The table shows guest names, company, and the number of bookings, with actions to view or edit the record.

### Add or update a guest

1. Search for the person by entering a search term and selecting **Search**.
2. Open an existing profile, or choose **Create guest** and complete the relevant details.
3. In the guest form's **Additional** section, record a dietary preference and notes if provided. Save the form.
4. Use the guest details and booking history when you need to check previous stays.

A dietary preference stays on the guest profile for future reference. It does **not** record a meal or create a charge; use **Operations → Meals** for that. Handle personal and dietary information according to your organisation's privacy practices.

## 3. Operations

Open the **Operations** menu in the navigation bar to find the daily working pages below. Select the date and property where those controls are offered. Filters affect what you see, so check them if a room or booking appears to be missing.

### Frontdesk checklist

**Open:** [Operations → Frontdesk](https://lioc-guest-house-system-production.up.railway.app/operations/frontdesk)

Use this page to work through reservations for a selected day. Each row shows the room, guest, stay period, category and reservation status. Categories can include arrivals, departures and guests already in house.

1. Choose the date and use the filter control to focus the checklist.
2. Open the information icon for the reservation details.
3. Change the reservation status using the status dropdown when appropriate; the selection updates the reservation.
4. Use the registration action to open the registration form for printing.
5. Open an existing invoice from its status badge, or use the invoice action to start one when available.
6. Use the email action to select correspondence, or the note action to edit the reservation note. Review the message and its recipient before sending.

Refresh reloads the checklist. A reservation needs a booker before its invoice creation action is available. The available status choices and correspondence templates depend on configuration.

### Housekeeping

**Open:** [Operations → Housekeeping](https://lioc-guest-house-system-production.up.railway.app/operations/housekeeping)

Use this page to coordinate room care. The room list combines occupancy information with the housekeeping status, assigned staff member and note for each room.

1. Choose a date, property and any relevant filters. Switch between **Day** and **Week** to review the appropriate period.
2. In the editable day list, check the room's occupancy and reservation information.
3. Set the housekeeping status, choose an assignee if needed, and enter a note.
4. Select **Save** on that room's row and check the success or error feedback before moving on.
5. Use the CSV export action to download the current day or week view with the selected filters.

Refresh updates the displayed information. Save edits before changing views, filters or dates so that you do not lose unsaved work. A room being listed does not necessarily mean an open task has been created for it.

### Meals

**Open:** [Operations → Meals](https://lioc-guest-house-system-production.up.railway.app/operations/meals)

Use the meal register to record meals and drinks for individual guests and review the day's quantities and charges. The page shows saved dietary preferences as a reference for staff.

1. Select the meal date and guest house.
2. Choose an eligible reservation and guest, select the meal or drink, enter the quantity, and submit the order.
3. Review the register, the recorded price and the billing status. The meal date must fall between arrival and departure, inclusive.
4. If an uninvoiced order needs correction, cancel it and enter the correct order. Only one active order per guest, menu item and date is allowed.

When an invoice is created from a reservation, eligible uninvoiced meals for its guests are included as separate additional lines. Review the draft before saving. If a meal is recorded after the draft was opened, start invoice creation again to include it. An administrator can manage the available menu options, prices and tax settings on the same page.

**After invoicing:** an invoiced meal cannot be cancelled or edited through the meal register, and an invoice containing meal lines cannot currently be deleted. Ask the responsible administrator or finance team about corrections. A guest's dietary preference alone does not create a meal order or an invoice charge.

### Inventory

**Open:** [Booking Journal → Inventory](https://lioc-guest-house-system-production.up.railway.app/operations/inventory) — Cash journal permission required.

Use Inventory to track supplies by guest house, purchases, usage, costs and expiry dates.

1. Choose a property to focus the overview, or view all properties.
2. Add an item with a unique code, unit and reorder level if it does not already exist.
3. Record a purchase against the receiving property. Enter the quantity, unit cost, currency and purchase date; add the supplier, reference and expiry date when applicable.
4. Record stock issued or used at a property. The system uses the earliest-expiring usable lots first and does not allow an issue exceeding usable stock.
5. Review low-stock items, expiring or expired lots, and the current month's purchase and usage costs. Costs are grouped by currency.

An item is usable through its expiry date; after that it remains part of physical stock but is excluded from usable stock. Expiry alerts appear on this page; they are not sent automatically by email. Purchase and issue records cannot currently be corrected through the page, so check entries before saving.

### Reports

**Open:** [Operations → Reports](https://lioc-guest-house-system-production.up.railway.app/operations/reports)

Use this page to preview and download operational reports using the templates configured for your organisation.

1. Set the start and end dates and choose a report template.
2. Open the filter control to choose the property, occupancy categories and reservation statuses as needed.
3. Select the preview/refresh action to load the report with those choices.
4. Check the preview, then use the PDF action to download it.

Available report types depend on the templates configured by an administrator. If a report appears incomplete, check the date range and filters first.

## 4. Invoice Overview

**Open:** [Invoice Overview](https://lioc-guest-house-system-production.up.railway.app/invoices/)

Use this page to find invoices, create a bill for selected reservations, review charges and track invoice status. Search for an existing invoice before creating another one for the same stay.

### Create and review an invoice

1. Select **New invoice** and choose the reservation or reservations to bill.
2. Review the recipient, room charges, applicable additional charges and eligible meal lines. Check the quantities, prices, tax and total against the stay.
3. Make any permitted changes in the creation flow, then save the invoice.
4. Open the invoice to review it, download its PDF, or use the available edit and status controls.
5. Set and save the appropriate status, such as unpaid, prepaid, paid or cancelled, according to the actual transaction and your organisation's process.

Setting an invoice status records that status in the application; it does not itself collect money. Meal lines are linked to their source orders and cannot be edited or deleted after invoicing. Confirm any necessary invoice corrections with the responsible administrator or finance team.

## 5. Registration Book

**Open:** [Registration Book](https://lioc-guest-house-system-production.up.railway.app/registrationbook/)

The registration book lists guest registration entries associated with reservations. Depending on the recorded details, the table can show the year, room, guest name, identification, date of birth, country, address, stay dates and number of stays.

1. Search the list to check whether the relevant guest is already recorded.
2. Choose **Add reservations**, select the appropriate reservation and follow the prompts to add the guest information to the book.
3. Review the resulting entry and use the search and pagination controls to find it later.

The printable registration form is available from the Frontdesk checklist. An administrator can remove an entry using its delete action; check the record carefully first. Follow your organisation's policy for guest identification and record keeping.

## 6. Booking Journal

**Open:** [Booking Journal](https://lioc-guest-house-system-production.up.railway.app/journal)

The Booking Journal is for financial entries and review. It is separate from the Reservations calendar and the Invoice Overview. Use it according to your finance team's accounting procedures; a reservation or meal entry should not be assumed to have created the required journal entry automatically.

### Working with the journal

1. Select a year to see its monthly batches. Open a month to see its entries and available journal or cashbook views.
2. Use **Add** to create a batch or an opening balance when needed. Within a batch, use the available entry action to record the date, amount, accounts and supporting details.
3. Review entries against invoices, receipts and other source documents. Open batches provide actions to edit, duplicate or delete entries; closed batches restrict changes.
4. Use the year view to review entries across the year. Export and bank-import options are available for the configured accounting workflow.

The **chart of accounts** in journal settings is the list of categories used to classify entries, such as cash, bank, room income, meal income or supplies. Account codes, opening balances and tax treatment should be supplied or confirmed by Lanka IOC's finance team. The available accounting presets and DATEV export are not automatically tailored to Lanka IOC's accounting requirements.

## A practical daily checklist

1. In **Reservations**, review the calendar and upcoming arrivals and departures.
2. In **Frontdesk**, check the day's bookings, registration documents, notes and invoice status.
3. In **Housekeeping**, assign and update room care, saving each edited row.
4. In **Meals**, check dietary notes and record actual meals and drinks for the correct guest and date.
5. In **Inventory**, a user with the Cash journal permission checks stock and expiry alerts and records purchases or usage.
6. Before departure, review the reservation and all meal charges, then prepare the invoice and update its status when appropriate.
7. Complete registration, operational reporting and journal work according to the organisation's procedures.

If a page, button or record is unavailable, check the selected date, property and filters, then ask an administrator to review your access and configuration.
