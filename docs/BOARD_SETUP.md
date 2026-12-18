# GitHub Projects Board Setup — Team Product Backlog

Board name (per README §1): **Team Product Backlog**, owned by `ABK-00`,
linked to `ABK-00/G1-library_management` — live at
https://github.com/users/ABK-00/projects/2 (created 14 Dec 2026; all 25
draft issues added with Priority/Story Points/Sprint set from labels, all
in *To Do* since 18 Dec). Issues/labels/milestones remain the source of
truth; the Project board mirrors them. Reproducible setup:
`scripts/setup-project.ps1` (see §5 — needs the `project` OAuth scope).

## 1. Columns = Status field (Board view grouped by Status)

Use exactly the statuses in README §2/§3:

| Column (Status) | Purpose | WIP limit | Pull rule |
|-----------------|---------|-----------|-----------|
| **To Do** | All not-started stories, **ordered by priority** (top = refined & Ready: Definition of Ready met, Poker-estimated). Merged Product Backlog + Ready on 18 Dec for clarity | No limit (keep top ~1 sprint groomed/refined at the top) | Pull to In Progress only when the Sprint goal needs it **and** In Progress has a free WIP slot |
| **In Progress** | Actively being built | **Max 4 cards** (5-person team: one per developer; was 2 in the generic solo draft) | Do not start a 5th card — help finish/block-unstick first |
| **Review** | PR up / being verified against acceptance criteria | **Max 3 cards** | Returning to In Progress for fixes is normal; still counts |
| **Done** | Acceptance criteria + Definition of Done met, demoable | No limit (archive weekly to keep the board readable) | — |

Status options on a default GitHub Project are `Todo / In Progress / Done`.
On this board they were set to the **four above** via the GraphQL
`updateProjectV2Field` mutation (option ids preserved, so card values
survived the renames: Product Backlog→To Do, Review/Testing→Review,
Ready removed and its card moved to To Do). `setup-project.ps1` does the
same preserving-id update; manual fallback: project → `...` on the
Status field → edit options.

### Why these WIP limits?

- WIP limits expose bottlenecks: a full *Review* column means
  "review is the constraint", not "start more coding".
- For this **5-person team** (see `TEAM_SPRINT_GUIDE.md`): **In Progress
  max 4, Review max 3** — confirm at Sprint 1 planning and set on the
  board view. (Solo draft used 1–2 / 2.) The rule matters more than the
  number: *never exceed the column limit; finish before starting.*
- Blocked? Don't hide it: add the `blocked` label + a comment saying what
  you need, and swarm on the blocker instead of starting new work.

## 2. Fields (README §3 + this backlog)

| Field | Type | Values / use |
|-------|------|--------------|
| Status | Single select | To Do · In Progress · Review · Done |
| Priority | Single select | P0 Critical · P1 High · P2 Medium · P3 Low (MoSCoW-equivalent urgency) |
| Story Points | Number | Planning Poker Fibonacci: 1, 2, 3, 5, 8, 13 (never 4, 6, 7…) |
| Sprint | Single select | Sprint 1 · Sprint 2 · Sprint 3 · Sprint 4 · Backlog (or use a native Iteration field if you prefer dates in the UI) |
| Assignees | Built-in | Story Lead per BUILD_PLAN.md (`@ABK-00` SM, `@dion-codes`, `@blessingpaintsil35-dev`, `@afriyie578119-coder`, `@Penielboateng22` once invites accepted) |
| Labels | Built-in | `priority:P0`…`estimate:5`, `area:*`, `epic/story/task/spike`, `draft`, `blocked` (labels mirror the fields so the backlog is usable even before the Project exists) |

Priority ≠ points: priority is *value/urgency*, points are *relative
effort/complexity/uncertainty*. A P0 can be 2 pts; a P3 can be 8 pts.

## 3. Views to track progress

1. **Board** (grouped by Status) — daily flow + WIP limits. Set the column
   WIP limits in the view's `...` menu (GitHub shows a warning over limit;
   it does not hard-block — the team policy does).
2. **Table** (grouped/filterable by Sprint & Priority) — sprint planning:
   sum Story Points per sprint, check capacity ≈13 before committing.
3. **Roadmap/Timeline** (by Sprint/Iteration dates + milestones) — release
   forecast; re-plan when actual velocity replaces assumptions.
4. **Sprint rule of thumb:** pull into In Progress only what fits
   the sprint goal *and* measured velocity (from the ordered top of
   To Do). Unfinished work rolls back to To Do — never quietly inflate
   points mid-sprint.

## 4. Automations (Project → Workflows, built-ins)

- Item closed → Status = Done
- Pull request opened (linked issue) → Status = Review
- Pull request merged → Status = Done
- Issue assigned → optionally Status = In Progress (only if the team
  wants it — assignment alone isn't "started" under strict WIP)

## 5. One-time creation (needs your interactive auth)

The `project` scope grant *must* be done interactively by the account
owner (browser device flow), once:

```powershell
gh auth refresh -s project -s read:project --hostname github.com
Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass   # if script loading is disabled
.\scripts\setup-project.ps1     # creates board + fields + 4 Status options (To Do/In Progress/Review/Done), links repo, adds all issues, sets Priority/Points/Sprint
```

Done for this board on 14 Dec 2026 (Project #2, 25 cards; repo renamed
to `ABK-00/G1-library_management`, columns simplified to 4 on 18 Dec).
Remaining UI steps: open the Board view, group by Status, set WIP limits
In Progress 4 / Review 3, add the §4 workflows, and pull *Sprint 1*
stories from the top of To Do (refined/Ready ones first) into
In Progress. Everything is also trackable via **Issues**
(acceptance criteria), **Labels** (priority/estimate/area), **Milestones**
(Sprint 1–4 + MVP v0.1), and `docs/PRODUCT_BACKLOG.md`.

## 6. Weekly routine (1-week sprints)

| Day | Event | Board action |
|-----|-------|--------------|
| Mon | Sprint Planning (30 min) | Agree goal; pull ≤13 pts from top of To Do → In Progress as WIP slots allow |
| Daily | 10-min check-in | WIP counts, blockers (`blocked` label), unstick before starting |
| Wed/Thu | Refinement + Planning Poker | Refine/order top of To Do (mark Ready when DoR met); vote, record consensus + rationale in issue |
| Fri | Sprint Review + Retro | Demo Done items; move unfinished back; record actual velocity (pts completed) |
