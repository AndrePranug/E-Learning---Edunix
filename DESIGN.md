# DESIGN.md — Learnix E-Learning & Digital Product Marketplace

> **Purpose:** UI/UX implementation specification for the coding agent (Antigravity / OpenCode). Build the frontend directly in the Laravel application. Do not use Google Stitch.
>
> **Visual reference:** The user-provided Learnix homepage image. Treat it as the primary visual direction for the public homepage, not as a pixel-perfect template or a source of text/content to copy.
>
> **Project context:** Laravel 13, Tailwind CSS, MySQL, full Blade templates (no Vue, React, Inertia, or Filament for the frontend/admin UI), Alpine.js only where lightweight interaction is useful. The PRD is the source of product behavior and scope. This file is the visual and interaction specification.

---

## 1. Design direction

Build a polished, credible learning marketplace with the visual character of a modern education platform:

- **Dark navy + teal/cyan** hero and key brand accents.
- **Light, warm neutral** backgrounds for the content sections.
- Large editorial headline, clear hierarchy, generous but purposeful spacing.
- Photography / course imagery should be a major visual element. Use real, relevant image assets where available; avoid abstract placeholder blocks.
- Cards should feel designed and content-led—not a grid of identical generic boxes.
- Consistent typography, alignment, spacing, image ratios, and interaction patterns.
- Make the experience feel like a product that could be shipped, not a demo or a collection of generated sections.

### Anti-AI-slop directive

The user will provide additional anti-AI-slop skills. Read and follow those skills before implementing UI.

Do not:
- Produce a generic SaaS landing-page template with a predictable sequence of gradient hero, floating glass cards, logo strip, feature tiles, pricing, and CTA.
- Use gradients as a substitute for design. Use them sparingly and only when they serve the visual hierarchy.
- Add gratuitous blobs, glow effects, random floating shapes, excessive rounded pills, glassmorphism, decorative grids, or pseudo-3D elements.
- Use emoji as UI icons.
- Use the same card design for every section regardless of content.
- Make every heading oversized, every card rounded, or every section centered.
- Invent fake partner logos, awards, metrics, testimonials, ratings, instructor credentials, or claims. If real content is not available, use clearly identifiable local demo data without presenting it as factual proof.
- Leave broken image URLs, empty image placeholders, placeholder buttons, or links that lead nowhere.
- Use excessive animation, hover effects, or scroll-triggered motion.
- Generate a UI that is visually impressive but difficult to use, inaccessible, or inconsistent.

Do:
- Apply the supplied skill guidance in addition to this document.
- Use deliberate composition, contrast, editorial hierarchy, visual restraint, and consistent spacing.
- Use believable demo data and images during the UI-first phase.
- Build reusable Blade components without forcing all sections into the same visual pattern.
- Make responsive behavior, accessibility, and usability part of implementation—not a final polish task.

---

## 2. Brand and design system

### Brand identity

- Working brand name: **Learnix** (use this unless the project already has an agreed brand name).
- Personality: professional, approachable, modern, practical, empowering.
- Primary visual identity: deep navy with teal/cyan highlights.
- Avoid childish education imagery and overly corporate stock-template styling.

### Color tokens

Use Tailwind-compatible tokens or CSS variables. Tune contrast before use.

| Token | Suggested value | Use |
|---|---|---|
| Navy 950 | `#071B33` | Hero, dark navigation, dark sections |
| Navy 900 | `#0B2545` | Dark surfaces |
| Navy 800 | `#12365B` | Secondary dark surface |
| Teal 600 | `#0F9D98` | Primary brand/action accent |
| Teal 400 | `#45D6C7` | Highlight, hero accent |
| Cyan 300 | `#67E8E0` | Limited highlight accents |
| Ink | `#14243A` | Main text on light background |
| Slate 600 | `#52647A` | Supporting text |
| Surface | `#FFFFFF` | Cards and content surfaces |
| Warm background | `#F7F7F4` | Main page sections |
| Border | `#E4E8ED` | Borders and dividers |
| Success | `#15803D` | Success states |
| Warning | `#B45309` | Warning states |
| Error | `#B91C1C` | Error states |

Color should be used purposefully. Avoid using every accent color in a single section. Maintain WCAG-conscious contrast.

### Typography

