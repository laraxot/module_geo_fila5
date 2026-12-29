#!/usr/bin/env node
// Guard docs cap Laraxot: docs/ <=10 sottocartelle ricorsive, <=100 .md
// ricorsivi, manuals per ogni utente reale + guest, link relativi dei
// manuals e dell'indice esistenti. Uso: node scripts/check-docs-cap.mjs [root]
import { readdirSync, readFileSync, existsSync, statSync } from "node:fs";
import { join, dirname, resolve } from "node:path";

const root = resolve(process.argv[2] ?? ".");
const docs = join(root, "docs");
const errors = [];
const walk = (d) => readdirSync(d, { withFileTypes: true }).flatMap((e) =>
  e.isDirectory() ? walk(join(d, e.name)) : [join(d, e.name)]);
const files = walk(docs);
const mds = files.filter((f) => f.endsWith(".md"));
const walkDirs = (d) => readdirSync(d, { withFileTypes: true }).flatMap((e) => e.isDirectory() ? [join(d, e.name), ...walkDirs(join(d, e.name))] : []);
const topDirs = walkDirs(docs);
if (mds.length > 100) errors.push(`docs .md ricorsivi: ${mds.length} > 100`);
if (topDirs.length > 10) errors.push(`docs sottocartelle ricorsive: ${topDirs.length} > 10`);
for (const name of ["README.md", "guest.md", "user.md", "admin.md", "superadmin.md"]) {
  if (!existsSync(join(docs, "manuals", name))) errors.push(`manuals/${name} mancante`);
}
const linkRe = /\[[^\]]*\]\(([^)\s]+)\)/g;
for (const f of mds.filter((f) => f.includes("/manuals/") || f === join(docs, "README.md"))) {
  for (const m of readFileSync(f, "utf8").matchAll(linkRe)) {
    const target = m[1].split("#")[0];
    if (!target || /^(https?:|mailto:)/.test(target)) continue;
    const dest = resolve(dirname(f), decodeURIComponent(target));
    if (!existsSync(dest)) errors.push(`link rotto in ${f.slice(root.length + 1)}: ${m[1]}`);
  }
}
console.log(`docs: ${mds.length}/100 .md, ${topDirs.length}/10 sottocartelle ricorsive`);
if (errors.length) { console.error(errors.join("\n")); process.exit(1); }
console.log("docs cap OK");
