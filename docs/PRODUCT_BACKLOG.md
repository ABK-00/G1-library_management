# Product Backlog — Generic Web/SaaS Starter (Draft for Refinement)

> **Status: PROPOSED DRAFT (14 Dec 2026), created at the repo owner's request.**
> The product scope is not finalised yet (see README). Every story, priority,
> point estimate and owner below is a *starting proposal* to be validated,
> changed or deleted in backlog refinement and a real Planning Poker session.
> Nothing here is agreed scope until the team confirms it. Owner for all
> items initially: `@ABK-00` (performed remotely as assignee on GitHub).

## How to read this backlog

- Format follows `.github/ISSUE_TEMPLATE/user-story.yml`:
  *As a … I want … so that …* + testable Given/When/Then acceptance criteria.
- **Priority** (business value/urgency, per README §3): `P0` Critical,
  `P1` High, `P2` Medium, `P3` Low.
- **Story points** (relative effort/complexity/uncertainty): Fibonacci
  `1, 2, 3, 5, 8, 13`. Points are **proposed** Planning Poker starting
  points — re-vote with the whole team and record the consensus in each
  issue. >8 means *split the story*, do not just estimate bigger.
- **Sprints:** 1 week (owner's choice). Target capacity ≈13 pts/week for a
  solo/small team until real velocity is measured — treat as a planning
  assumption, not a commitment.

## Epics

| # | Epic | Priority | Outcome |
|---|------|----------|---------|
| E1 | Foundation & developer setup | P0 | Repo, environments, CI skeleton, branching — work can start safely |
| E2 | Authentication & user accounts | P0 | Users can sign up, log in, stay signed in, recover access |
| E3 | Core workspace & main records | P0 | The main CRUD journey works end-to-end |
| E4 | Dashboard, sharing & notifications | P1 | Users see value at a glance and can collaborate |
| E5 | Quality, security & MVP release | P0 | Tested, documented, releasable MVP |

## Sprint-ready draft stories (proposed)

### Sprint 1 — Foundation + access (12 pts)

| Story | Pri | Pts | Owner | Depends on |
|-------|-----|-----|-------|------------|
| [TASK] Set up repo structure, env config & CI skeleton | P1 | 3 | @ABK-00 | — |
| Sign up with email & password | P0 | 5 | @ABK-00 | foundation |
| Log in / log out with a secure persistent session | P0 | 3 | @ABK-00 | sign up |
| [SPIKE] Evaluate notification approach for later sprints | P2 | 1 | @ABK-00 | — (time-box ½ day) |

### Sprint 2 — Core journey (13 pts)

| Story | Pri | Pts | Owner | Depends on |
|-------|-----|-----|-------|------------|
| Set up workspace/profile after sign-up | P0 | 3 | @ABK-00 | log in |
| Create a main record (core entity) | P0 | 5 | @ABK-00 | workspace |
| List & search main records (pagination) | P0 | 5 | @ABK-00 | create |

### Sprint 3 — Manage + overview (14 pts)

| Story | Pri | Pts | Owner | Depends on |
|-------|-----|-----|-------|------------|
| Edit & delete own records (with confirmation) | P0 | 3 | @ABK-00 | create |
| Reset forgotten password by email | P1 | 3 | @ABK-00 | sign up |
| Dashboard: counts & recent activity | P1 | 5 | @ABK-00 | list/search |
| Validation, empty states & accessibility basics | P1 | 3 | @ABK-00 | create, list |

### Sprint 4 — Collaborate + release (16 pts)

| Story | Pri | Pts | Owner | Depends on |
|-------|-----|-----|-------|------------|
| Invite a teammate & share a workspace | P1 | 8 | @ABK-00 | workspace, reset* |
| Export my data (download) | P2 | 3 | @ABK-00 | list/search |
| [TASK] MVP hardening: tests, CI gate, docs, release checklist | P1 | 5 | @ABK-00 | all above |

\* Invite needs working email delivery; if email isn't ready, split this
story (see rationale below) or move the password-reset story earlier.

### Backlog (not scheduled — groom before estimating into a sprint)

| Story | Pri | Proposed pts | Note |
|-------|-----|--------------|------|
| Email notifications for key events | P2 | 5 | Depends on spike outcome |
| Social sign-in (one provider to start) | P2 | 8 | Split candidate: provider-by-provider |
| Dark mode | P3 | 5 | Design tokens first |
| Advanced filters & saved views | P3 | 8 | Split candidate: filter, then save |
| Activity/audit history | P3 | 5 | — |

## Planning Poker rationale — two largest stories

1. **Invite a teammate & share a workspace — 8 pts (largest, split watch).**
   Unknowns: email delivery reliability, what "share" permits (read-only vs
   edit), removing a member, and what happens to that user's records.
   Poker discussion point: if estimates diverge 3 vs 13, split into
   "invite by email (accept/decline)" (est. 5) and "member roles &
   removal" (est. 5) *before* the sprint. Rule: >8 → split, don't carry.
2. **Create a main record — 5 pts (representative 5).**
   Known shape (form + validation + persistence + success/error states)
   but carries unknowns: file uploads? field-level validation rules?
   duplicate handling? A 2-vote means "trivial form", an 8-vote means
   "uploads + complex validation" — the spread *is* the discussion; the
   team must agree which scope the 5 covers and write it into the
   acceptance criteria.

## Release forecast (assumptions stated — no history yet)

MVP scope above = **55 proposed points** (Sprints 1–4). No completed
sprints exist yet, so velocity is an assumption to be replaced by actuals
after Sprint 1 (README §8: record real dates, never invent history).

| Scenario | Assumed velocity (1-week sprints) | Sprints to finish 55 pts |
|----------|-----------------------------------|--------------------------|
| Best | 16 pts/sprint | 4 sprints |
| Likely | 13 pts/sprint | 5 sprints |
| Worst | 8 pts/sprint (holidays, discoveries, part-time) | 7 sprints |

Caution: the suggested Sprint 1–4 milestone dates fall over
Christmas/New Year — expect the low end of velocity then and re-forecast
with measured velocity from Sprint 1 onward. Never convert points to hours.

## Definition of Ready (all must be true before Status = Ready)

- [ ] User & outcome clear; story in *As a… I want… so that…* form
- [ ] Acceptance criteria specific and testable (Given/When/Then)
- [ ] Dependencies & open questions identified
- [ ] Priority (P0–P3) agreed · Owner assigned · Points agreed by Planning Poker
- [ ] Small enough to finish within one 1-week sprint (≤5 ideal, 8 = split-discuss)

## Definition of Done (see README §6)

All acceptance criteria pass · tests green · reviewed · merged to target
branch · docs updated · demonstrable at Sprint Review.
