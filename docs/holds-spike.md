# Spike — Reserve/holds queue (#21, de-risk for Sprint 5/post-MVP)

## Question
Can members reserve an unavailable book, and can librarians fulfil holds fairly without race conditions?

## Options compared
| Option | Effort (est) | Risk | MVP fit |
|---|---|---|---|
| A. Simple FIFO holds table + librarian manual fulfil | 5 pts | Low: append-only queue, no auto-expiry in v1 | Post-MVP backlog, after #20 return exists |
| B. Auto-expiry + notifications on return | 8+ pts | Medium: expiry job/cron + email (deferred per #9) | No - email deferred |
| C. Skip holds entirely (documented in README) | 0 pts | None | Acceptable if #13/#20 slip |

## Recommendation
**Do A only after #13/#20 merge.** Schema sketch (do not apply yet):
`holds(id, book_id, member_id, created_at, status ENUM('waiting','fulfilled','cancelled'))`, index (book_id, created_at). Fulfil = librarian issues to queue head and marks fulfilled in the same transaction as the loan (#13 pattern). Cancel = member/librarian sets status=cancelled. No email in v1 (badge on My Loans, like #15).
If #13/#20 don't land this sprint, choose C and close #21 as Won't Do (MVP) with this spike as rationale.

## Split plan if approved later
1. Place/cancel hold (member UI + availability check) — est. 5
2. Librarian fulfil queue + My Loans badge (no email) — est. 3-5