- Use a clean sans-serif family such as Inter, Manrope, or another available high-quality UI font.
- Prefer clear weight hierarchy over excessive font-size variation.
- Hero headline: large, bold, tightly composed, responsive.
- Section titles: strong and concise.
- Body text: comfortable reading width and line-height.
- Small metadata: legible, not tiny or low-contrast.
- Avoid excessive uppercase text and letter spacing.

### Layout and spacing

- Use a consistent content container and responsive grid.
- Desktop content width: approximately 1160–1280px, adjusted to the design.
- Use consistent section spacing; avoid arbitrary spacing values across pages.
- Use a 12-column mental grid on desktop where helpful.
- Break into 1–2 columns on tablet as appropriate and single-column mobile layouts.
- Do not make the main content edge-to-edge unless the section intentionally calls for it.

### Shape, borders, and shadows

- Use restrained rounded corners, generally 10–16px for cards and 8–12px for controls.
- Use thin borders and subtle, realistic shadows only when needed for separation.
- Avoid excessive pill-shaped surfaces except for tags, badges, and small controls.
- Avoid stacked shadows and floating UI that lacks purpose.

### Icons

- Use a consistent icon library already installed in the project (prefer Lucide if available).
- If none is installed, assess whether installing one is appropriate; do not draw a collection of inconsistent icons manually.
- Icons should communicate actions or concepts, not decorate every heading.

---

## 3. Homepage visual specification

Use the supplied reference image as the primary inspiration for the homepage composition.

### 3.1 Header / navigation

Design a compact header integrated with the dark hero:

- Learnix logo/wordmark on the left.
- Main links: Home, Courses, Instructors, Blog, About Us, Contact.
- Active navigation state should be clear and restrained.
- Right side: Registration / Sign Up and a user/account icon or login entry.
- On mobile, use a working mobile menu; do not simply hide navigation.
- Header should not dominate the hero height.
- Use clear keyboard focus and accessible menu controls.

### 3.2 Hero

- Deep navy background, possibly with subtle tonal depth. Avoid excessive gradients or decorative shapes.
- Centered or balanced headline composition with a prominent visual accent:
  - Example headline: **Learn Anywhere, Anytime**
  - Supporting headline: **Empower Your Future**
  - Use content from the application where available; these are reference copy only.
- Supporting paragraph: concise explanation of learning with expert instructors.
- Course search input with search icon and submit action. Search must be functional or wired to the appropriate route.
- A small trust/eyebrow element above the headline can be used, but keep it restrained.
- Prominent student/learning photograph near the lower part of the hero, composed so it does not obstruct the text or search.
- Add 1–2 compact proof/stat cards only if supported by real or clearly marked demo content. Reference examples include ratings and learner counts; do not present fabricated metrics as actual platform metrics.
- Keep contrast strong. Avoid decorative lines and blobs that compete with the person/photo or headline.
- On mobile, stack content intentionally; ensure the headline, search and visual remain readable and well spaced.

### 3.3 Course category section

- Light warm/neutral background.
- Section title and concise supporting text.
- Display featured categories in a responsive grid (reference uses three prominent cards).
- Category cards should use contextual imagery, title, course count (demo count if needed), and a clear navigation affordance.
- Use a consistent image crop and focal point.
- Do not use plain gradient rectangles as category imagery.
- If categories are not yet available from backend, use a small, centralized demo dataset.

### 3.4 Value proposition / platform benefits

- Show 2–3 distinct benefits such as expert instructors, flexible learning, or community—only if they fit the product and content.
- Use a compact, editorial layout; avoid an arbitrary row of generic feature cards.
- Images and icons should support the message.
- This section should be visually distinct from category and course grids.

### 3.5 Featured / popular courses

- Section heading, supporting copy and category/filter controls if appropriate.
- Course card information hierarchy:
  1. Course image
  2. Course title
  3. Mentor/instructor
  4. Rating only when demo/real rating data exists
  5. Level, lesson count, duration where available
  6. Price
  7. Course detail action
- Desktop: 3 or 4 cards per row depending on width.
- Tablet: 2 cards per row.
- Mobile: 1 card per row or a compact scroll pattern only if usability is excellent; prefer accessible, non-forced scrolling.
- Course cards must not become dense or illegible.
- Make course image aspect ratios consistent.
- Provide functional category filtering or route navigation if implemented; do not create inert filters.
- Include a sensible “View all courses” link.

### 3.6 Learner stories / testimonials

