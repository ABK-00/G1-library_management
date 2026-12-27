# Return & fine plan (#20) — SM grooming note for @blessingpaintsil35-dev

## Flow (librarian)
1. My Loans/Dashboard loan row -> "Return" (only when returned_at IS NULL)
2. Confirm page: book, member, borrowed, due, days late, fine preview
   fine = max(0, days_late) * library_settings.fine_per_day
3. Submit (CSRF) -> ONE transaction:
   UPDATE loans SET returned_at = today, fine_amount = ?
     WHERE id = ? AND returned_at IS NULL   (check rowCount = 1)
   UPDATE books SET available_copies = available_copies + 1 WHERE id = ?
4. Double-submit / double-return: second call rowCount = 0 -> show
   "already returned", do NOT increment copies again.
5. Success -> confirmation with fine amount; My Loans shows Returned badge.

## Edge cases to test
- Return on due date -> fine 0
- Return 3 days late -> fine = 3 x fine_per_day (Stored on loan)
- Return twice (double-click / resubmit) -> copies increase exactly once
- Return -> book immediately re-issuable (#13) with correct availability

## Files (expected)
admin/return-loan.php (new) · admin/dashboard.php or my-loans link (Return action) · auth/csrf.php (reuse)
