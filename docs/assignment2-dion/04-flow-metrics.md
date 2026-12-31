# 4. Flow Metrics

Data source is flow-log-dion.csv, based on issue created and closed dates. Card movement dates were not logged, so cycle time from In Progress to Done cannot be calculated reliably. Lead time is created to closed.

| Issue | Title | Points | Created | Closed | Lead days |
|---|---|---:|---|---|---:|
| #14 | Member registration form | 5 | 14 Dec 2026 | 23 Dec 2026 | 9 |
| #18 | Search and filter books | 3 | 14 Dec 2026 | 23 Dec 2026 | 9 |
| #19 | Overdue fines calculation | 5 | 14 Dec 2026 | 26 Dec 2026 | 12 |
| #13 | Issue a loan | 8 | 14 Dec 2026 | Open | - |
| #16 | Validation and error handling | 5 | 14 Dec 2026 | Open | - |

Average lead time for closed issues is (9 + 9 + 12) / 3 = 10 days. Throughput is 3 issues closed, 13 points. Two assigned issues remained open, so completion was 3 of 5 assigned issues.

![Lead time chart](cycle-lead-chart.png)

Figure 3: Lead time by closed issue.

Interpretation: lead time includes waiting in To Do before sprint week, so it is longer than actual working time. Open #13 and #16 show bottleneck was review, merge and integration, not only coding. Next sprint, log ready, inprogress, review and done dates daily and enforce Review WIP limit of 3 to reduce waiting.