- Use testimonial cards or a compact horizontal section with visual variety.
- Avoid fake success claims or invented identifiable people. Use clearly marked fictional demo content if necessary.
- No carousel autoplay.
- If carousel behavior exists, provide keyboard controls, buttons and reduced-motion support.
- Keep the section from becoming a copy of the course-card grid.

### 3.7 Additional homepage sections

Only include sections that are supported by the PRD and make sense for the homepage. Possible sections:
- Instructor/mentor spotlight.
- A concise CTA for prospective mentors.
- Free quiz teaser.
- Digital product spotlight or bundle.
- Newsletter only if there is a defined functional purpose.

Do not add sections just to make the homepage longer. The homepage should have a deliberate narrative and an appropriate visual rhythm.

### 3.8 Footer

- Clear footer on a neutral or dark surface.
- Links grouped logically: platform, learning, mentors, help, legal.
- Social links only when actual destinations exist.
- Newsletter form only if it is functional.
- Copyright and legal links.
- Do not invent external social profiles.

---

## 4. Public pages

Implement the public site using the same design system.

### 4.1 Course catalog

- Clear title and introductory copy.
- Search field.
- Category filter, level filter, price filter and sorting where feasible.
- Responsive course grid.
- Clear empty, loading and error states.
- Pagination or progressive navigation appropriate to the implementation.
- Filters must function and be reflected in the URL when practical.

### 4.2 Course detail

- Course title and short description.
- Mentor information and profile link.
- Course cover/preview media.
- Rating/review display only if supported by data.
- Price, purchase CTA and access information.
- Curriculum organized by sections and lessons.
- Preview lessons marked appropriately.
- Learning outcomes and audience information.
- FAQs only if content is available.
- Purchase state: not purchased, already enrolled, unavailable, pending payment, etc.
- Mobile layout should keep purchase information accessible without overwhelming content.

### 4.3 Mentor/instructor directory

- Browse/search mentors.
- Profile cards with image, name, specialization, concise bio.
- No fabricated credentials.
- Filters only when functional.

### 4.4 Mentor profile

- Profile image, name, expertise and bio.
- Published courses/products.
- Social links only when verified/configured.
- Avoid fake badges or inflated credibility signals.

### 4.5 Digital product catalog

- Product grid with cover previews, title, creator, price and type.
- Filters/search when functional.
- Product cards distinguish file-based products from courses without creating confusing visual differences.
- Provide accessible empty states and pagination.

### 4.6 Digital product detail

- Preview gallery.
- Title, description, creator, file type and contents/what is included.
- Price and purchase CTA.
- Clear digital-download delivery explanation.
- No claims about file contents unless supported.
- Display access/download status when the buyer is authenticated and entitled.

### 4.7 Free quiz page

- Public, friendly but focused quiz interface.
- Explain instructions and quiz format before starting.
- Clear progress and question navigation where appropriate.
- Answers should be accessible and keyboard operable.
- Result page should be readable and actionable.
- Do not use color alone to communicate correctness.

### 4.8 Blog

- Blog index with article cards, categories and search if available.
- Blog detail with readable typography, content width, metadata and related articles.
- No fake author details or fabricated publish dates.

### 4.9 About, contact and static pages

- Reuse typography, header and footer.
- Keep content layouts editorial and purposeful.
- Contact form should have validation and a working submit path or clearly documented UI-only behavior.

---

## 5. Authentication pages

Design a consistent, polished auth flow:

- Login.
- Registration.
- Forgot password.
- Reset password.
- Email verification.

Design principles:
- Focused form layout; no excessive distractions.
- Google sign-in option only if it is configured or represented as a clearly documented UI.
- Inline validation, error states and success states.
- Accessible labels, keyboard navigation and password visibility control.
- On desktop, an optional restrained brand/visual panel may accompany the form. On mobile, prioritize the form.

---

## 6. Buyer dashboard

Create a cohesive dashboard distinct from the public marketing site but still using the same brand system.

### Main navigation

- Sidebar or compact navigation rail on desktop.
- Mobile navigation that is easy to operate.
- Clearly indicate active menu and account identity.
- Avoid overly complex nested navigation in the MVP.

### Buyer dashboard overview

- Welcome/overview area.
- Continue learning section.
- Purchased courses.
- Recent digital products/downloads.
- Learning progress.
- Quiz history or relevant activity.
- Order/payment history access.
- Helpful empty states for a new account.

### My courses

- Course list and course progress.
- Continue learning action.
- Course access status.
- Search/filter only if useful.

### Course learning player

