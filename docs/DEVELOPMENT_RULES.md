# Development Rules — Git, Branches, Pull Requests & Slack

Applies to all 5 members: `@ABK-00` (SM) · `@dion-codes` ·
`@blessingpaintsil35-dev` · `@afriyie578119-coder` · `@Penielboateng22`.
Repo: `ABK-00/G1-library_management` · Board:
https://github.com/users/ABK-00/projects/2

## 1. Branches (one per task)
- Format: **`<your-github-username>/<type>-<task-slug>`**
  - ✅ `ABK-00/feature-login-sessions` · `dion-codes/feature-register-accounts`
  - ✅ `Penielboateng22/fix-search-pagination` · `ABK-00/docs-reminders-spike`
  - Types: `feature`, `fix`, `docs`, `spike`
- One branch = one story/task (issue #). Create it *before* coding:
  `git checkout -b <username>/feature-<slug>` (off `main`, or off the
  named base branch for stacked PRs — state the base in the PR).
- Never commit directly to `main`. Keep branches short-lived; pull/
  merge the base branch in regularly so conflicts stay small.
- Delete your branch after merge (GitHub offers this on the PR page).

## 2. Commits
- Message format: `feat(#12): add catalogue search` ·
  `fix(#20): prevent double increment on return` · `docs(#9): spike decision`
- Small, focused commits that match the story in the PR. Never commit
  `.env`, passwords, uploads, or database dumps with secrets
  (`.env.example` only; uploads are git-ignored).

## 3. Pull requests — before you ask for review
1. Test your own work first (run the acceptance criteria checklist).
2. **Resolve all merge conflicts on the branch first.** If GitHub shows
   "CONFLICTING / unable to merge": sync with the base
   (`git merge <base>` or rebase), fix, re-test, push again. **Do not
   send the PR to Slack while it has conflicts.**
3. Open the PR (base → your branch) with a **proper description**
   (template: `.github/pull_request_template.md` — GitHub pre-fills it):
   - Title: `feat(#<issue>): <short outcome>`
   - Body sections are **mandatory**: **Summary** (what/why +
     Closes/Part-of #issue) · **Base branch & merge order** ·
     **How to test** (exact steps/URL/test account) ·
     **Acceptance criteria** checklist (tick only what you verified) ·
     **Screenshots** for UI changes · **Conflicts & checks**
     (conflicts none, no secrets, lint/tests pass) · **Reviewer**
   - Reviewer assigned = a teammate who is **not** the author.
   - A one-line PR body is not acceptable — fill every section or
     write "N/A" with a reason.
4. Move the board card **In Progress → Review** when the PR is opened.

## 4. Slack #pr_review — only after step 3 is clean
Post **one message per PR**, in this format:

```
PR for review: #<issue> <story title>
Branch: <username>/feature-<slug>  →  base: <main|branch>
PR: <github pr link>
Reviewer: @<github-username>
Tested: <1 line — what you ran/checked>
Conflicts: none (checked <time>)
```

If conflicts appear later, post an update in the same thread, resolve
them on the branch, re-test, and say so — don't silently re-push.

## 5. Review & merging — NO self-merging
- **Authors never merge their own PR.** The reviewer approves first
  (checks the story's acceptance criteria one by one), then the SM
  (or reviewer) merges. Reviewer ≠ author, always.
- Review within **1 working day**; if you can't, tell the author/SM
  in standup/Slack the same day.
- Changes requested? Author fixes on the same branch, replies on the
  PR, re-requests review. Card stays in **Review** (or back to
  **In Progress** while fixing, if the team prefers — never Done).
- **Done = merged + demoable** (Definition of Done). SM moves the
  card to Done after merge; unfinished work rolls back to To Do.

## 6. Board discipline (GitHub Project #2)
To Do (ordered, top = Ready) → In Progress (**max 4**) → Review
(**max 3**) → Done. Pull a new card only when a slot is free; blocked
> a few hours = `blocked` label + comment + raise at daily standup.
Log move dates the same day (SM/flow log) — never backdate.

## 7. Code rules for this stack
PHP: PDO prepared statements only (no string-interpolated SQL),
`password_hash()`/`password_verify()`, CSRF tokens on POST forms,
config from `.env`. Frontend: Bootstrap 5 classes, server-side
validation authoritative (JS only enhances). Keep changes inside
your story's files; flag shared-file (layout/config) changes to the SM.
