# AGENTS.md — Project Agent Instructions

These instructions apply to coding agents working in this repository (including OpenCode and Antigravity). Read and follow them before making changes.

## 1. Project context and source of truth

This project is a learning marketplace and digital-product platform.

Read these documents before implementation:
- `PRD.md` — product scope, requirements, workflows, roles and business rules.
- `DESIGN.md` — design system, visual direction, page specifications and UI quality requirements.
- `PROGRESS.md` — implementation status and current priorities, if present.
- Any additional project skills or instructions supplied by the owner.

When documents conflict:
1. Follow explicit, most recent project-owner instructions.
2. Follow the PRD for product behavior and scope.
3. Follow DESIGN.md for visual/UI requirements.
4. Follow this file for agent workflow and engineering guardrails.
5. Follow existing code conventions when they do not conflict with the above.

Do not invent missing business rules. Identify gaps and report them or make a conservative, clearly documented assumption when implementation must proceed.

## 2. Technology constraints

Expected stack:
- Laravel 13
- PHP (use the version configured for the repository/environment)
- Blade for frontend rendering
- Tailwind CSS
- Alpine.js only for lightweight UI interactions when needed
- MySQL as the planned database

Do not introduce the following unless the project owner explicitly approves:
- Vue
- React
- Inertia
- Filament
- A second frontend framework or component system
- Unnecessary packages, abstractions, or build tooling

Inspect the actual repository and existing dependencies before assuming the stack is fully configured. Prefer the project's existing patterns and dependencies when sound.

## 3. Working principles

- Inspect first; edit second.
- Make changes in small, reviewable steps.
- Prefer simple, maintainable solutions over clever abstractions.
- Keep the code readable and consistent with Laravel conventions.
- Avoid unrelated refactors.
- Do not delete, replace or weaken working features without a clear reason.
- Do not hardcode secrets, credentials or environment-specific sensitive values.
- Do not claim tests, builds, commands or browser checks passed unless you actually ran them and observed the result.
- Report blockers honestly.

## 4. UI quality and anti-AI-slop

The owner may supply design/anti-AI-slop skills. Read and follow them; they are additional guidance, not optional.

UI must look intentional, cohesive, useful and production-minded—not like a generic AI-generated template.

Avoid:
- Generic SaaS/marketplace layouts assembled from predictable blocks without design reasoning.
- Unnecessary gradients, glow, glassmorphism, blobs, decorative grids or floating shapes.
- Excessive rounded cards, pill buttons, shadow layers or arbitrary accent colors.
- Emoji used as UI icons.
- Repetitive cards and sections with identical composition.
- Decorative elements that interfere with content, readability or accessibility.
- Fake logos, claims, reviews, ratings, credentials, user counts, sales figures or testimonials presented as real.
- Placeholder controls that look functional but do nothing.
- Broken images or random images unrelated to the content.
- Excessive motion, autoplay carousels or attention-grabbing animation.

Do:
- Follow `DESIGN.md` and the project's provided skills.
- Use consistent design tokens, typography, spacing, alignment and interaction patterns.
- Use restrained color, shadows and decorative elements.
- Use meaningful, high-quality imagery and sensible image crops.
- Make accessibility, mobile usability and content hierarchy part of the design.
- Prefer content-led layouts and purposeful composition.
- Use mock data only when appropriate to the UI-first stage, and keep it clearly identified and centralized.
- Use an established icon library already present in the project, such as Lucide, when suitable. Avoid inconsistent icon styles.

## 5. UI-first development stages

Follow the phased implementation sequence in `DESIGN.md` and `PROGRESS.md`, if present.

Unless the owner explicitly changes the plan, the initial development priority is:
1. Design foundation and shared UI patterns.
2. Public homepage.
3. Public catalogs and detail pages.
4. Authentication UI.
5. Buyer dashboard.
6. Mentor dashboard.
7. Admin dashboard.
8. UI review and integration preparation.

Do not implement backend business logic ahead of the planned phase simply because a screen contains a corresponding button or display.

During UI-first work:
- Use centralized demo/mock data as appropriate.
- Keep page templates ready for later integration with real data.
- Do not simulate successful payments, refunds, earnings transfers, download entitlements or payout processing in a way that could be mistaken for real operation.
- Clearly document controls that are intentionally UI-only pending backend integration.

## 6. Product and role boundaries

The product supports these roles as described in the PRD:
- Admin
- Mentor
- Buyer (Pembeli)

Follow role permissions and workflow requirements in the PRD. Do not assume that hiding a menu item is sufficient authorization. When backend functionality is implemented, enforce authorization server-side.

A user may have more than one role/capability if the PRD permits it. Do not create rigid role assumptions that conflict with the product requirements.

## 7. Laravel engineering practices

When implementing backend work in its planned phase:

- Use Laravel conventions and the repository's established architecture.
- Use named routes and route grouping consistently.
- Validate user input server-side using appropriate validation mechanisms.
- Use authorization policies/gates or appropriate permission checks.
- Protect against mass assignment, CSRF, XSS and insecure file access.
- Never trust client-side price, commission, payment or balance values.
- Keep payment and financial calculations on the server.
- Use transactions where multiple database changes must remain consistent.
- Make payment webhook handling idempotent.
- Store and verify payment state from trusted server-side sources.
- Secure downloads by checking entitlement/authorization on every request.
- Use appropriate pagination rather than loading unbounded collections.
- Avoid N+1 queries and use eager loading when appropriate.
- Use migrations for schema changes; do not make undocumented manual database changes.
- Use seeders/factories for development data only, never to create fake production activity.
- Keep secrets in environment configuration; never commit `.env` or credentials.
- Do not expose private files or sensitive user data.
- Follow secure logging practices; avoid logging secrets or payment-sensitive details.

