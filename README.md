# Agile Methodology — Team Project Workspace

This repository is the team's workspace for backlog planning, Scrum tracking, estimation and delivery evidence.

> **Project status:** Project scope and requirements are not yet finalised. Do not create fictional user stories, owners, priorities or estimates. Populate the backlog after the team agrees on the project.
>
> **Starter board prepared (14 Dec 2026, at repo owner's request):** a *proposed draft* generic web/SaaS backlog now exists as GitHub issues/labels/milestones (Sprints 1–4, 1-week) with the board columns, WIP limits, fields and Planning Poker process documented in [`docs/PRODUCT_BACKLOG.md`](docs/PRODUCT_BACKLOG.md) and [`docs/BOARD_SETUP.md`](docs/BOARD_SETUP.md). All draft stories/priorities/estimates are labelled `draft` and must be validated in refinement/Planning Poker before becoming agreed scope. Create the Project board itself with `scripts/setup-project.ps1` after granting the `project` scope (see BOARD_SETUP §5).
>
> **Domain chosen (15 Dec 2026): Library Management System** (HTML/Bootstrap 5, PHP+PDO, JavaScript, MySQL). All 24 issues, sprint milestones and Project #2 fields were adapted to catalogue/members/borrow-return-with-fines (55 pts: 12/13/14/16); schema and page list in [`docs/DATABASE_SCHEMA.md`](docs/DATABASE_SCHEMA.md). Live board: https://github.com/users/ABK-00/projects/2

## 1. Start here

1. Agree on the project problem, target users and MVP scope.
2. Create a GitHub Project board named **Team Product Backlog** and link this repository.
3. Add the board columns/statuses described below.
4. Create one issue per user story using the **User Story** issue template.
5. Refine stories with the whole team before assigning estimates.
6. Assign priority and owner only after the team agrees.
7. Estimate story points using Planning Poker; record the team's final consensus in each issue.
8. Move selected stories to the top of To Do (Ready) only when they meet the Definition of Ready, and pull to In Progress only with a free WIP slot.

## 2. Recommended board columns

Use a Board view grouped by the **Status** field. **This team's board uses 4 columns (simplified 18 Dec 2026 for clearer visualisation):**

| Status | Purpose | WIP guidance |
|---|---|---|
| To Do | All not-started work, ordered by priority (top = refined/Ready) | No limit |
| In Progress | Work actively being developed | **Maximum 4 cards** (one per developer) |
| Review | Work awaiting review or verification | **Maximum 3 cards** |
| Done | Meets acceptance criteria and Definition of Done | No limit |

WIP limits are team policies. Check In Progress and Review counts during daily check-ins. Do not pull more work into a full column. If blocked, make the blocker visible and help finish existing work before starting another item.

## 3. Recommended Project fields

Create these fields in GitHub Projects:

- **Status** — single select: To Do, In Progress, Review, Done (To Do = ordered backlog; top cards are Definition-of-Ready refined).
- **Priority** — single select: P0 (Critical), P1 (High), P2 (Medium), P3 (Low).
- **Story Points** — number; use the team's agreed Planning Poker scale.
- **Iteration** — iteration field if working in time-boxed sprints.
- **Owner** — use the built-in Assignees field on each issue.
- **Labels** — use labels for feature area, bug, research, documentation and blocked work.

Priority is business value/urgency; story points are relative effort, complexity and uncertainty.

## 4. Planning Poker

Use a consistent scale agreed by the team, for example: **1, 2, 3, 5, 8, 13**.

For each story:
1. Read the story and acceptance criteria together.
2. Clarify questions and dependencies.
3. Each participant privately chooses a point value.
4. Reveal estimates at the same time.
5. Discuss the highest and lowest estimates.
6. Vote again until the team reaches consensus.
7. Record the agreed points and assumptions in the issue.

If a story is too large or unclear to estimate, split it or refine it first. Do not assign estimates on behalf of absent team members.

## 5. Definition of Ready

A story is ready for a sprint when:
- The user and desired outcome are clear.
- Acceptance criteria are specific and testable.
- Dependencies and major questions are identified.
- The team understands the work.
- Priority is agreed.
- Story points are agreed by the team.
- The story is small enough to complete within the sprint.

## 6. Definition of Done

A story is Done only when:
- The implementation meets every acceptance criterion.
- Relevant tests have passed.
- The work has been reviewed by another team member.
- Changes are integrated into the agreed target branch.
- Documentation is updated where necessary.
- The feature is demonstrable.

## 7. Scrum routine

- **Sprint Planning:** Agree on a sprint goal and select Ready stories.
- **Daily Scrum:** Briefly share progress, next steps and blockers.
- **Backlog Refinement:** Clarify upcoming stories and prepare them for estimation.
- **Sprint Review:** Demonstrate completed work and gather feedback.
- **Retrospective:** Agree on one or two improvements for the next sprint.

## 8. Assignment 2 evidence to collect

- Backlog with user stories and acceptance criteria.
- Final Planning Poker estimates and rationale for the two largest stories.
- Best-case, likely-case and worst-case release forecast with stated velocity assumptions.
- Screenshots showing the WIP policy and real board movement over at least one week.
- At least five completed work items with actual start and finish dates.
- Lead time and cycle time calculations.
- One-page analysis of workflow, bottleneck and improvement.

Record actual dates as work happens. Do not invent historical activity or measurements.

## 9. Assignment 3 evidence to collect

- Repository URL and deployed project URL.
- Each member's own branch and commits.
- Pull requests and review/integration evidence.
- README with every team member's name and index number in an ordered list.
- Evidence that each member's contribution is included in the deployed application.

## 10. User story template

Use the issue template in `.github/ISSUE_TEMPLATE/user-story.yml` for each agreed story.

## Release checklist (#19)

- [ ] Fresh-clone test: clone → set `.env` → `mysql -u root < sql/schema.sql` → optional `sql/seed-books.sql` → site loads
- [ ] Journey test as librarian: login → dashboard → add book → issue loan → return (fine) → overdue shows → exports download
- [ ] Journey test as member: register → login → profile → My Loans → catalogue search/filter
- [ ] Security spot-check: prepared statements only, CSRF on all POST forms, no secrets in repo (`.env` ignored)
- [ ] Production deploy: copy app + import schema on host, set production `.env`, smoke-test the 5 journeys above
- [ ] Tag release from the deployed build: `git tag v0.1 && git push origin v0.1`
- [ ] Fill in deployed URL above + team index numbers (Assignment 3)
