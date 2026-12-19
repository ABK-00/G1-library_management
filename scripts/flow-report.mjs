#!/usr/bin/env node
// Flow report for Assignment 2: reads docs/flow-log.csv (SM logs a date
// EVERY time a card moves Ready -> In Progress -> Review -> Done) and
// writes docs/flow-report.md + docs/flow-chart.svg.
//   Cycle time = done_date - inprogress_date   (work started -> finished)
//   Lead time  = done_date - ready_date        (committed -> finished)
//                (ready_date falls back to created_at if ready not logged)
// Calendar days. Only rows with done_date count. NEVER backdate: log the
// date the card actually moved, same day at standup.
import { readFileSync, writeFileSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";
const root = join(dirname(fileURLToPath(import.meta.url)), "..");
const parseCSV = (txt) => {
  const rows = []; let row = [], cur = "", inq = false;
  for (let i = 0; i < txt.length; i++) {
    const c = txt[i];
    if (inq) { if (c === '"') { if (txt[i+1] === '"') { cur += '"'; i++; } else inq = false; } else cur += c; }
    else if (c === '"') inq = true;
    else if (c === ",") { row.push(cur); cur = ""; }
    else if (c === "\n" || c === "\r") { if (c === "\r" && txt[i+1] === "\n") i++; row.push(cur); cur = ""; if (row.length > 1 || row[0] !== "") rows.push(row); row = []; }
    else cur += c;
  }
  if (cur !== "" || row.length) { row.push(cur); rows.push(row); }
  const h = rows[0];
  return rows.slice(1).map(r => Object.fromEntries(h.map((k, i) => [k, r[i] ?? ""])));
};
const days = (a, b) => {
  if (!a || !b) return null;
  const d = (new Date(b) - new Date(a)) / 86400000;
  return Number.isFinite(d) ? Math.round(d * 10) / 10 : null;
};
const rows = parseCSV(readFileSync(join(root, "docs/flow-log.csv"), "utf8"));
const done = rows.filter(r => r.done_date).map(r => ({
  ...r, cycle: days(r.inprogress_date, r.done_date),
  lead: days(r.ready_date || r.created_at, r.done_date),
  leadFrom: r.ready_date ? "Ready" : "Created",
})).filter(r => r.cycle !== null && r.lead !== null);
const avg = (k) => done.length ? Math.round(done.reduce((s, r) => s + r[k], 0) / done.length * 10) / 10 : null;
const fmt = (v) => v === null ? "—" : v;
let md = `# Flow Report — Cycle & Lead Time (Assignment 2)\n\nCompleted items: **${done.length}** (need ≥5).\n`;
if (!done.length) md += `\n_No completed items logged yet. Log dates in docs/flow-log.csv as cards move (Ready/In Progress/Review/Done) — never backdate — then re-run: node scripts/flow-report.mjs_\n`;
else {
  md += `\n| # | Item | Sprint | Pts | Ready/Created | Started | Done | Cycle (days) | Lead (days) | Lead from |\n|---|------|--------|-----|---------------|---------|------|--------------|-------------|-----------|\n`;
  for (const r of done) md += `| ${r.number} | ${r.title} | ${r.sprint} | ${r.points} | ${(r.ready_date||r.created_at||"").slice(0,10)} | ${r.inprogress_date} | ${r.done_date} | ${r.cycle} | ${r.lead} | ${r.leadFrom} |\n`;
  md += `\n**Average cycle time: ${avg("cycle")} days · Average lead time: ${avg("lead")} days** (n=${done.length})\n`;
}
// simple SVG bar chart (cycle vs lead per completed item)
const W = 720, H = 260, maxV = Math.max(1, ...done.map(r => Math.max(r.cycle, r.lead)));
let svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${W}" height="${H}" viewBox="0 0 ${W} ${H}"><style>text{font-family:sans-serif;font-size:12px}</style><text x="10" y="20" font-size="15" font-weight="bold">Cycle time (In Progress → Done) vs Lead time (Committed from To Do → Done), days</text>`;
if (!done.length) svg += `<text x="10" y="60">No completed items yet — log movement dates in docs/flow-log.csv.</text>`;
done.forEach((r, i) => {
  const y = 45 + i * 34, bw = (W - 260) / maxV;
  svg += `<text x="10" y="${y + 12}">#${r.number}</text>`
    + `<rect x="60" y="${y}" width="${Math.round(r.cycle * bw)}" height="10" fill="#0e8a16"/><text x="${70 + Math.round(r.cycle * bw)}" y="${y + 10}">${r.cycle}</text>`
    + `<rect x="60" y="${y + 13}" width="${Math.round(r.lead * bw)}" height="10" fill="#1d76db"/><text x="${70 + Math.round(r.lead * bw)}" y="${y + 23}">${r.lead}</text>`;
});
svg += `<rect x="480" y="230" width="12" height="10" fill="#0e8a16"/><text x="496" y="239">Cycle</text><rect x="540" y="230" width="12" height="10" fill="#1d76db"/><text x="556" y="239">Lead</text></svg>`;
writeFileSync(join(root, "docs/flow-report.md"), md);
writeFileSync(join(root, "docs/flow-chart.svg"), svg);
console.log(md); console.log("Wrote docs/flow-report.md and docs/flow-chart.svg");