- Lesson content area (video or text).
- Course curriculum navigation.
- Current lesson and progress indicator.
- Mark lesson complete / next lesson action.
- Resources/downloads where available.
- Responsive layout: lesson content should remain primary, curriculum accessible on mobile.
- Avoid autoplay unless the product explicitly requires it and it is user-controlled.

### My digital products

- Purchased items.
- Download controls with entitlement checks.
- Download history or download availability indicators where available.
- Clear expired/blocked/error states if relevant.

### Quiz history

- Attempts, score, date and quiz title.
- Detail view only when supported.
- Avoid presenting scores as medical, psychological or professional diagnosis.

### Transactions

- Order list.
- Status, date, amount and order detail.
- Clear payment status labels.
- Refund status when applicable.

### Profile and settings

- Basic profile information.
- Account settings.
- Password/security settings.
- Avoid adding unsupported account controls.

---

## 7. Mentor dashboard

Mentor pages should prioritize course/product management and transparent earnings.

### Mentor navigation

Suggested menu:
- Overview
- My Courses
- Create Course
- My Digital Products
- Students / Learners
- Earnings
- Payouts
- Profile / Settings

### Mentor overview

- Published and draft courses.
- Product/course performance summaries only when supported.
- Recent learner activity.
- Earnings overview with clearly explained status labels.
- Payout status.

### Course management

- Course list with statuses (draft, pending review, published, rejected).
- Create/edit course flow.
- Course builder with sections and lessons.
- Lesson types: video and text.
- Resource attachments.
- Preview and publishing workflow.
- UI should guide users through creation without presenting an overwhelming form all at once.

### Digital product management

- Product list.
- Create/edit product.
- Upload files and preview media.
- Product status and moderation.
- Clear validation and upload feedback.

### Learner/student management

- List of enrolled learners.
- Course-specific learners when relevant.
- Avoid displaying unnecessary personal data.

### Earnings

- Sales summary.
- Gross sales, platform commission, mentor net earnings and adjustments.
- Ledger/history.
- Pending vs available vs paid balances clearly explained.
- Show commission rate and calculation context per sale, not merely a single unexplained total.
- Use real calculations once connected; UI phase may use realistic demo data.

### Payouts

- Available balance.
- Request payout UI.
- Payout history and statuses.
- Validation and confirmation states.
- Do not imply a payout has been processed unless the backend confirms it.

---

## 8. Admin dashboard

Admin interface should be professional, dense enough for operational tasks, and not a generic dashboard filled with meaningless charts.

### Admin navigation

Suggested areas:
- Overview
- Users
- Mentors
- Courses
- Digital Products
- Categories
- Quiz Management
- Orders
- Refunds
- Commission Settings
- Payouts
- Content / Blog
- Reports
- Settings / Audit Log

### Admin overview

- Relevant metrics with defined meanings.
- Recent orders and activity.
- Pending moderation queue.
- Pending payout requests.
- Metrics/charts only when they can be grounded in actual data. During UI-only development, mark datasets as demo.

### Management tables

- Search.
- Filters.
- Sorting.
- Pagination.
- Status indicators.
- Row actions.
- Responsive handling; on small screens, use a sensible stacked view or horizontal overflow with controls, not a broken table.
- Confirmation for destructive actions.
- Empty, loading, validation and error states.

### Moderation

- Review course/product details.
- Preview content.
- Approve, reject or request changes with reason where appropriate.
- Show statuses clearly.

### Commission configuration

- Admin-controlled default commission.
- Course/product-specific override where supported by the PRD.
- Explain that commission settings apply to relevant future transactions according to the business rules.
- Avoid ambiguous percentage input; display and validate the unit.

### Payout administration

- Payout request list.
- Mentor, amount, request date and status.
- Review and approve/reject actions.
- Payment reference and confirmation UI.
- Do not show completed state before the system confirms the action.

### Orders and refunds

- Searchable order list.
- Order details.
- Payment status.
- Refund workflow.
- Use explicit confirmations and clearly display state transitions.

---

## 9. Reusable UI components

Build components where reuse is meaningful. Names are suggestions; adapt to the existing codebase.

### Public components

- `layouts/public.blade.php`
- `components/public/header`
- `components/public/footer`
- `components/course-card`
- `components/category-card`
- `components/mentor-card`
- `components/product-card`
- `components/section-heading`
- `components/search-field`
- `components/filter-bar`
- `components/pagination`
- `components/empty-state`
- `components/alert`
- `components/button`
- `components/badge`

