# Product Backlog — Library Management System (Draft for Refinement)

> **Status: PROPOSED DRAFT, adapted to a Library Management System on
> 15 Dec 2026** (stack: HTML/CSS/Bootstrap 5, PHP + PDO, JavaScript, MySQL —
> PostgreSQL-compatible design). All stories/priorities/points are
> *proposals* to validate at refinement/Planning Poker — see README.
> Owner: `@ABK-00`. All 24 items are on the
> [Team Product Backlog board](https://github.com/users/ABK-00/projects/2),
> Status = To Do 23 · In Progress 1 (#6) · Review 1 (#25) at 19 Dec 2026, with Priority / Story Points / Sprint set.

## Domain rules (assumptions to confirm with the team/librarian)

- **Roles:** *Librarian* (staff; seeded first account, manages books,
  members, loans, exports) and *Member* (reader; self-registers or is
  registered at the desk, sees catalogue + own loans/profile only).
- **One record per title:** a Book has `total_copies` and
  `available_copies`. (Copy-level barcodes are a future split, not MVP.)
- **Loans:** issuing decrements availability in one DB transaction;
  due date = borrow date + library loan period (default **14 days**);
  return increments availability; fine = days late × fine-per-day
  (librarian-configurable in #10). A book with unreturned loans cannot
  be removed (#17).
- **Reminders MVP:** dashboard overdue list + member "Overdue" badges
  (#9 spike confirms; email reminders are backlog, #21–24 below).

## Epics

| # | Epic | Pri | Outcome |
|---|------|-----|---------|
| #1 | Foundation & PHP project setup | P0 | Bootstrap/PHP/MySQL skeleton runs from SETUP docs |
| #2 | User accounts & roles | P0 | Members register/login; librarian-only pages protected |
| #3 | Catalogue, members & loans | P0 | Add/search books; issue/return loans with fines |
| #4 | Dashboard & member self-service | P1 | Librarian sees overdue/stock; members see My Loans |
| #5 | Quality, security & MVP release | P0 | Prepared statements, CSRF, checks, v0.1 tag |

## Sprint plan (1-week sprints, ≈13 pts/week assumed)

### Sprint 1 — Foundation + accounts (12 pts)
| # | Story | Pri | Pts |
|---|-------|-----|-----|
| #6 | [TASK] PHP structure, Bootstrap layout & DB config | P1 | 3 |
| #7 | Register Member & Librarian accounts | P0 | 5 |
| #8 | Log in/out with role-based sessions | P0 | 3 |
| #9 | [SPIKE] Due-date reminder options (½ day) | P2 | 1 |

### Sprint 2 — Catalogue & members (13 pts)
| #10 | Complete member profile & loan settings (14d/fine) | P0 | 3 |
| #11 | Add a book to the catalogue | P0 | 5 |
| #12 | Browse, search & filter the catalogue | P0 | 5 |

### Sprint 3 — Borrow & return (14 pts)
| #13 | Issue a loan (borrow a book) | P0 | 5 |
| #20 | Return a book & calculate fine | P0 | 3 |
| #14 | Reset forgotten password | P1 | 3 |
| #16 | Validation, empty states & accessibility | P1 | 3 |

### Sprint 4 — Dashboard & release (16 pts)
| #15 | Librarian dashboard & member My Loans | P1 | 5 |
| #17 | Edit book details & remove a book | P1 | 3 |
| #18 | Export catalogue & loans to CSV | P2 | 3 |
| #19 | [TASK] MVP hardening, security, docs, release | P1 | 5 |

### Backlog (unscheduled)
| #21 | Reserve an unavailable book (hold queue) | P2 | 8 (split candidate) |
| #22 | Dark mode theme | P3 | 5 |
| #23 | Advanced filters & member reading list | P3 | 8 (split candidate) |
| #24 | Loan history & audit trail | P3 | 5 |

Adaptation notes vs the generic draft: borrow/return (core journey)
moved into Sprint 3; #20 promoted from backlog (notifications) to
P0/3pts; #13 re-estimated 3→5 (transaction/availability/due-date);
#17 replaced (Invite, 8) with Edit/remove book (3); sprint total
unchanged: **55 pts**.

## Planning Poker rationale — two largest-risk 5-point stories

1. **#13 Issue a loan — 5 pts.** The risk is not the form, it is the
   invariant *available_copies never goes negative and loan+decrement
   are atomic*. A "2" vote assumes no transaction/race handling; an
   "8" assumes member loan limits and fines at issue time. Team must
   agree the AC scope (transaction, same-book-twice block) or split.
2. **#11 Add a book — 5 pts (reference 5).** Known CRUD shape, but
   ISBN uniqueness, edition duplicates and copies maths drive the
   spread. Agree: duplicate ISBN = reject (MVP), years/copies bounds.

Scale: Fibonacci 1, 2, 3, 5, 8, 13 · >8 = split · `?` = spike (#9).
Points ≠ hours. Sprint capacity ~13/wk was a solo-team assumption;
with **5 members** (see `TEAM_SPRINT_GUIDE.md`) keep Sprint 1 at 12 pts
as calibration, then commit to *measured* velocity from Sprint 2 on.

## Forecast (no history yet — assumptions stated)

MVP = 55 pts. Best 16/wk → **4 sprints** · Likely 13/wk → **5** ·
Worst 8/wk → **7**. Existing milestone dates fall over Christmas/
New Year — expect the low end and/or move Sprint 1's start. Re-forecast
with actual velocity after Sprint 1; never invent historical dates.

## Database & pages

See [`DATABASE_SCHEMA.md`](DATABASE_SCHEMA.md) — users, books, loans,
library_settings (+ SQL DDL sketch) and the Bootstrap page list
(public catalogue, member pages, librarian admin pages).

## Definition of Ready / Done

Ready: clear user+outcome, testable Given/When/Then AC, dependencies
known, priority+owner agreed, Planning-Poker points agreed, fits in
one sprint. Done: AC pass, prepared statements/CSRF checked, reviewed,
merged, docs updated, demoable at Sprint Review (README §6).
