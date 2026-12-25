# Issue-loan plan (#13) — SM grooming note for @dion-codes

## Flow (librarian)
1. Catalogue row -> "Issue" (only when available > 0, else disabled + tooltip)
2. Issue page/modal: book (fixed), member select (active members only), due date preview (today + loan_days from library_settings)
3. Submit (CSRF token required) -> transaction:
   INSERT loans (book_id, member_id, issued_by=session user, borrowed_at=today, due_at)
   + UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0
   -> if rowCount != 1: roll back, show "No copies available"
4. Same-book-twice guard: reject if an unreturned loan exists for (book, member)
5. Success: redirect to dashboard loans panel / confirmation with due date

## Edge cases to test
- Last copy raced by two librarians (only one succeeds)
- Member already holds this book (blocked with message)
- Loan period changed in settings (new loans use new value only)
- Member deleted / book removed mid-flow (FK + availability checks)

## Files (expected)
admin/issue-loan.php (new) · index.php (Issue button) · auth/csrf.php (reuse)
