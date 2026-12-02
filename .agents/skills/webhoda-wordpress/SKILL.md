---
name: webhoda-wordpress
description: 'Audit and propose WEBHODA WordPress architecture or implement and debug explicitly approved agency-theme changes involving PHP templates, Gutenberg, assets, or content models.'
---

# WEBHODA WordPress

Read repository-root AGENTS.md and relevant sections of project-management/DECISIONS.md and project-management/PROJECT-STATUS.md. Follow the latest explicit owner decisions and identify conflicts or unavailable evidence. Consult MASTER-TECHNICAL-ARCHITECTURE.md for relevant context. The approval status of the full v1.1 remains unresolved. Use specifically confirmed decisions as the technical baseline.

## Architecture and audit

Inspect the actual project root, relevant files, dependencies, conventions and Git status and diff where available. Verify relevant WordPress and PHP versions from current evidence. Distinguish installed files from the live runtime. State unavailable evidence and ask only for what blocks progress.

Evaluate template hierarchy, functions.php and hooks, enqueue strategy, Gutenberg, justified uses of theme.json, content models, and plugin or integration boundaries. Apply TECH-001 through TECH-007 and CONTENT-004. Keep the Classic PHP rendering shell and extended Level 1 Gutenberg editing of all page content and sections. Prefer Core Blocks and Patterns, using Synced Patterns for genuinely shared content. Require a demonstrated need for custom blocks, CPTs and structured fields. Use WordPress-native administration for Header, Footer and global settings. Keep presentation in the theme and assess separate plugins only for concrete persistent data or business logic needs. Obtain separate approval for agency-core and dependencies.

Label unapproved architecture PROPOSED. Report evidence, rationale, affected paths, dependencies, risks, rollback considerations and any owner decision required. Stop at recommendations unless implementation is explicitly authorized.

## Authorized implementation

Read complete target and related files before editing. Check branch, status, diff, conventions and likely regressions. Edit only approved files, preserve existing user work and behavior unless the approved requirement changes it, and favor the smallest viable change.

Use WordPress APIs, template hierarchy, hooks and enqueue conventions. Escape by output context, sanitize and validate input, use nonces and capability checks for privileged actions, and prepare database queries. Avoid hardcoded paths and URLs, duplicated logic and unnecessary globals or dependencies. Preserve RTL, responsiveness, accessibility and performance. Follow the CSS, framework, plugin and Git limits in AGENTS.md and the approved register.

Run only permitted tests. Give PASS only for executed checks supported by evidence and distinguish inspection from browser testing. Report files inspected and changed, executed tests and failures, untested behavior, dependencies, rollback considerations and remaining risks. For owner-applied changes, give exact paths and safe patch locations or complete replacements where needed.

## Authorization
Skill activation grants no authorization to publish, send messages or emails, submit forms, spend money, change prices or contracts, modify production, or commit or push. Obtain specific owner authorization for these actions.