### Dashboard components

- Dashboard layout and navigation.
- Breadcrumbs.
- Stat/metric cards (only when useful).
- Data table.
- Status badge.
- Dropdown/action menu.
- Modal/confirmation dialog.
- Form field and validation.
- Empty state.
- Pagination.
- Toast/notification.

Do not over-componentize simple one-off layouts. Component reuse must improve maintainability and consistency.

---

## 10. UI behavior and interaction quality

Implement appropriate UI behavior for the frontend phase:

- Navigation links should route to real page endpoints or intentionally documented placeholders.
- Search and filter controls should be functional when the corresponding page/data is present.
- Form validation should be visible and accessible.
- Buttons must have a meaningful action; do not leave decorative/inert buttons.
- Dialogs should support keyboard navigation and focus management.
- Menus should open/close predictably.
- Mobile menu must work.
- Course curriculum expand/collapse should work.
- Tabs should change content, not just visual state.
- Pagination should function if data is present.
- Download, purchase, payout and admin action buttons should be UI-only during frontend mock phase, clearly separated from actual transaction logic and never falsely claim successful payment or payout.
- Use loading, success, error, disabled and empty states where appropriate.
- Prefer subtle transitions. Respect reduced-motion preferences.

---

## 11. Responsive requirements

Test and implement at minimum:
- Small mobile (approximately 360px width).
- Larger mobile (approximately 430px width).
- Tablet (approximately 768px).
- Laptop (approximately 1280px).
- Desktop/wide (approximately 1440px and above).

Guidelines:
- No horizontal page overflow.
- Hero composition reflows intentionally.
- Navigation adapts to mobile.
- Course/category grids adapt logically.
- Dashboard side navigation collapses or transforms into a mobile pattern.
- Forms remain easy to use on touch devices.
- Images preserve useful crop and subject visibility.
- Buttons and controls have appropriate touch targets.
- Tables have an intentional mobile treatment.

---

## 12. Accessibility

- Semantic HTML.
- Correct heading hierarchy.
- Visible keyboard focus.
- Labels for every input.
- Accessible names for icon-only buttons.
- Alt text for meaningful images; empty alt for decorative images.
- Contrast-conscious colors.
- Keyboard operable menus, dialogs, tabs and quizzes.
- Do not communicate statuses solely through color.
- Respect reduced motion.
- Avoid unnecessary auto-playing media.

---

## 13. Assets and image handling

- Use relevant, consistent, high-quality imagery.
- For course thumbnails and category imagery, use image assets that are relevant to the subject.
- If sourcing remote assets, ensure they are suitable for development and do not depend on unreliable hotlinking for production.
- Prefer a centralized asset strategy. Keep asset names descriptive.
- Avoid logos, watermarks or copyrighted brand marks not belonging to the platform.
- Do not use random images merely to fill cards.
- Use a consistent crop ratio for course cards and category cards; hero imagery may use a custom composition.
- Keep a fallback image for missing content.

---

## 14. Laravel implementation constraints

- Laravel 13.
- Tailwind CSS.
- Blade templates for all UI.
- Alpine.js for lightweight interactions only when useful.
- MySQL is the planned database.
- Do not introduce Vue, React, Inertia, Filament, or another UI framework unless the project owner explicitly changes the stack.
- Reuse the existing project structure and dependencies; inspect the project before making assumptions.
- Avoid adding dependencies without a clear reason.
- Keep templates, components and styles maintainable.
- Use route names and layouts consistently.
- Do not hardcode production credentials or secrets.
- Follow the PRD for product rules and role permissions.
- During UI-first implementation, use mock/demo datasets in a clear and centralized manner; do not fabricate real transactions, user statistics or financial outcomes.
- Keep UI work decoupled from backend domain logic so later integration does not require rewriting the entire interface.

---

## 15. UI-first implementation sequence

Implement in the following order to keep the design consistent and prevent scope drift. This sequence is for UI implementation and does not authorize prematurely building backend business logic.

### Phase 1 — Design foundation

- [ ] Inspect current repository, Laravel version, routes, dependencies and existing frontend.
- [ ] Read `PRD.md`, this `DESIGN.md`, `PROGRESS.md` (if present), `AGENTS.md` (if present), and all user-supplied anti-AI-slop skills.
- [ ] Establish design tokens, typography, buttons, form controls, card styles and layouts.
- [ ] Establish public, buyer, mentor and admin layouts.
- [ ] Build basic responsive header/footer.
- [ ] Ensure the initial foundation does not break existing functionality.

