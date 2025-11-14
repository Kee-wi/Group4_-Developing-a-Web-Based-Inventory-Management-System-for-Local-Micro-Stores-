# TODO: Fix Checkout, Transaction, and Receipt Generation

## 1. Update Database Schema
- Add `user_id` column to `transactions` table to track which user made the transaction.
- Run ALTER TABLE query or update create_tables.sql.

## 2. Update transactions_crud.php
- Modify 'create' action to include user_id from session in INSERT.
- Ensure user_id is validated.

## 3. Update checkout.php
- Make checkout dynamic: Load cart from localStorage, render items, calculate totals.
- On checkout button click, send AJAX POST to transactions_crud.php?action=create with cart data (items, total, payment, change, user_id).
- On success, redirect to generate_receipt.php?transaction_id=ID.
- Clear cart after successful checkout.

## 4. Update generate_receipt.php
- Fetch user email from DB using transaction's user_id.
- Email the receipt PDF to the user's email instead of hardcoded manager email.
- Optionally, also email to manager.

## 5. Test the Flow
- Ensure stock is updated, transaction is recorded, receipt is generated and emailed.

## Completed Tasks
- [x] Added user_id column to transactions table.
- [x] Updated transactions_crud.php to include user_id in INSERT and validate session.
- [x] Updated checkout.php to load cart dynamically, handle checkout via AJAX, redirect to receipt.
- [x] Updated generate_receipt.php to fetch user email and email receipt to user (and BCC manager).
