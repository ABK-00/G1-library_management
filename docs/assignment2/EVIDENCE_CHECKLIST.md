# Assignment 2 — Evidence Checklist & Run Instructions

**Status at 18 Dec 2026:** backlog/forecast/tracker ready; board has
23 cards in To Do, #6 In Progress, #25 in Review (moved/logged 19 Dec 2026), **no completed items yet,
no coding done yet** (confirmed by SM). The one-week board run and
≥5 completions must happen for real now — nothing in the PDF evidence
is backdated or invented. Say in the submission *actual* run dates
you worked.

**Team:** SM `ABK-00` — Index **BC/ITS/24/016** (stamped on every PDF
page) · `dion-codes` · `blessingpaintsil35-dev` ·
`afriyie578119-coder` · `Penielboateng22`. Collaborator invitations
(write) sent 18 Dec: `dion-codes` accepted/assigned #6–#8; other three
pending acceptance — assignments apply on acceptance.
**Run week (Week 1 / Sprint 1): Mon 21 – Fri 25 Dec 2026** (milestones
re-dated: S1 due 25 Dec, S2 1 Jan, S3 8 Jan, S4/MVP 15 Jan; 25 Dec &
1 Jan are holidays — velocity toward Worst case, log only real work
days, demo on last working day if off).

## 1. Refine + estimate (Planning Poker record)

- Run Phase 0 (#25): confirm loan rules, then Poker **all 5 members vote**
  on Sprint 1–2 stories (anchors: #11 Add book = 5, #13 Issue loan = 5).
  Record consensus + rationale in each issue; SM updates `estimate:*`
  labels + board Story Points. Absent members are never estimated for.
- **Two largest MVP estimates = 5 pts: #13 Issue a loan, #11 Add a book**
  (tied largest; backlog 8-pt items #21/#23 are split candidates and
  excluded from MVP). Rationale (also in PDF §2):
  - *#13 Issue a loan (5):* risk is the invariant, not the form —
    loan row + availability decrement must be atomic (transaction,
    `WHERE available_copies > 0`, rowCount check), due date from
    settings, same-book-twice blocked. Votes of 2 assume no transaction;
    8 assumes loan-limits/fines at issue. If team votes 8 → split
    "issue loan" / "loan limits & edge cases" before committing.
  - *#11 Add a book (5):* known CRUD shape, but ISBN uniqueness,
    duplicate-edition handling and total/available copies maths drive
    disagreement. Agreed MVP scope: duplicate ISBN rejected, copies ≥1,
    librarian-only. An 8 means copy-level barcodes — a split, not MVP.
- Every story already has Given/When/Then AC + build checklist on the
  card; update AC wording if Poker discussion changes scope.

## 2. Release forecast (55 pts = Sprints 1–4 stories #6–#20)

Velocity = story points reaching **Done** per 1-week sprint (measured,
never assumed after Sprint 1). Scenarios until measured:

| Scenario | Velocity assumption | Sprints needed | Capacity |
|----------|--------------------:|---------------:|---------:|
| Best | 20 pts/week | ⌈55/20⌉ = **3** | 60 |
| Likely | 15 pts/week | ⌈55/15⌉ = **4** | 60 |
| Worst | 10 pts/week | ⌈55/10⌉ = **6** | 60 |

Assumptions: (A1) 5 part-time student members, 1-week Mon–Fri sprints,
daily standup; (A2) Done requires peer review (Review time inside
cycle time); (A3) scope frozen at 55 pts (#25 planning + epics +
backlog #21–24 excluded — any addition re-forecasts); (A4) estimates
are Poker consensus values after Phase 0 re-vote; (A5) no history yet —
Sprint 1 (12 pts) is the calibration sprint, re-forecast after it;
(A6) holiday weeks (Christmas/New Year if scheduled then) pull toward
Worst; (A7) points are relative — never converted to hours. Calendar
dates are only illustrative counts of consecutive sprint weeks.

## 3. One-week WIP-limited run + screenshots

Pick **one real week** (e.g. Mon–Fri of your Sprint 1; update milestone
dates to match — do not reuse stale Dec/Jan dates if you start later).
Board: https://github.com/users/ABK-00/projects/2 — Status columns
To Do → In Progress → Review → Done (simplified 18 Dec: To Do merged Product Backlog+Ready; top of To Do = Ready).

1. **Set WIP limits in the UI** (API can't): Board view → `…` view
   settings → column limits **In Progress = 4, Review = 3**.
2. **Screenshot 1 (Mon):** board just after planning — ordered To Do queue,
   WIP limit visible if column set.
3. **Screenshot 2 (mid-week):** cards in In Progress/Review; screenshot
   must show the limit + counts (GitHub warns when over limit).
4. **Screenshot 3 (Fri):** cards in Done = movement evidence.
5. **Every screenshot page in the PDF carries a header band:**
   `GitHub: ABK-00 · Index No.: BC/ITS/24/016 · Library Management System`
   (already stamped on every page of the generated PDF). Also keep your
   GitHub avatar/username visible in the browser screenshot itself
   where possible.
6. **Log dates same day** in `docs/flow-log.csv` whenever a card moves:
   `ready_date` (→Ready), `inprogress_date` (→In Progress),
   `review_date` (→Review), `done_date` (→Done). Then:
   `node scripts/flow-report.mjs` → `docs/flow-report.md` + `.svg` chart.

## 4. Cycle / lead definitions (use exactly these in the analysis)

- **Cycle time** = `done_date − inprogress_date` (started → finished).
- **Lead time** = `done_date − ready_date` (committed from To Do → finished;
  `ready_date` in flow-log.csv = date the card was committed/pulled for the
  sprint). If not logged, script falls back to issue `created_at` and
  labels it "Created" — prefer logging the commit date properly.
- Calendar days, per completed item; report average cycle + average
  lead over the ≥5 Done items, plus the bar chart (`flow-chart.svg`).
- Small n warning: with 5 items an average is indicative only — say so.

## 5. One-page analysis (finalise AFTER the run, from your chart)

Structure (one page in the PDF): (a) what the numbers say — avg
cycle vs lead gap = waiting time in Ready/Review queues; which items
were longest and why (check dates/comments); (b) bottleneck = the
column where cards actually waited (usually Review/Testing if
reviewer capacity < 4 devs, or In Progress if loans transaction work
stalls) — cite counts/dates, not opinion; (c) **one change** only,
measurable next sprint (e.g. "review rota: reviewer named at planning,
24h review SLA" or "pair on #13-class transactions"); (d) re-forecast
with measured velocity. Delete the draft hypothesis in the PDF —
replace with your observed data.