### Phase 2 — Public homepage

- [ ] Header/navigation.
- [ ] Hero.
- [ ] Category section.
- [ ] Platform benefits section.
- [ ] Featured courses.
- [ ] Mentor or learner story section as appropriate.
- [ ] Footer.
- [ ] Responsive states and meaningful interactions.
- [ ] Review visual consistency and quality before moving on.

### Phase 3 — Catalog and detail pages

- [ ] Course catalog.
- [ ] Course detail.
- [ ] Mentor directory.
- [ ] Mentor profile.
- [ ] Digital product catalog.
- [ ] Digital product detail.
- [ ] Free quiz.
- [ ] Blog and static pages.

### Phase 4 — Authentication

- [ ] Login.
- [ ] Registration.
- [ ] Forgot/reset password.
- [ ] Verification UI.
- [ ] Responsive and validation states.

### Phase 5 — Buyer dashboard

- [ ] Overview.
- [ ] My courses.
- [ ] Learning player.
- [ ] Digital products/downloads.
- [ ] Quiz history.
- [ ] Transactions.
- [ ] Profile/settings.

### Phase 6 — Mentor dashboard

- [ ] Overview.
- [ ] Course management.
- [ ] Course builder.
- [ ] Digital product management.
- [ ] Learner management.
- [ ] Earnings and ledger.
- [ ] Payouts.
- [ ] Profile/settings.

### Phase 7 — Admin dashboard

- [ ] Overview.
- [ ] User and mentor management.
- [ ] Course/product moderation.
- [ ] Category management.
- [ ] Quiz management.
- [ ] Orders/refunds.
- [ ] Commission configuration.
- [ ] Payout management.
- [ ] CMS/blog.
- [ ] Reports and audit log.

### Phase 8 — UI review

- [ ] Review all pages at the specified breakpoints.
- [ ] Check all links, controls, menus, tabs, forms and buttons.
- [ ] Check loading, empty, error, disabled and success states.
- [ ] Review accessibility and keyboard behavior.
- [ ] Check for placeholder content, broken images, inconsistent styles and AI-slop patterns.
- [ ] Fix problems before moving to backend integration.

---

## 16. Agent execution rules

1. **Inspect before modifying.** Check the existing codebase and follow its established patterns where sound.
2. **Read project documents and skills first.** The PRD defines features and business requirements; this file defines UI/design direction; user-provided skills provide additional implementation/design quality guidance.
3. **Work in the UI-first sequence.** Do not start implementing payment processing, commissions, ledger logic or other backend business logic merely because a corresponding UI exists. Keep the UI ready for later integration.
4. **Do not skip the design foundation.** Reuse tokens, layouts and components.
5. **Do not create all pages in one unreviewed giant pass.** Implement one phase or coherent group of pages at a time and review it.
6. **Avoid fabricated real data.** Mock data must be clearly treated as mock data.
7. **Do not leave inert controls.** Implement their UI behavior, connect to an existing route, or clearly document that they are intentionally UI-only pending backend work.
8. **Preserve existing project functionality.** Do not remove or replace working code without a reason.
9. **Do not add unnecessary dependencies.**
10. **After each phase**, summarize the pages/components completed, files changed, remaining UI issues, and next phase. Update `PROGRESS.md` if it exists.
11. **Do not mark a phase complete** until its responsive and interaction checks have been performed.
12. **Quality over quantity.** Do not add sections, visual effects, or components solely to make the application appear more complete.

---

## 17. Definition of done for UI

A page or phase is considered complete when:

- It follows the brand/design direction and the supplied skills.
- It looks intentional and professionally designed—not like a generic generated template.
- It is responsive across the defined breakpoints.
- Its navigation and controls behave as expected.
- It has appropriate loading, empty, error, validation and disabled states where relevant.
- It uses realistic and centralized demo data when backend data is not yet available.
- It does not falsely imply a completed transaction or financial action.
- It has accessible semantic structure and keyboard behavior.
- It does not contain broken images, fake claims, random decorative UI or unnecessary effects.
- It has been reviewed in the browser, not only judged from the source code.

---

**Primary visual reference:** Use the user-provided Learnix homepage screenshot as the visual anchor for the public homepage. Match its navy/teal identity, prominent visual hero, clean course discovery sections and overall balance, while creating an original, consistent interface for the remaining pages.
