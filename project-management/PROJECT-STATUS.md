# WEBHODA — Shared Project Status

## Current status — 2026-12-05

- Last reported/confirmed checkpoint `af176070f50bd0cdcd6c8623416f01a2d2857345`, branch `docs/reconcile-single-source-of-truth`. HEAD/origin agreement was previously reported; recheck live Git when relevant. Codex audit reported 4 modified and 17 untracked technical files; preserve their actual contents. This document update is not a new runtime or remote verification.
- Owner-approved service grouping and public mission: see [DECISIONS.md](DECISIONS.md#current-owner-decisions--2026-12-05-superseding-conflicting-historical-scope). Phase 0 active. Preliminary readiness assessment completed in ChatGPT; zero services confirmed Ready by that assessment. P03/P04/P06 are proposed candidates only. Content strategy v0.1 and information architecture remain pending final approval. Home ID14, Services ID17 and unpublished drafts 61–66 preserved. Two additional domains require later page-creation approval.
- Focused UI/UX audit 2026-12-05 (Codex report, not independently rerun): LocalWP WordPress 7.1.5, PHP 8.2.29, Chrome 158; BRAND-008 master hash and all 13 Why copy fragments matched. All six authenticated previews worked; anonymous previews returned 404; PHP lint passed for 17 files. Keyboard, 320/375/768 menu behavior, Home zoom 200/400%, reduced motion and temporary submenu fixture passed. Actual published-child submenu BLOCKED; live Gutenberg save/validation, form submit/email, screen reader, other browsers and field performance NOT TESTED. Draft 61 prior 173-block report is historical, not a new live save test.
- Verified audit defects: Contact/404 hover text contrast 2.43:1, Search/404 body text up to 4.21:1, Contact form inside code/monospace and 1.45:1 field boundary; Services CTA self-reference and H1-to-H3 jump; About/Portfolio empty, search returns test posts, old site title and footer slogan. Screenshots: `D:/WEBHODA/backups/ui-ux-redesign-audit/2026-12-05-004cf557/`. ChatGPT reviewed four supplied public-page screenshots; 61/65 visuals still pending owner review. No general audit repetition required.
- Proposed (not implementation approval): limited verified-defect corrections; shared design-system pilot 61/65; retain L0–L3 art hierarchy and DESIGN-005; test a compact problem-led group within Services before adding a Home section. Content/IA approval before visual changes. Contact stored block and processing review require explicit scope; no public claims, publication or Git mutation authorized.
- Next: review this documentation delta; then approve content/IA and scoped implementation. Reuse audit evidence; retest affected paths only. No technical change or runtime test is implied by this record.

## Historical records — retained for traceability, not current instructions

The following records preserve earlier dates, branch snapshots, proposals and evidence. Where they conflict with the current section or latest owner decision, the current section controls.

## Current strategic checkpoint — 2026-12-04

The owner's STRATEGY-001 in [DECISIONS.md](DECISIONS.md) governs current work. WEBHODA remains the approved name. The mission is profitable sales, sustainable growth and holistic human flourishing. The independent strategic decision, proposed service catalog v0.1 and checkpoint were verified in the Obsidian import and audit. The catalog (16 families, 205 titles, 12 packages, eight-stage engine) remains proposed; CONTENT-002 governs readiness.

**Reported, not independently runtime-tested here:** Drafts 61–66 remain unpublished; Draft 61 received Polish-V2 and a CSS-only artistic refinement. Codex reported 173 valid Gutenberg blocks and responsive/browser checks including 200%/400% zoom; final visual acceptance and a submenu with published children remain open. Preserve previous work. No public publication or Git operation is authorized here. Home's provisional seven-body-section acceptance of 2026-12-03 takes precedence over the earlier six-part historical DESIGN-003 for current work; final approval remains open.

**Next:** refine the catalog and assess real readiness; prepare Master Content Strategy and Website Information Architecture; map existing service pages, obtain owner approval, then design and implement scoped changes. No general redesign now. Historical evidence below retains its original dates and limitations.

**Last repository verification:** 2026-11-17  
**Repository:** Parviz-Parastar/webhoda-agency-theme  
**Branch:** main  
**Verified HEAD:** 7cd316e097bc8bca4358759d910b3d2bc3ed2fc6  
**LocalWP parity:** Not verified in this update  
**Browser/visual/functional QA:** Not performed in this update

## 1. Project environment
- CMS: WordPress
- Local development: LocalWP
- Local site: `agency-dev.local`
- Theme: `agency-theme`
- Local theme path: `C:\Users\Jhabiz\Local Sites\agency-dev\app\public\wp-content\themes\agency-theme\`
- Canonical repository: `Parviz-Parastar/webhoda-agency-theme`
- Canonical branch: `main`

## 2. Approved architecture and constraints
The approved technical reference is [MASTER-TECHNICAL-ARCHITECTURE.md v1.1](../MASTER-TECHNICAL-ARCHITECTURE.md).

- Hybrid Classic WordPress Theme with controlled Gutenberg support.
- Custom, structured CSS.
- Do not add Bootstrap or Tailwind for now.
- No build tool is required at this stage.
- Keep JavaScript dependency-light and use native browser capabilities where practical.
- RTL, responsive behavior, accessibility, keyboard support, and reduced-motion support are project requirements.
- Do not introduce new frameworks, dependencies, or architecture without a concrete need and owner approval.

## 3. Verified repository facts
The following were checked against GitHub `main` on 2026-11-17:
- `main` points to commit `7cd316e097bc8bca4358759d910b3d2bc3ed2fc6`.
- The repository contains the approved root architecture document, `MASTER-TECHNICAL-ARCHITECTURE.md` v1.1.
- The shared project hub exists under `project-management/`.
- `docs/WEBHODA-PROJECT-STATUS.md` exists, but contains historical status statements that conflict with later repository evidence and is not the live status source.
- The root theme files and asset/template directories were present in the repository audit. Presence does not prove runtime correctness.

Relevant files previously inspected include:
- `style.css`
- `functions.php`
- `front-page.php`
- `assets/css/home.css`
- `project-management/README.md`
- `project-management/PROJECT-STATUS.md`
- `project-management/DECISIONS.md`
- `project-management/TASKS.md`
- `project-management/WORKFLOW.md`
- `MASTER-TECHNICAL-ARCHITECTURE.md`
- `docs/WEBHODA-PROJECT-STATUS.md`

## 4. Implementation status — evidence-qualified
Previously recorded owner-confirmed progress:
- Header, Hero, Services, and Why WEBHODA have been represented in the homepage implementation.
- Hero and Services had previously been visually/responsively approved.
- Accessibility checks previously reported as completed include Skip Link/focus behavior, Search/Escape, keyboard focus, responsive behavior, and reduced-motion handling.
- The six Services cards were reported to render correctly and without misleading hover interaction.
- Why WEBHODA copy was approved and must not be rewritten without explicit permission.

These are historical project records, not tests rerun on 2026-11-17. Re-test only when a relevant change or regression warrants it.

Repository observations from the prior static audit:
- `front-page.php` includes Hero, Services, and Why template parts.
- `functions.php` enqueues the global stylesheet and homepage stylesheet.
- The current stylesheet still referenced Tahoma/Georgia in the inspected revision; the approved local font families had not yet been confirmed as integrated into CSS.
- Font files in the repository do not by themselves prove correct @font-face setup, licensing review, or browser rendering.
- The repository status document under `docs/` contains outdated claims, including that Why was not built. Treat it as a historical source pending a deliberate archival update; do not use it as the current status register.

## 5. Not verified in this update
- Whether the LocalWP working tree matches commit `7cd316e`.
- Current live behavior in the browser.
- Current status of the latest local changes to Why WEBHODA.
- Full Template Hierarchy state and whether `index.php` / `page.php` are complete.
- Whether font files, font-face declarations, and license records are fully integrated and validated.
- Hero image optimization and current asset weight.
- Lighthouse, full WCAG audit, and screen-reader verification.
- Current completeness of Services, Portfolio, Contact, and final CTA content/pages.

## 6. Known documentation conflicts to resolve
- `docs/WEBHODA-PROJECT-STATUS.md` is an older status document and conflicts with later implementation evidence. This shared status file supersedes it for current coordination.
- The uploaded draft architecture v1.0 is superseded by the approved repository architecture v1.1.
- Older project context documents may contain outdated Bootstrap references or phase gates. The approved architecture and DECISIONS.md take precedence.
- Claude's practical live GitHub access is not yet verified. A GitHub Project Knowledge source being configured is not sufficient evidence that Claude can always retrieve the latest branch content.

## 7. Additional source material received — pending reconciliation

The owner supplied a document named `WEBHODA_CURRENT_THEME_SOURCE.txt` containing a snapshot of these theme files: `style.css`, `functions.php`, `header.php`, `footer.php`, `front-page.php`, `index.php`, `search.php`, `assets/css/home.css`, and `template-parts/home/hero.php`.

This is owner-supplied source text, not a fresh fetch of the LocalWP working tree or current GitHub branch. Its own recorded path points to the LocalWP theme directory, but its currentness and parity with GitHub have not been verified.

Notable observations from that supplied snapshot:
- `front-page.php` calls only the Hero template part; it does not call a Services template part.
- The supplied `template-parts/home/hero.php` contains the Hero section only.
- The supplied `header.php` has no visible Skip Link.
- The supplied `style.css` uses Tahoma and Georgia tokens and a single gold `:focus-visible` outline; it does not show the proposed two-layer focus treatment.
- `assets/css/home.css` includes a reduced-motion rule for Hero buttons.
- `index.php` contains placeholder English content.

These observations conflict with later repository audit notes that describe Services and Why template parts in `front-page.php`, and with historical status statements about accessibility. Do not choose one as current without fetching the relevant files from the current GitHub branch and checking LocalWP. No runtime or browser test was performed from this source text.

## 8. Current coordination state
- Shared project hub: created and re-fetched from GitHub.
- Canonical source-of-truth policy: owner-approved; see DECISIONS.md.
- Architecture v1.1: approved and retained without duplication.
- Decision register: reconciliation in progress; verified brand claim rules and the detailed Hero living-being constraint have been consolidated. The exact approved Why WEBHODA copy remains unmigrated because its full source text was not available.
- Project Knowledge cleanup: not performed. Do not delete standalone uploads until canonical equivalents are complete, verified on GitHub, and selected in the connected GitHub source.
- LocalWP-to-GitHub reconciliation: not performed.

## 9. Next actions
1. Complete review of all Claude Project Knowledge documents against the canonical GitHub records.
2. Confirm Claude's actual access method to the selected GitHub source.
3. Compare LocalWP working tree with the verified GitHub main commit.
4. Refresh implementation status only from new repository/local/browser evidence.
5. Remove redundant standalone Project Knowledge uploads only after the matching canonical GitHub documents are complete and accessible; retain unique instructions/context until migrated.

## 10. Update protocol
At the end of each meaningful work session, update this file and the relevant decision/task/roadmap records in GitHub. Record only work actually performed and evidence observed. Do not maintain separate status copies for ChatGPT or Claude.

## 11. Documentation reconciliation — 2026-11-20

### Sources inspected
- Shared project hub README.
- Canonical project status, decision register, roadmap, and collaboration workflow files available in the Dropbox project snapshot.
- Root technical architecture v1.1 available in that snapshot.
- Owner-approved extended Level 1 Gutenberg decision recorded in the project conversation.
- Owner-provided local Git status, branch information, commit history, and documentation diffs.

### Confirmed documentation findings
- GitHub is the canonical shared source for project documentation.
- The approved Decision Register already establishes the Persian and English font families and local font hosting. Font integration and license verification remain implementation tasks.
- The approved extended Level 1 Gutenberg model refines the earlier controlled Gutenberg architecture without converting the site into a Block Theme or full Full Site Editing implementation.
- The approved architecture addendum preserves the v1.1 document history.
- The approved Why WEBHODA copy remains unchanged and must be preserved exactly.
- The Roadmap implementation sequence has been revised so the Gutenberg content foundation is established before page content is implemented.
- The initial release scope remains distinct from the long-term roadmap.

### Local documentation update
The owner applied the documentation reconciliation patch locally to these six files:

- `MASTER-TECHNICAL-ARCHITECTURE.md`
- `project-management/DECISIONS.md`
- `project-management/PROJECT-STATUS.md`
- `project-management/ROADMAP.md`
- `project-management/TASKS.md`
- `project-management/WORKFLOW.md`

The observed local Git state was:

- Current branch: `docs/reconcile-single-source-of-truth`
- HEAD: `458786b` — `docs: record approved WEBHODA collaboration roles`
- The branch is 12 commits ahead of `origin/main`; `origin/main` has no commits ahead of the current branch according to the reported `git rev-list --left-right --count origin/main...HEAD` result.
- Six tracked documentation files are modified.
- `project-management/DECISIONS.md.backup-20261117-203107` remains untracked and must be preserved. It must not be staged, committed, or deleted as part of this task.
- `git diff --check` completed without reported errors after the trailing blank-line correction in `DECISIONS.md`.

### Evidence limitations
- The branch and working-tree information above is based on command output supplied by the owner; no independent live GitHub fetch was performed by the assistant.
- The local documentation changes have not yet been committed or pushed.
- The latest canonical GitHub state has therefore not yet been re-fetched and verified against these local changes.
- No WordPress runtime, browser, accessibility, responsive, performance, or security tests were performed as part of this documentation update.
- No direct changes were made by the assistant to LocalWP, Dropbox, or GitHub.

### Next coordination action
Complete the review of all six modified documentation files. After owner approval, the owner may commit and push the approved documentation changes through GitHub Desktop, keeping the untracked backup file excluded. Then re-fetch the canonical GitHub files and verify that the shared documentation matches the approved local version.

Do not mark documentation reconciliation complete until this verification is performed.

## 12. Historical logo registration (2026-12-01)

- **Historical design (BRAND-006, superseded).** v4 was recorded as final on 2026-12-01. See BRAND-008 for the active decision. Source: `docs/branding/logo/WEBHODA-logo-final-candidate-v4.svg`.
- **Verified in the local theme.** `assets/images/branding/webhoda-logo.svg` is a byte-identical copy. SHA-256 for both files: `779b4e0ba31e38fd361b8cff7821f7c34ff0517e39ffadc2431f59918a744014`. SVG structure, internal references and rendering were checked.
- **Hero placement previously approved.** Use the full mark in the central architectural frame of the homepage Hero, separate from the background. Integration into the saved Gutenberg page is pending.
- **Header presentation open.** Evaluate scale, readability, navigation fit and accessibility in the actual Header before deciding how it displays. Preserve the WordPress-native administrator control in TECH-006.
- **Scope of verification.** This update covers local registration only. Header, Hero and CSS were left untouched. Live WordPress and responsive/accessibility tests remain pending.

## 13. Official logo integration in LocalWP (2026-12-02)

- **Approved decision (BRAND-008).** The sole official master is `assets/images/branding/master/webhoda-master-approved.png` from `WEBHODA-Logo-System-Phase1.zip`. SHA-256 matched the package: `6cd8e26bad0f2d2de3e3fa382b2a1df98df2b2a14b0c07839ebffdd739ca41ac`. All 17 packaged PNG/WebP assets match the archive byte for byte.
- **Verified on `agency-dev.local`.** The approved dark-background WebP lockup (320/600 px) renders in the Header, Mobile Header and Footer. Chrome checks covered 375, 768 and 1366 px, RTL, image sizing and keyboard focus on the home link. The central Hero SVG and the rendered content and modification timestamp of Gutenberg page 14 were preserved. PHP syntax passed on PHP 8.2.29.
- **WordPress controls.** Custom Logo support is active, with no attachment selected in the observed LocalWP site. The native Site Icon API serves the theme defaults and emitted one tag per icon size, plus the ICO and Apple Touch Icon. The 512 px URL was available via the API. The Site Icon attachment option is unset. Selecting an attachment in WordPress requires a separately authorized database change.

## 14. Ornament pilot and artistic approval (2026-12-03)

- **Approved.** [DESIGN-005](DECISIONS.md#design-005) records the owner's approval of the six-catalog visual reference. All six image hashes match the package manifest.
- **Prior acceptance, owner-reported.** Site, page and block settings, inheritance, saving, reset and responsive behavior were accepted. Draft 61 was restored and the pilot was off. Entering ۴۶ digit by digit in an empty size control was the remaining reported defect.
- **Implemented locally.** The shared numeric control retains partial input and normalizes Persian and Latin digits. Four local SVGs were registered for the existing Draft 61 preview. The pilot review and regression results are tracked separately below.

### Acceptance and final verification

- **Numeric regression — PASS in Chrome on LocalWP.** The original native number field stored the intermediate Latin `4` and dropped Persian digit entry in this browser. The replacement kept incomplete input local, accepted digit-by-digit and single-step Persian and Latin input, enforced the motif's 12–72 px bounds in the UI, and stored 46 across a Settings save/reload. Reset removed the override and restored inheritance. The PHP integer-validation checks passed.
- **Preview — PASS in Chrome.** All four motifs rendered on the real Draft 61 at 320, 375, 768, 1366 and 1440 px. The page stayed RTL with no horizontal overflow. Keyboard focus was visible on three service-content links. All four SVGs passed a local XML and reference allowlist check. The public Home and Services requests and the Draft preview omitted the ornament editor script.
- **Performance — measured on LocalWP.** For 12 paired `do_blocks()` runs with the Draft 61 preview context and warmup excluded, the medians were 10.54 ms off and 12.80 ms on. Six paired browser navigations gave median TTFB of 124.45 ms off and 128.35 ms on. One desktop load requested 22 distinct URLs with the pilot off and 25 with it on, including four new SVGs totaling 8,437 bytes uncompressed.
- **Final state.** Draft 61 matched its original post and metadata fingerprint. The pilot was read back as off. A concurrent change to the global CTA setting was retained when switching the pilot off. The final composite-fingerprint assertion detected concurrent metadata changes on pages 14 and 63. Both had fresh editor locks, no test wrote to either page, and no post was published by this work.
- **Art review pending.** The reference comparison, original-size component crops and live screenshots are in the LocalWP site's private `backups/WEBHODA-ornament-pilot-2026-12-03/preview` folder. The micro-geometric tile arrangement and central heading knot are approximations of the catalog raster.
