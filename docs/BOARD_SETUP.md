# GitHub Projects Board Setup — Team Product Backlog

Board name (per README §1): **Team Product Backlog**, owned by `ABK-00`,
linked to this repository. Issues/labels/milestones are the source of
truth today; the Project board mirrors them. One-time setup:
`scripts/setup-project.ps1` (see §5 — needs the `project` OAuth scope).

## 1. Columns = Status field (Board view grouped by Status)

Use exactly the statuses in README §2/§3:

| Column (Status) | Purpose | WIP limit | Pull rule |
|-----------------|---------|-----------|-----------|
| **Product Backlog** | All ideas & unrefined stories, ordered by priority | No limit (but keep the top ~2 sprints groomed) | Refinement moves items right, never the reverse silently |
| **Ready** | Definition of Ready met; selected/available for a sprint | Keep ≈ next sprint's worth (e.g. ≤6 cards for a 1-week sprint at ~13 pts) | Pull only when the Sprint goal needs it, or In Progress has a free slot |
| **In Progress** | Actively being built | **Max 2 cards total** | Do not start a 3rd card — help finish/block-unstick first |
| **Review / Testing** | PR up / being verified against acceptance criteria | **Max 2 cards total** | Returning to In Progress for fixes is normal; still counts |
| **Done** | Acceptance criteria + Definition of Done met, demoable | No limit (archive weekly to keep the board readable) | — |

Status options on a default GitHub Project are `Todo / In Progress / Done`.
Rename/add options to the five above: project → `...` on the Status field
→ edit options (or let `setup-project.ps1` attempt it via GraphQL and
finish manually — field-option editing via API is limited).

### Why these WIP limits?

- WIP limits expose bottlenecks: a full *Review / Testing* column means
  "review is the constraint", not "start more coding".
- README's team policy is **2 / 2**. If you are the only developer, use
  **1–2 in In Progress, 2 in Review** — the rule matters more than the
  number: *never exceed the column limit; finish before starting.*
- Blocked? Don't hide it: add the `blocked` label + a comment saying what
  you need, and swarm on the blocker instead of starting new work.

## 2. Fields (README §3 + this backlog)

| Field | Type | Values / use |
|-------|------|--------------|
| Status | Single select | Product Backlog · Ready · In Progress · Review / Testing · Done |
| Priority | Single select | P0 Critical · P1 High · P2 Medium · P3 Low (MoSCoW-equivalent urgency) |
| Story Points | Number | Planning Poker Fibonacci: 1, 2, 3, 5, 8, 13 (never 4, 6, 7…) |
| Sprint | Single select | Sprint 1 · Sprint 2 · Sprint 3 · Sprint 4 · Backlog (or use a native Iteration field if you prefer dates in the UI) |
| Assignees | Built-in | Owner — `@ABK-00` until real teammates join |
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
4. **Sprint rule of thumb:** pull into Ready/In Progress only what fits
   the sprint goal *and* measured velocity. Unfinished work rolls back to
   Product Backlog/Ready — never quietly inflate points mid-sprint.

## 4. Automations (Project → Workflows, built-ins)

- Item closed → Status = Done
- Pull request opened (linked issue) → Status = Review / Testing
- Pull request merged → Status = Done
- Issue assigned → optionally Status = In Progress (only if the team
  wants it — assignment alone isn't "started" under strict WIP)

## 5. One-time creation (needs your interactive auth)

Your current `gh` token lacks the `project` scope, and that grant *must*
be done interactively by you (browser device flow):

```powershell
gh auth refresh -s project -s read:project --hostname github.com
.\scripts\setup-project.ps1     # creates board + fields, links repo, adds all issues, sets Priority/Points/Sprint from labels
```

Then in the UI: set the five Status options (§1), open the Board view,
group by Status, set WIP limits 2/2, and drag *Sprint 1* stories from
Product Backlog → Ready as they meet Definition of Ready.

Until then everything is already trackable here: **Issues** (stories with
acceptance criteria), **Labels** (priority/estimate/area), **Milestones**
(Sprint 1–4 + MVP v0.1), and `docs/PRODUCT_BACKLOG.md`.

## 6. Weekly routine (1-week sprints)

| Day | Event | Board action |
|-----|-------|--------------|
| Mon | Sprint Planning (30 min) | Agree goal; move ≤13 pts Ready → In Progress as capacity allows |
| Daily | 10-min check-in | WIP counts, blockers (`blocked` label), unstick before starting |
| Wed/Thu | Refinement + Planning Poker | Top of Product Backlog → Ready; vote, record consensus + rationale in issue |
| Fri | Sprint Review + Retro | Demo Done items; move unfinished back; record actual velocity (pts completed) |
