# Team Working Agreement — 5 Members, Scrum Master Guide

Team size: **5** (Scrum Master + 4 developers; the SM also contributes
small stories). Project: Library Management System (issues #1–25,
Sprints 1–4, 55 proposed points). Board:
https://github.com/users/ABK-00/projects/2

**Team (18 Dec 2026):** SM `ABK-00` (Index: BC/ITS/24/016) ·
`dion-codes` (Backend Lead) · `blessingpaintsil35-dev` (Catalogue) ·
`afriyie578119-coder` (Loans) · `Penielboateng22` (Frontend/QA).
Role split by list order — swap in §2 table if strengths differ.
Invitations sent 18 Dec: `dion-codes` is a collaborator (assigned
#6–#8); the other three are **pending invitation acceptance** (write
access) — their issue assignments (#10–#20) apply once accepted.

## 1. Roles (assign names once, rotate reviewer duties)

| Role | Owns | Avoids |
|------|------|--------|
| **Scrum Master (SM)** — board owner | Sprint planning/facilitation, Poker facilitation, daily check-in, grooming the top of To Do (Ready end), removing blockers, demo/retro, keeping Status/WIP truthful, tracking velocity | Assigning points alone, being the only reviewer, hoarding a big story |
| **Backend Lead** | PHP/PDO, database schema, auth/session/security patterns others copy | — |
| **Developer ×3** | Stories end-to-end (PHP + Bootstrap page + JS), PRs | Working off-board (every task = an issue card) |

Every story has **one Lead (GitHub assignee)** and **one Reviewer**
(PR reviewer, never the author). Reviewing is real work: budget it in
the sprint, don't treat it as free.

Suggested story leads by strength (swap names to fit your team):

| Sprint | Story (pts) | Lead | Reviewer |
|--------|-------------|------|----------|
| 1 | #6 PHP/Bootstrap/DB setup (3) | Backend Lead | Frontend-strong dev |
| 1 | #7 Member & Librarian accounts (5) | Backend Lead | SM |
| 1 | #8 Role-based login/sessions (3) | Dev — loans | Backend Lead |
| 1 | #9 [SPIKE] Reminder options (1) | **SM** (small story suits SM) | Backend Lead |
| 2 | #10 Member profile & loan settings (3) | Dev — loans | Frontend dev |
| 2 | #11 Add a book (5) | Dev — catalogue | Backend Lead |
| 2 | #12 Browse/search catalogue (5) | Frontend dev (logic: catalogue dev) | Dev — loans |
| 3 | #13 Issue a loan (5) | Dev — loans | Backend Lead (transaction check) |
| 3 | #20 Return book & fine (3) | Dev — catalogue | Dev — loans |
| 3 | #14 Password reset (3) | Backend Lead | SM |
| 3 | #16 Validation & accessibility (3) | Frontend dev | Any dev (keyboard test) |
| 4 | #15 Dashboard & My Loans (5) | Frontend dev | Backend Lead |
| 4 | #17 Edit/remove book (3) | Dev — catalogue | Dev — loans |
| 4 | #18 CSV exports (3) | Dev — loans | Frontend dev |
| 4 | #19 Hardening & release [TASK] (5) | **SM coordinates**, each member verifies one journey | Whole team |

## 2. Board rules for 5 people (update WIP from the generic 2/2)

Agree these at Sprint 1 planning, then set them on the board:

| Column | WIP limit | Rule |
|--------|-----------|------|
| To Do | — | SM keeps top ~1 sprint refined/ordered (top = Ready: DoR met, Poker-estimated) |
| Ready | ≤ next sprint's committed cards (~6) | Only DoR-complete cards (AC, priority, Poker points, owner) |
| In Progress | **Max 4** (one per developer) | Pull only when a slot frees; swarm blockers before starting |
| Review | **Max 3** | Reviewer checks AC one-by-one; author fixes here, still counts as WIP |
| Done | — | Demoed at Sprint Review; archive old cards weekly |

## 3. GitHub mechanics (do once, then every story)

1. SM invites all members as collaborators (Repo → Settings →
   Collaborators; collect their GitHub usernames first).
2. Assign Lead on the issue (Assignees field on the board follows).
3. Lead branches per story: `git switch -c feat/11-add-book`, commits
   referencing the issue, opens a **PR that closes the issue**
   (`Closes #11`), requests the Reviewer, links the issue to the board.
4. Reviewer reviews against the acceptance criteria checklist on the
   issue (tick boxes only when verified). Merge → SM moves card to Done.
5. Blocked > a few hours: add `blocked` label + comment "need X from Y",
   raise at daily check-in; SM reassigns/helps the same day.

## 4. The week (1-week sprints)

| When | SM does | Team does |
|------|---------|-----------|
| **Mon — Planning (45 min)** | Present sprint goal + ordered To Do queue; run Poker for unestimated top-of-To-Do candidates (see §5); pull cards to In Progress up to WIP 4 as work starts | Confirm point consensus, owners, reviewers; commit only to ~measured capacity |
| **Tue–Thu — Daily (10 min)** | Check board live: WIP counts, stale cards (no movement 2 days), blocked labels; chase reviewers by name | Yesterday / today / blockers. Finish or unblock before starting new cards |
| **Wed/Thu — Refinement (30 min)** | Bring next unrefined stories; Poker them; update estimates/labels/board fields from consensus | Clarify AC, split anything >5 (8 = discuss/split) |
| **Fri — Review (30 min)** | Demo only Done cards; record **velocity = Done points this sprint**; roll unfinished back to Ready/Backlog (points don't count) | Members demo their own work; rotate presenter |
| **Fri — Retro (20 min)** | Capture 1–2 improvements in an issue/docs; update WIP/capacity if agreed | Honest retro: what slowed review/blocked flow? |

## 5. Planning Poker with 5 (and updating this backlog)

The points in the issues are *proposals from a solo draft*. Whole-team
rules: read story+AC → questions → everyone votes simultaneously
(Fibonacci 1,2,3,5,8,13; `?` = spike) → highest/lowest explain →
re-vote → consensus. SM records final points + rationale in the issue,
updates `estimate:*` label and Story Points board field. **Never assign
points for absent members.** Reference anchor: #11 Add a book ≈ 5,
#13 Issue a loan ≈ 5 (re-vote both — if the team lands on 8, split
before committing).

## 6. Capacity & forecast for 5 people

Sprint totals (12/13/14/16) were sized for a solo/small team. For 5
members **keep Sprint 1 at 12 pts as a calibration sprint** (setup +
auth unknowns + learning), measure actual Done velocity, then pull
extra Ready work (e.g. early #10) only if Sprint 1 finishes early.
Re-forecast MVP (55 pts): at a measured 20/wk → 3 sprints; at 13/wk →
5. Never promise dates from unmeasured velocity, and never convert
points to hours.

## 7. Evidence to capture as you go (per README §8)

Move cards in real time (activity timestamps are your dates — never
backdate); keep ≥5 Done items with start/finish visibility; screenshot
the board mid-sprint for WIP evidence; demo notes in Sprint Review.
