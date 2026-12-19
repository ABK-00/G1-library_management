# Spike #9 — Due-date reminder options (2h time-box)

## Options compared
| Option | Effort | Reliability | Config needed | Decision |
|---|---|---|---|---|
| A. Librarian overdue list on dashboard | Included in #15 (query: due_at < today AND returned_at IS NULL) | Always works locally | None | **MVP** |
| B. Member "Overdue" badges in My Loans | Included in #15 (same query, per member) | Always works locally | None | **MVP** |
| C. Email reminders (mail/SMTP/PHPMailer) | Separate story, est. 5 pts post-MVP | Deliverability/spam risk; needs valid emails | SMTP credentials, send timing/cron | **Defer to backlog** |

## Recommendation
MVP = **A + B only** (no external dependency, demo-safe).
Email reminders (C) become a post-MVP backlog story (est. 5 pts) once SMTP/hosting is chosen.
Assumptions: loan period default 14 days + fine/day from #10 settings (confirm in #25).

## Output
Decision only — no production code from this spike.
