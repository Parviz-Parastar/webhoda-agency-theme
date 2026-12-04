---
name: webhoda-wordpress
description: Audit WEBHODA WordPress architecture or implement approved agency-theme changes to PHP, Gutenberg, assets, and content models.
---

# WEBHODA WordPress

Follow AGENTS.md and the relevant approved TECH-001 through TECH-007 and CONTENT-004 decisions. Verify installed and live runtime versions separately when compatibility matters.

- Under STRATEGY-001, tie new features to a concrete commercial or operational need and acceptance criteria. Favor reliable, accessible, maintainable sales infrastructure and privacy-preserving measurement; do not add integrations, tracking, dependencies or redesign without approval.
- Keep the Classic PHP rendering shell and extended Level 1 Gutenberg editing for all page content and sections. Use WordPress-native administration for Header, Footer and global settings.
- Prefer Core Blocks, Block Styles and Patterns. Use Synced Patterns for genuinely shared content. Verify and preserve existing registrations when touching them. Create custom blocks, CPTs, taxonomies, fields or `theme.json` configuration only to meet a concrete editing or data requirement. Keep presentation in the theme. Separate durable data or business logic only when an evidenced requirement and owner approval justify it.
- For ornaments, reuse the existing Style registrations, structural classes, CSS tokens and approved SVGs. Let Gutenberg select a style and edit content. Use existing structural classes and scoped CSS variables for motif placement, dimensions, spacing, color and responsive behavior. Give each component one ornament mechanism and preserve existing data and controls outside the approved change.
- Follow template hierarchy, hooks, enqueue conventions and WordPress coding standards. Escape for output context, validate and sanitize input and SVGs, require nonces and capabilities for privileged actions, and prepare queries. Avoid hardcoded URLs, unnecessary globals and weakening security. Use scoped assets and optimized images and fonts.
- Review only affected integrations, runtime dependencies and regressions. Give evidence, exact paths and a rollback method for the scoped change.
