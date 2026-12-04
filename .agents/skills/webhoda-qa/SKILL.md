---
name: webhoda-qa
description: Verify scoped WEBHODA changes and release readiness with reproducible WordPress and browser checks.
---

# WEBHODA QA

Follow AGENTS.md. Confirm the actual site, environment and relevant runtime versions. Record browser, viewport and test conditions. Test the authorized change and plausible regressions. Reuse relevant evidence when the changed behavior cannot affect it. Account for email and data writes before testing forms or integrations.

- **PASS** means the executed check met its expected result and has evidence.
- **FAIL** means the executed check found a defect.
- **BLOCKED** names the dependency or access issue that prevented execution.
- **NOT TESTED** means the check was not executed.

Under STRATEGY-001, check the relevant customer journey, offer clarity, truthful service readiness, CTA destinations and conversion measurement (where approved). Report actual evidence separately from business hypotheses; never treat technical PASS as proof of increased revenue or profit.

## Relevant checks

- Verify the real Gutenberg editing and preview flow when affected. Check that existing blocks still validate, saved content persists where in scope, and the frontend renders the expected result.
- Compare the actual browser rendering with the approved image at comparable size. For affected UI, check desktop, mobile and 200% zoom. Check reflow at the equivalent of 400% zoom when relevant. Verify RTL, typography, ornament clearance, contrast, semantic headings, unique IDs, labels, accessible names, keyboard use, visible focus and reduced motion. Fix or report material mismatches. The owner approves appearance.
- Check applicable SVG and WordPress security controls, asset size and performance, SEO and interactions. Use measured data and name relevant conditions. Treat proposed pilot budgets as targets. Make WCAG claims only when the evidence and scope support them. Release readiness requires evidence that critical and high-severity defects and material untested risks have been addressed.

Report the expected and actual result, evidence and reproduction steps for defects. Include severity when it affects priority, any material untested risk and required action. Distinguish code inspection from browser execution and preserve independent review checkpoints under HUB-007 and HUB-009.