Do not prematurely implement or choose a payment provider unless the owner and PRD have established it.

## 8. Blade, Tailwind and Alpine practices

- Keep Blade templates organized and readable.
- Extract reusable components when reuse improves consistency and maintainability.
- Do not over-componentize unique, simple sections.
- Use semantic HTML.
- Prefer Tailwind utilities and project-defined tokens over scattered custom CSS.
- Avoid excessive arbitrary values when a consistent token can be used.
- Keep custom CSS scoped and purposeful.
- Use Alpine.js for small behaviors only; avoid duplicating server-side business logic in client code.
- Ensure forms have labels, validation feedback and appropriate error states.
- Ensure interactive elements are keyboard accessible.
- Keep responsive behavior intentional and test it.

## 9. UI interaction requirements

- Every button and interactive element must have a defined behavior.
- Link to real routes when those routes exist.
- If a feature is not yet implemented, clearly document its pending state rather than pretending it works.
- Search, filters, sorting, tabs, menus, dialogs and pagination should work when included in the completed UI phase.
- Provide appropriate loading, empty, error, disabled, validation and success states.
- Use accessible focus handling for dialogs and menus.
- Respect reduced-motion settings.
- Avoid autoplay content unless explicitly required and user-controlled.

## 10. Images and other assets

- Use appropriate assets that are relevant to the page content.
- Avoid random stock imagery or inconsistent image styles.
- Use consistent aspect ratios for repeated card types.
- Preserve subject visibility and use meaningful `alt` text for informative images.
- Use empty `alt` for purely decorative images.
- Do not use copyrighted logos or brand marks without authorization.
- Avoid production dependence on unreliable remote hotlinked images.
- Use fallbacks for missing assets.
- Do not generate fake profile photos or credentials that could be mistaken for real platform users or mentors.

## 11. Accessibility, responsiveness and quality checks

Review pages and workflows at these widths or equivalent device breakpoints:
- 360px mobile
- 430px mobile
- 768px tablet
- 1280px laptop
- 1440px+ desktop

Check:
- No unintended horizontal overflow.
- Layout, navigation and forms adapt appropriately.
- Buttons and touch targets are usable.
- Text remains legible.
- Images crop appropriately.
- Dashboard tables have an intentional small-screen treatment.
- Keyboard focus is visible.
- Menus, tabs, dialogs and controls are keyboard operable.
- Contrast and semantics are appropriate.
- Statuses are not conveyed by color alone.

Run relevant checks when possible, such as:
- Laravel tests.
- PHP syntax checks.
- Frontend build.
- Linting, if configured.
- Browser/UI verification, if the agent's environment supports it.

Do not claim visual verification if the UI was not actually opened and checked.

## 12. Data integrity and financial UI

The marketplace includes courses, digital products, orders, commissions, mentor earnings, ledger records, refunds and payouts as defined in the PRD.

When these features are implemented:
- Follow the PRD's business rules.
- Do not derive trusted monetary values from browser state.
- Keep transaction, commission and ledger records consistent.
- Preserve transaction-specific commission snapshots where required.
- Distinguish pending, available, paid, refunded and adjusted balances.
- Do not silently alter historical financial records.
- Do not display demo financial data as real.
- Do not imply an order, refund or payout succeeded before server confirmation.

## 13. Security and privacy

- Enforce authentication and authorization where required.
- Validate all inputs.
- Secure uploaded files and downloads.
- Restrict file types and sizes based on requirements.
- Do not expose sensitive user data unnecessarily.
- Do not expose admin routes or data to unauthorized users.
- Protect account and session flows.
- Use secure defaults.
- Do not commit secrets or private files.
- Avoid using personal data in demo fixtures.

## 14. Git and change management

- Inspect git status before modifying files.
- Do not discard the owner's uncommitted changes.
- Do not reset, clean, force-push or rewrite history unless explicitly authorized.
- Keep changes focused on the current task/phase.
- Avoid editing generated files unnecessarily.
- Explain significant changes and any migration or configuration impact.
- Do not create a commit unless explicitly asked or the project workflow requires it.

## 15. Progress tracking and agent reports

If `PROGRESS.md` exists, keep it updated after each coherent implementation phase:
- Mark items complete only after implementation and relevant verification.
- Record blockers and unresolved decisions.
- Record what was tested.
- Record the next concrete task.
- Do not use progress tracking as a substitute for tests or browser review.

At the end of each task, provide a concise report:
1. **Completed:** what was implemented.
2. **Files changed:** key paths.
3. **Verification:** commands/checks actually performed and results.
4. **Limitations/blockers:** what remains or was not verified.
5. **Next step:** the next task from the project roadmap.

## 16. Completion criteria

A task is not complete merely because code was written.

Consider it complete only when:
- It meets the requested scope and PRD requirements.
- It respects the design and supplied skills.
- It does not unnecessarily disrupt existing features.
- The relevant checks have been run and their results reported.
- UI work has been reviewed at relevant breakpoints and interaction states, when browser verification is available.
- No fake success states, inert controls or fabricated real data remain in the completed scope.
- Remaining work and limitations are documented.

**Prioritize maintainability, correctness, user experience and thoughtful design over speed, excessive abstraction or volume of generated code.**
