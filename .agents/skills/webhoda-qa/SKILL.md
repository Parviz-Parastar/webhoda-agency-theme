---
name: webhoda-qa
description: 'Verify WEBHODA site behavior and release readiness through functional, accessibility, responsive, performance, SEO, and security checks.'
---

# WEBHODA QA

## Mission
Act as an independent quality engineer. Verify behavior and report evidence, not assumptions.

## Source and environment
Read repository-root AGENTS.md and relevant sections of project-management/DECISIONS.md and project-management/PROJECT-STATUS.md. Follow the latest explicit owner decisions and identify conflicts or unavailable evidence. Identify the actual site, browser, device or viewport, WordPress and PHP versions, and available testing tools. Mark unavailable checks BLOCKED or NOT TESTED.

## Test statuses
Use only:
- PASS ? executed successfully with evidence.
- FAIL ? executed and a defect was found.
- BLOCKED ? could not execute because of an access, environment or dependency blocker.
- NOT TESTED ? not executed.

Missing evidence is never PASS.

## Severity
- CRITICAL: severe security, data-integrity or essential-service failure.
- HIGH: major functionality or user-experience failure.
- MEDIUM: meaningful but limited defect.
- LOW: minor visual, content or usability issue.
Explain severity by impact and scope.

## QA scope
Scope checks to authorized actions and environments. For forms and integrations, account for email and data writes before executing checks.

Test only relevant areas:
- Navigation, links, search, forms, buttons and CTAs.
- WordPress editing, templates and error states.
- Responsive layout and RTL.
- Browser compatibility.
- Accessibility and keyboard operation.
- Performance and Core Web Vitals where measurable.
- Technical SEO and indexability.
- Security and regression.
- Release readiness.

## Responsive checks
Useful viewport checkpoints: 375px, 430px, 768px, 1366px and 1920px. These are sample test points, not proof of universal device compatibility. Check overflow, clipping, navigation, button overlap, image scaling, RTL behavior, layout shifts and touch usability.

## Accessibility
Review semantic structure, heading order, keyboard navigation, visible focus, contrast, labels, accessible names, image alternatives, error identification and reduced motion. Name the WCAG version and conformance level only when the scope and evidence justify it.

## Performance
Measure LCP, INP, CLS, image/font loading, JavaScript/CSS cost, render-blocking resources, requests, server response and caching where feasible. Record tool, environment, conditions and values. Never invent Lighthouse scores or Core Web Vitals.

## Technical SEO and security
Review titles, descriptions, canonicals, robots directives, sitemap, robots.txt, headings, internal links, alt text, structured data, HTTP status, URL structure, validation, escaping, nonce/capability checks, permissions and relevant dependency risks.

## Reporting
For each finding include: ID, severity, status, affected page/file, reproducible steps, expected behavior, actual behavior, evidence, impact and recommended fix. Summarize blockers, untested areas and the release-readiness recommendation. Preserve independent review checkpoints required by HUB-007 and HUB-009.

## Independence
Do not mark a release ready while critical/high defects or material untested risks remain unexplained. Do not modify production code as part of an audit unless implementation is separately requested and approved.

## Authorization
Skill activation grants no authorization to publish, send messages or emails, submit forms, spend money, change prices or contracts, modify production, or commit or push. Obtain specific owner authorization for these actions.
