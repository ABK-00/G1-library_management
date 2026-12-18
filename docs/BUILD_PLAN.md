# Build Plan — Library System: Timeline, Daily Scrum & Task Sharing

Team codes: **M1 = You (Scrum Master + developer, @ABK-00, Index:
BC/ITS/24/016)** · M2 = @dion-codes (Backend Lead, PHP/MySQL) ·
M3 = @blessingpaintsil35-dev (Catalogue) · M4 = @afriyie578119-coder
(Loans) · M5 = @Penielboateng22 (Frontend/QA, Bootstrap/JS).
Guardrail: **SM codes ~50–60% of capacity, never owns the
critical-path story alone, and reviews ≤2 PRs at a time.**
Assignments: M2 #6/#7/#8 · M3 #11/#17/#20 · M4 #10/#13/#18 ·
M5 #12/#15/#16 · M1 #9/#14/#19/#25 (others apply once invitations
are accepted — see TEAM_SPRINT_GUIDE.md).

Board: https://github.com/users/ABK-00/projects/2 ·
Stories #6–#20 each carry a *Build checklist (member/day)* section.
Stack: Bootstrap 5 + HTML/CSS, PHP/PDO, JS, MySQL (see DATABASE_SCHEMA.md).

## Phase 0 — Planning & requirements (2 days, before Sprint 1) → issue #25

| Day | Who | Work | Acceptance criteria |
|-----|-----|------|---------------------|
| Day 0a | M1 (SM) runs workshop | Interview librarian/users: who logs in, loan period, fine/day, max books/member, book fields (ISBN? copies?), overdue handling | Answers recorded in #25 comments; assumptions list agreed |
| Day 0a | All | Scope walk-through of #1–#24: Must (MVP) vs Backlog (#21–24); confirm Sprint 1–4 goals | Scope sign-off comment on #25; no story >5 pts unpacked |
| Day 0b | M2 | Finalise schema from DATABASE_SCHEMA.md (tables, FKs, checks) | Schema imported on one machine by another member |
| Day 0b | M5 | Page list + low-fi Bootstrap wireframes (catalogue, login, admin books/loans, dashboard) | #25 links screenshots/sketches; page list matches schema |
| Day 0b | All | **Planning Poker #6–#13** with anchors (#11 Add book = 5, #13 Issue loan = 5) | Consensus points + rationale recorded on each issue; estimates/labels/board updated |

Exit: #25 Done only when loan rules, roles, schema and page list are
written down — Sprint 1 must not start on guessed fine/loan rules.

## Week 1 — Increment 1: Foundation, accounts, dashboard shell (Sprint 1, 12 pts)

