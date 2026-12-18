#!/usr/bin/env node
// Create labels, milestones and draft backlog issues on ABK-00/G1-library_management.
// Idempotent: labels use --force; existing milestone/issue titles are skipped.
// All stories/points are PROPOSED drafts pending refinement + Planning Poker
// (see docs/PRODUCT_BACKLOG.md). Usage: node scripts/setup-backlog.mjs  (needs gh, repo scope)
import { execFileSync } from "node:child_process";
import { writeFileSync, unlinkSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";

const REPO = "ABK-00/G1-library_management", OWNER = "ABK-00";
const run = (args) => execFileSync("gh", args, { encoding: "utf8" });
const tryRun = (args) => { try { return run(args); } catch (e) { return (e.stdout||"") + ""; } };

const LABELS = [
  ["user-story","0e8a16","Record an agreed product backlog item"],["epic","5319e7","Large body of work / theme"],
  ["task","1d76db","Enabling or release task, not a user story"],["spike","fbca04","Time-boxed research to remove uncertainty"],
  ["draft","999999","Proposed draft - pending refinement / Planning Poker"],["blocked","b60205","Blocked - see latest comment"],
  ["priority:P0","b60205","P0 Critical"],["priority:P1","d93f0b","P1 High"],["priority:P2","fbca04","P2 Medium"],["priority:P3","0e8a16","P3 Low"],
  ["estimate:1","c5def5","Planning Poker: 1 (proposed)"],["estimate:2","c5def5","Planning Poker: 2 (proposed)"],
  ["estimate:3","c5def5","Planning Poker: 3 (proposed)"],["estimate:5","c5def5","Planning Poker: 5 (proposed)"],
  ["estimate:8","c5def5","Planning Poker: 8 (proposed - split candidate)"],["estimate:13","c5def5","Planning Poker: 13 (too large - split)"],
  ["area:foundation","005b96","Repo, env, CI, tooling"],["area:auth","d4c5f9","Sign-up, login, sessions, password"],
  ["area:core","fef2c0","Core workspace / main records"],["area:dashboard","bfe5bf","Dashboard, sharing, notifications"],
  ["area:quality","e99695","Testing, CI, docs, release"],
];
const MILESTONES = [
  ["Sprint 1 - Foundation + access","2026-12-18T23:59:59Z","1-week sprint (proposed dates - adjust for holidays). Goal: repo/CI ready, users can sign up and log in. Planned 12 pts."],
  ["Sprint 2 - Core journey","2026-12-25T23:59:59Z","1-week sprint (proposed dates - Christmas week, expect lower velocity). Goal: workspace + create/list/search. Planned 13 pts."],
  ["Sprint 3 - Manage + overview","2027-01-01T23:59:59Z","1-week sprint (proposed dates - New Year week, expect lower velocity). Goal: edit/delete, password reset, dashboard, validation/a11y. Planned 14 pts."],
  ["Sprint 4 - Collaborate + release","2027-01-08T23:59:59Z","1-week sprint (proposed dates). Goal: invite/share, export, MVP hardening. Planned 16 pts."],
  ["MVP v0.1","2027-01-08T23:59:59Z","Starter MVP scope (55 proposed pts). Forecast: 4 sprints best / 5 likely / 7 worst at 16/13/8 pts per week - re-forecast with measured velocity after Sprint 1."],
];
// t=title s=story ac=acceptance p=priority pts sp=sprint(short) a=area d=deps pk=poker kind
const E=(t,s,ac,p,a)=>({t,s,ac,p,pts:null,sp:"Backlog",a,kind:"epic"});
const S=(t,s,ac,p,pts,sp,a,d="",pk="")=>({t,s,ac,p,pts,sp,a,d,pk,kind:"story"});
const ISSUES=[
 E("[EPIC] Foundation & developer setup","As the team, I want a consistent repo, environment and CI skeleton so that any member can start work and merge safely from day one.",
  ["Mono/multi-package layout and run instructions documented in README/SETUP","A push/PR triggers CI: install + lint/build + test placeholders pass on a clean checkout","Secrets are loaded from environment variables, never committed","Branch protection on the default branch requires review + green CI (or documented solo exception)"],"P0","area:foundation"),
 E("[EPIC] Authentication & user accounts","As a new user, I want to create an account and sign in securely so that my workspace is private to me.",
  ["Sign-up, log-in/out, persistent secure session and password reset all work end-to-end","Passwords hashed with a recognised adaptive hash; no plaintext secrets in repo/logs","Auth errors are clear, do not enumerate accounts, and are rate-limited where feasible"],"P0","area:auth"),
 E("[EPIC] Core workspace & main records","As a signed-in user, I want to create, find and manage my main records in my workspace so that the core value of the product is usable daily.",
  ["Create / list+search / edit / delete of the main record work with validation and ownership checks","Another user cannot read or modify records that are not theirs (403/404 as appropriate)"],"P0","area:core"),
 E("[EPIC] Dashboard, sharing & notifications","As a user, I want an overview of my activity and to share my workspace with teammates so that I can see status quickly and collaborate.",
  ["Dashboard shows meaningful counts and recent activity for the signed-in user","Invited teammate can accept and access only the shared workspace with the agreed access level"],"P1","area:dashboard"),
 E("[EPIC] Quality, security & MVP release","As the team, I want automated checks, documentation and a release checklist so that MVP v0.1 can be deployed and demoed with confidence.",
  ["CI gate (tests + build) required for merge; core journeys have automated tests","README covers setup/run/test/deploy; release checklist exercised once before tagging v0.1"],"P0","area:quality"),

 S("[TASK] Set up repo structure, env config & CI skeleton","As a developer, I want a standard repo layout, `.env.example`, and a CI pipeline so that onboarding is one command and breakages are caught on every PR.",
  ["Given a clean clone, When I follow SETUP docs, Then the app installs and starts locally","Given a PR, When CI runs, Then build/lint/test status is reported and required checks gate merge","Given `.env.example` only, Then no real secrets exist in the repository"],"P1",3,"Sprint 1","area:foundation","","Proposed 3: plumbing, known pattern, small unknowns (CI provider choice)."),
 S("Sign up with email & password","As a visitor, I want to create an account with my email and a password so that I can start using the product.",
  ["Given valid email + password (at least the agreed minimum length), When I submit, Then my account is created and I am signed in / prompted to verify if enabled","Given an email already registered, When I submit, Then I see a clear already-exists message without creating a duplicate","Given invalid email/weak password, Then inline errors explain how to fix it and no account is created","Passwords are stored only as adaptive hashes (e.g. bcrypt/argon2), never plaintext"],"P0",5,"Sprint 1","area:auth","","Proposed 5: validation, hashing, duplicate handling, error/edge states. Reference story for future auth work."),
 S("Log in / log out with a secure persistent session","As a registered user, I want to log in and stay securely signed in across reloads so that I don't re-authenticate constantly, and log out cleanly on shared devices.",
  ["Given correct credentials, When I log in, Then a secure session (httpOnly, SameSite, Secure in prod) persists across reloads","Given wrong credentials, Then a generic error is shown and no session is created","Given I click Log out, Then my session is invalidated server-side and protected pages redirect to login","Given an expired session, Then protected pages redirect to login with a safe return-to path"],"P0",3,"Sprint 1","area:auth","Depends on: Sign up","Proposed 3: session cookie + guards; simpler than sign-up once hashing choice is made."),
 S("[SPIKE] Evaluate notification approach for later sprints","As the team, I want a time-boxed (half day) comparison of notification options (email provider vs in-app only) so that the Sprint 3/4 sharing work estimates are realistic.",
  ["Options compared on cost, deliverability, setup effort and vendor lock-in","Recommendation recorded in this issue with the chosen option and rough effort","No production code merged from the spike (throwaway prototype OK)"],"P2",1,"Sprint 1","area:dashboard","","Spike = 1 by convention (time-box, not output). Output is a decision, not code."),

 S("Set up workspace/profile after sign-up","As a new user, I want to set my workspace name and profile details so that my records are organised from the start.",
  ["Given a signed-in user with no workspace, When I complete setup, Then a workspace is created owned by me","Given blank/invalid names, Then validation errors are shown inline","Given I re-open settings, Then my saved values are shown and edits persist"],"P0",3,"Sprint 2","area:core","Depends on: Log in; Foundation"),
 S("Create a main record (core entity)","As a signed-in user, I want to create a main record with required fields so that I can start storing the work the product manages.",
  ["Given valid input, When I save, Then the record is created in my workspace and confirmation is shown","Given missing/invalid required fields, Then inline errors block submission and nothing is saved","Given another user's workspace id, Then creation is denied (ownership check)"],"P0",5,"Sprint 2","area:core","Depends on: workspace setup","Proposed 5 (2nd-largest rationale in docs/PRODUCT_BACKLOG.md): agreed scope excludes file uploads/complex rules unless team votes 8 and writes them into AC."),
 S("List & search main records (pagination)","As a user with many records, I want to list and search them with pagination so that I can find things quickly.",
  ["Given records exist, When I open the list, Then I see my records in the agreed order with correct total count","Given a search term, When I search, Then only matching records (agreed fields) are returned","Given more than one page of results, Then pagination loads the correct page without duplicates","Given zero records/results, Then a helpful empty state is shown (not a blank page)"],"P0",5,"Sprint 2","area:core","Depends on: Create a main record"),

 S("Edit & delete own records (with confirmation)","As a user, I want to edit and delete my own records so that mistakes can be corrected and old data removed.",
  ["Given my record, When I edit valid changes and save, Then the updated values are shown everywhere","Given delete, When I confirm in the dialog, Then the record is removed and success is shown; cancelling removes nothing","Given someone else's record, Then edit/delete controls are absent and direct requests are denied"],"P0",3,"Sprint 3","area:core","Depends on: Create a main record"),
 S("Reset forgotten password by email","As a locked-out user, I want a password-reset email link so that I can regain access without contacting support.",
  ["Given my registered email, When I request reset, Then a single-use expiring link is emailed (generic message even if email unknown)","Given a valid new password via the link, Then I can log in with it and old sessions are invalidated","Given an expired/used link, Then a clear error is shown and no change is made"],"P1",3,"Sprint 3","area:auth","Depends on: Sign up; email delivery decision (spike)"),
 S("Dashboard: counts & recent activity","As a user, I want a dashboard summarising my records and recent activity so that I can see status at a glance when I log in.",
  ["Given I log in, Then the dashboard shows agreed counts for my workspace that match the underlying records","Given recent creates/edits, Then they appear with timestamps in the agreed order","Given a brand-new workspace, Then the dashboard shows a guided empty state with a first action"],"P1",5,"Sprint 3","area:dashboard","Depends on: List & search"),
 S("Validation, empty states & accessibility basics","As a user (including keyboard/screen-reader users), I want consistent validation messages, empty states and labelled controls so that every core journey is usable.",
  ["All core forms: errors are text (not colour-only), linked to fields, and announced to assistive tech where feasible","All interactive elements reachable/operable by keyboard with visible focus","List/search/dashboard empty states explain what happened and offer the next action","New UI text meets WCAG AA contrast (4.5:1 body text)"],"P1",3,"Sprint 3","area:quality","Applies to: Create, List, Dashboard"),

 S("Invite a teammate & share a workspace","As a workspace owner, I want to invite a teammate by email so that we can collaborate on the same records with agreed access.",
  ["Given my workspace, When I invite an email with the agreed role, Then an invite is sent/recorded as pending","Given a valid invite, When the teammate accepts, Then they can access only that workspace at the agreed access level","Given I remove a member, Then their access ends immediately on next request","Given a non-member, Then they cannot access the workspace by any URL/guess"],"P1",8,"Sprint 4","area:dashboard","Depends on: workspace setup; email delivery (spike/reset)","Proposed 8 = LARGEST story, split watch (see docs/PRODUCT_BACKLOG.md): diverge 3 vs 13 means split into invite-accept (5) + roles/removal (5) before committing."),
 S("Export my data (download)","As a user, I want to export my records (e.g. CSV/JSON) so that I own my data and can leave or back up without lock-in.",
  ["Given my workspace data, When I request export, Then I receive a complete file in the agreed format","Given a large dataset, Then export either streams or runs async with a clear ready/download state (agreed in poker)","Export contains only my workspace's data"],"P2",3,"Sprint 4","area:core","Depends on: List & search"),
 S("[TASK] MVP hardening: tests, CI gate, docs, release checklist","As the team, I want core journeys covered by automated tests, a green CI gate, updated docs and a rehearsed release checklist so that v0.1 can ship and be demoed.",
  ["Automated tests cover sign-up/login, create/list/edit/delete happy paths + one ownership failure","CI fails the build on test/lint failure; default branch is protected","README/SETUP documents install, run, test, deploy and env vars accurately","Release checklist executed once in staging; v0.1 tagged from a green build"],"P1",5,"Sprint 4","area:quality","Depends on: Sprints 1-3 stories"),

 S("Email notifications for key events","As a user, I want email notifications for key events so that I stay informed without watching the dashboard.",
  ["Agreed event list (from spike) triggers an email with a deep link back to the item","Users can opt out per event type in settings"],"P2",5,"Backlog","area:dashboard","Depends on: [SPIKE] notification approach"),
 S("Social sign-in (one provider to start)","As a visitor, I want to sign in with a social provider so that I avoid another password.",
  ["One provider (agreed) works end-to-end including account linking rules","Existing email accounts are not silently merged without user confirmation"],"P2",8,"Backlog","area:auth","","Proposed 8 = split candidate: one provider first, each extra provider separately."),
 S("Dark mode","As a user, I want a dark theme so that the app is comfortable in low light and respects my preference.",
  ["Theme toggle + respects OS preference on first load; choice persists","All core screens pass the same contrast checks in dark mode"],"P3",5,"Backlog","area:quality"),
 S("Advanced filters & saved views","As a power user, I want advanced filters I can save as views so that recurring questions are one click away.",
  ["Filter by agreed fields combines predictably (AND/OR documented) and paginates correctly","Saved view persists per user/workspace and can be deleted"],"P3",8,"Backlog","area:core","","Proposed 8 = split candidate: filtering (5) then saving views (3-5)."),
 S("Activity/audit history","As a workspace owner, I want a history of who created/changed/deleted records so that I can trust and recover the workspace.",
  ["History shows actor, action, timestamp and record for agreed events","History is visible only to authorised workspace members"],"P3",5,"Backlog","area:dashboard"),
];

function milestoneTitle(sp){ return MILESTONES.find(m=>m[0].startsWith(sp))?.[0] || "MVP v0.1"; }
function body(it){
  const kind = it.kind==="epic" ? "Epic" : (it.t.startsWith("[TASK]")||it.t.startsWith("[SPIKE]") ? "Task / Spike" : "User story");
  const pts = it.pts ? `**${it.pts}** (proposed - confirm by Planning Poker)` : "Not estimated (epic - sum of stories)";
  const notes=[];
  if(it.pk) notes.push(`**Planning Poker notes (proposed):** ${it.pk}`);
  if(it.d) notes.push(`**Dependencies:** ${it.d}`);
  notes.push("See `docs/PRODUCT_BACKLOG.md` for the full backlog, forecast and poker rationale.");
  return `## ${kind}\n\n${it.s}\n\n## Acceptance criteria\n\n${it.ac.map(a=>"- [ ] "+a).join("\n")}\n\n## Details (proposed draft - pending team refinement)\n\n- **Priority:** ${it.p} (\`priority:${it.p}\` label; P0 Critical, P1 High, P2 Medium, P3 Low)\n- **Story points:** ${pts} - Fibonacci 1, 2, 3, 5, 8, 13\n- **Owner:** @${OWNER}\n- **Sprint / milestone:** ${it.sp}\n- **Area:** ${it.a}\n${notes.map(n=>"- "+n).join("\n")}\n\n## Definition of Ready\n\n- [ ] User and outcome are clear.\n- [ ] Acceptance criteria are testable.\n- [ ] Dependencies and questions are identified.\n- [ ] Priority is agreed by the team.\n- [ ] Story points are agreed by Planning Poker.\n- [ ] Story fits within one 1-week sprint (else split).\n`;
}

for (const [name,color,desc] of LABELS){
  run(["label","create",name,"--repo",REPO,"--color",color,"--description",desc,"--force"]);
  console.log("label:",name);
}
const haveMs = new Set(tryRun(["api",`repos/${REPO}/milestones?state=all&per_page=100`,"--jq",".[].title"]).split(/\r?\n/).filter(Boolean));
for (const [title,due,desc] of MILESTONES){
  if(haveMs.has(title)){ console.log("milestone exists:",title); continue; }
  run(["api",`repos/${REPO}/milestones`,"-X","POST","-f",`title=${title}`,"-f",`description=${desc}`,"-f",`due_on=${due}`]);
  console.log("milestone:",title);
}
let have={};
try{ have=Object.fromEntries(JSON.parse(run(["issue","list","--repo",REPO,"--state","all","--limit","200","--json","title,url"])).map(i=>[i.title,i.url])); }catch{}
for (const it of ISSUES){
  if(have[it.t]){ console.log("issue exists:",it.t,have[it.t]); continue; }
  const labels=["draft",`priority:${it.p}`,it.a, it.kind==="epic"?"epic":it.t.startsWith("[TASK]")?"task":it.t.startsWith("[SPIKE]")?"spike":"user-story"];
  if(it.pts) labels.push(`estimate:${it.pts}`);
  const tmp=join(tmpdir(),`issue-${Math.random().toString(36).slice(2)}.md`);
  writeFileSync(tmp,body(it));
  const args=["issue","create","--repo",REPO,"--title",it.t,"--body-file",tmp,"--assignee",OWNER];
  if(it.sp!=="Backlog") args.push("--milestone",milestoneTitle(it.sp)); // epics/backlog: no milestone (don't dilute MVP progress)
  for(const lb of labels) args.push("--label",lb);
  const out=run(args).trim(); unlinkSync(tmp);
  console.log("created:",out);
}
console.log("DONE. Verify: gh issue list --repo",REPO);
