# Gathered Requirements — Library Management System

> **Status: Draft v1.0, 19 Dec 2026 — to confirm at Phase 0 workshop (#25).**
> Compiled from the team backlog (issues #1–#25), the librarian/member
> workflows in `docs/BUILD_PLAN.md`, and the schema in
> `docs/DATABASE_SCHEMA.md`. Every item marked *(confirm)* must be
> validated with the actual librarian/users before Sprint 1 planning is
> locked — do not treat assumptions as signed-off facts.

## 1. Purpose
Replace manual book/member/loan registers with a simple web system so a
small library can catalogue books, register members, lend and return
books with correct due dates/fines, and see stock/overdue status at a
glance.

## 2. Users
| Actor | Description | Main goals |
|-------|-------------|------------|
| Guest | Visitor who has not logged in | Browse/search catalogue, register |
| Member (reader) | Registered library user | Login, complete profile, view My Loans/due dates, reset password |
| Librarian | Staff/admin (seeded account, cannot self-register) | Manage books/members/loans, dashboard, exports, settings |

## 3. Functional requirements
### FR1 Accounts & roles (#2, #7, #8, #14)
- Member self-registration (name, email, phone, password) **or**
  librarian registers a member at the desk; duplicate email rejected.
- Librarian account is seeded/controlled by setup — public registration
  can never create a librarian.
- Secure login/logout, persistent role-based sessions; members are
  denied librarian pages server-side; generic login errors.
- Password reset: librarian-assisted link generation for MVP (email
  delivery deferred, spike #9); tokens single-use, expiring (1 hour).

### FR2 Catalogue (#3, #11, #12, #17)
- Librarian adds/edits books: title, author, ISBN (unique when present),
  category, publisher, year, shelf location, total copies.
- Availability = total copies − copies currently on loan; shown as
  e.g. "Available 2/3" or "On loan".
- Anyone can browse; search by title/author/ISBN (partial match),
  filter by category, paginate results, friendly empty states.
- A book with unreturned loans cannot be removed; total copies cannot
  be set below copies currently on loan.

### FR3 Members & settings (#10)
- Member completes profile (phone, address, membership type *(confirm)*).
- Librarian configures library-wide loan period (default **14 days**)
  and fine per day (default configured value, currency *(confirm)*);
  changes apply to new loans only.

### FR4 Loans: borrow, return, fines (#3, #13, #20)
- Librarian issues an available book to a member: one transaction
  creates the loan (borrowed today, due = today + loan period) and
  decrements availability; unavailable books and double-borrowing the
  same book are blocked, in the UI and server-side.
- *(Confirm)* Maximum active loans per member (working assumption: 3).
- Return: availability restored exactly once; fine = days late ×
  fine-per-day, stored on the loan; returning twice changes nothing.
- Overdue = due date passed and not yet returned; ordering/badges
  surface overdue loans to librarian and the borrowing member.

### FR5 Dashboard & self-service (#4, #15)
- Librarian: total titles/copies, available, on loan, overdue count +
  list, recent loans/returns — all matching the database.
- Member: My Loans with due dates and overdue badges; own loans only.

### FR6 Exports (#18)
- Librarian-only CSV exports: catalogue (title, author, ISBN, category,
  copies) and loans (member, book, borrowed/due/returned, fine),
  correctly escaped, dated filenames, no secrets/password hashes.

### FR7 Quality & security (#5, #16, #19)
- Server-side validation on every form (JS is progressive enhancement),
  text (not colour-only) errors, keyboard-operable controls, WCAG AA
  contrast for new UI.
- PDO prepared statements everywhere (no interpolated SQL),
  `password_hash()`/`password_verify()`, CSRF tokens on POST forms,
  secrets only in `.env` (`.env.example` committed).

## 4. Non-functional requirements
- **Usability:** Bootstrap 5 responsive pages; works in Chrome/Edge;
  catalogue lists paginated (no full-table dumps).
- **Performance:** catalogue search/filter should feel instant on a
  local/shared host for thousands of rows (indexed ISBN/title search).
- **Deployability:** runs on Laragon locally (PHP 8.3, MySQL);
  production via shared hosting cPanel-style import of
  `sql/schema.sql` + `.env` config (release checklist #19).
- **Maintainability:** one branch/PR per story, peer review, board
  WIP limits (In Progress 4, Review 3).

## 5. Data requirements (see DATABASE_SCHEMA.md)
`users` (role/name/email/hash/phone/address) · `books` (bibliographic
fields + total/available copies with CHECK constraints) · `loans`
(book/member/issued-by, dates, fine) · `library_settings` (loan days,
fine/day) · `password_resets` (token hash, expiry, used-at).

## 6. Out of scope (MVP)
Email/SMS reminders (spike #9 → backlog), reservations/holds queue,
online fine payments, barcode scanning, per-copy barcode inventory,
multi-branch libraries, member-to-member features.

## 7. Worked examples (acceptance scenarios)
1. *Borrow:* Member A borrows a book with 2/3 available, loan period
   14 days → availability 1/3, due date = today + 14.
2. *Overdue return:* due 15 Jan, returned 18 Jan, fine/day = rate R
   → 3 days late, fine = 3 × R stored on the loan.
3. *Blocked:* book at 0 available → borrow rejected in UI and by
   direct request; duplicate ISBN on add → rejected with message.

## 8. Assumptions & open questions for the #25 workshop
| # | Assumption / question | Default used in backlog |
|---|-----------------------|-------------------------|
| Q1 | Loan period | 14 days *(confirm)* |
| Q2 | Fine per day + currency, and how fines are paid/recorded | Configurable, payment out of scope |
| Q3 | Max active loans per member | 3 *(confirm)* |
| Q4 | Lost/damaged book handling | Out of MVP — confirm policy |
| Q5 | Who may register members (desk only vs self-signup) | Both (FR1) |
| Q6 | Email reminders after MVP | Backlog (spike #9) |
| Q7 | Membership eligibility/expiry | Profile field only in MVP *(confirm)* |

## 9. Traceability
FR1→Epic #2/Epic accounts · FR2–FR4→Epic #3 · FR5→Epic #4 ·
FR6–FR7→Epic #5; stories #6–#20 (Sprints 1–4, 55 pts), backlog #21–#24.
Acceptance criteria per story live on each GitHub issue.

## Appendix — Phase 0 workshop record (#25)
- Date: 19 Dec 2026
- Facilitator: ABK-00 (Scrum Master)
- Attendees: [OPEN FILE + REPLACE with members present]
- Decisions adopted (pending librarian confirmation): loan period 14 days; fine/day configurable in settings (#10); max active loans/member 3 (assumption Q3); librarian-assisted password reset for MVP, email deferred (#9).
- Scope confirmed: MVP = Sprints 1-4 (55 pts); backlog = #21-#24.
- Output: this REQUIREMENTS.md + docs/DEVELOPMENT_RULES.md; estimates to be re-confirmed by whole-team Planning Poker.