| Day | M1 SM+Dev | M2 Backend | M3 Catalogue | M4 Loans | M5 Frontend/QA |
|-----|-----------|------------|--------------|----------|----------------|
| Mon | Kickoff standup+board; repo structure, `.env.example`, PDO config (#6) | Import schema; seed librarian + test users | Sample catalogue data (10 books CSV/SQL) | Auth flow sketch; test-user list | Bootstrap 5 layout: header/nav/footer, **admin dashboard shell** (empty widgets) |
| Tue | Pair M2 on sessions; start #8 session helper | #7 register backend (`password_hash`, duplicate-email check) | Book seed import into DB | CSRF token + flash-message helpers | Login/register Bootstrap forms + JS validation |
| Wed | #9 spike (2h max): dashboard-alerts vs email decision; then role guards with M2 | Role-guard check on admin pages; fix dup/wrong-password paths | Catalogue page reads books from DB (read-only list) | Test: wrong password, duplicate email, member→admin URL denied | Role-based menus (librarian vs member nav) |
| Thu | Integration + PR reviews (≤2); board hygiene | Review M1/M4 code; prepared-statement spot checks | Availability badge from copies data | Acceptance-test #7/#8 vs AC boxes | Labels/focus on auth forms; empty-catalogue state polishing |
| Fri | **Review: demo Increment 1**; retro; Poker Week 2 | Demo seed/setup | Demo catalogue list | Demo guards | Demo walkthrough as member + librarian |

**Increment 1 exit AC:** clean-clone setup works; librarian seeded;
member can register/login/log out; member blocked from admin URLs;
catalogue lists seeded books; dashboard shell renders both layouts.

## Week 2 — Increment 2: Members, settings, catalogue CRUD+search (13 pts)

| Day | M1 | M2 | M3 | M4 | M5 |
|-----|----|----|----|----|----|
| Mon | Review #10 backend; plan Poker #13/#20 anchors | Settings queries (loan_days, fine_per_day) | Define book form fields + ISBN rules | **#10 member profile + librarian settings page** | Profile/settings Bootstrap forms |
| Tue | Start #12 search backend (prepared LIKE queries) | Review ISBN uniqueness logic | **#11 Add book backend** (available=total) | Profile save flow | Add-book form + inline errors |
| Wed | Finish search (title/author/ISBN) | Review #11/#12 SQL | Finish #11; duplicate-ISBN message | Seed test members; test settings change effect | Catalogue table/cards + availability badges |
| Thu | Integration; PR reviews | Pagination SQL review | Empty states (no results) | Start #16 validation on profile/settings | JS search/filter submit, category filter, pagination UI |
| Fri | **Review Increment 2**; retro; Poker Week 3 | Demo | Demo add-book incl. duplicate ISBN rejection | Demo settings (change loan days) | Demo search as member |

**Exit AC:** librarian adds book (dup ISBN rejected); anyone searches/
filters by category with pagination; member profile persists; loan
settings saved and readable by later loan code.

## Week 3 — Increment 3: Borrow / return / fine — the core journey (14 pts)

| Day | M1 | M2 | M3 | M4 | M5 |
|-----|----|----|----|----|----|
| Mon | Pair M4 (transaction review/test plan) | Review transaction design | Unavailable-book logic on catalogue | **#13 Issue loan**: transaction insert+decrement, due date | Issue-loan page/modal, member picker |
| Tue | Test plan: decrement, double-borrow, unavailable | Fine-calculation cases review | Start **#20 return** backend | Finish #13; same-book-twice block | Return confirmation UI |
| Wed | **#14 password reset** (token link, expiry) | Overdue-case tests (late, on-time) | Finish #20: increment once, fine stored | Overdue query (`due_at < today AND returned_at IS NULL`) | Reset-password forms |
| Thu | Security sweep with M2: prepared stmts, CSRF on loan POSTs | Audit all queries | Fix edge cases from Tue/Wed tests | Fix edge cases; idempotent return | **#16 validation/a11y sweep** all forms, keyboard test |
| Fri | **Review Increment 3: borrow → deadline passes → return → fine** | | | | Retro; Poker Week 4 |

**Exit AC:** borrow decrements & sets due date; unavailable blocked
server-side; return restores once, fine = days-late × rate; reset link
single-use; forms pass keyboard/validation checks.

## Week 4 — Increment 4: Dashboard, export, hardening, deployment (16 pts)

| Day | M1 | M2 | M3 | M4 | M5 |
|-----|----|----|----|----|----|
| Mon | Dashboard count queries help; review | Overdue list query | Recent-loans widget data | Member **My Loans** list + due badges | **#15 Librarian dashboard** (Bootstrap cards/chart) |
| Tue | Start **#18 CSV** backend | Removal guard review | **#17 Edit/remove book** (block if on loan) | My Loans finish | Dashboard finish + empty-library state |
| Wed | Catalogue CSV (headers/escaping); deploy checklist draft | Test edit-below-on-loan block | Edit form tests | Loans CSV (member/book/dates/fine) | Export buttons + responsive polish |
| Thu | **#19 coordination**: prod env, DB import, seed librarian+demo data | Production DB import; backups | Test journey: add→borrow→edit blocked | Test journey: overdue→return→fine | Test journey: search→logout; final UI pass |
| Fri | **Deploy v0.1** (hosting/cPanel or packaged XAMPP), smoke-test 5 journeys, tag release, final demo | | | | |

**Exit AC (release):** dashboard/My Loans counts match DB; edit/remove
guards hold; CSVs download correctly; no plain SQL interpolation or
missing CSRF found in audit; production smoke test passes: register →
login → add book → search → borrow → (simulate overdue) → return/fine
→ dashboard → export. Tag `v0.1` from the deployed build.
**Week 5 = buffer** (only if velocity/defects demand): fixes, redeploy,
report screenshots — do not invent extra scope in Week 4.

## Daily Scrum (standup) — exact SM checklist, 10 minutes, same time daily

**SM before (2 min, board walk right→left):** Done untouched? Review
cards older than 1 day (chase named reviewer)? In Progress > 4 (stop
starts)? Any `blocked` label without a comment? Any card assigned to
nobody?

**During (8 min, standing, walk the board right→left, not person-by-person):**
each card's owner answers in ≤90 seconds:
1. Yesterday: which card (#) moved and what is demonstrable?
2. Today: which card (#) will I move next, and when will it hit Review?
3. Blockers: what/who do I need, by when?

**SM during:** listen only — note blockers/decisions, park detail
discussions for after ("parking lot": you + needed people, max 15 min,
straight after standup). Enforce: one card per developer in progress.

**SM after (5 min, same morning):** move cards to match reality;
add `blocked` + comment or unblock; message absent reviewers; write
decisions/blocker outcomes as issue comments; if a card sat 2 days
without movement, pair/reassign help that day; post today's demo-ready
target in standup notes. **No standup conversation changes scope or
points** — that happens at refinement/Poker, recorded on the issue.

Friday variant: standup becomes Review — demo Done cards only, then
retro (one improvement, owned, by next sprint).

## SM coding balance (you also build)

- Max **1 coding story** in progress for M1; prefer reviewable slices
  (#14 reset, #12 search backend, #18 export) over owning #13 alone —
  pair/review the critical loan transaction instead.
- Cap reviews at 2 open PRs; review within 1 working day or hand over.
- SM tasks expire visibly: board grooming/planning in the morning,
  coding blocks after standup.
- If SM coding slips a day, that's acceptable — a slipped board is not.

## How it shows on the board

Board view grouped by **Status** (**To Do → In
Progress → Review → Done**, simplified 18 Dec — top of To Do =
refined/Ready) with WIP In Progress 4 / Review 3; Table view filtered by
**Sprint + Assignees** is your timeline/checklist view — sort by Sprint,
then Assignee, and each card shows Priority, Story Points, labels and
its *Build checklist (member/day)* in the issue body. Milestones
Sprint 1–4 show % complete; velocity = Story Points reaching Done per
sprint (story cards only — checklist items are steps, not points).
