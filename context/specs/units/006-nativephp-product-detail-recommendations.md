# Unit 046: NativePHP Product Detail Recommendations

- **Status:** Draft — reconcile with the NativePHP repository tracker
- **Build order:** 46 of 48
- **System boundary:** Separate NativePHP mobile repository / product detail presentation boundary
- **Visible result:** Mobile customers can view up to four complementary products on a product detail screen and deliberately select a recommended product, variation and quantity before adding it to their cart.
- **Unit type:** Implementation

## 1. Objective

Implement the product-detail recommendation experience in the existing NativePHP mobile application. Consume the recommendation API delivered by main-monolith Unit 043 and reuse existing mobile product and cart workflows.

Deliver the visible result within this unit's system boundary. Implement only the scope listed here. Treat this file as the acceptance contract for the unit.

> **Repository boundary:** This is a companion specification for the separate NativePHP mobile repository. The Laravel monolith owns recommendation data, product eligibility, pricing, inventory, cart rules and the versioned API. This unit implements mobile presentation and client interaction only.

## 2. Scope

- Inspect the mobile repository before deciding file paths, navigation changes or component structure.
- Display up to four recommendations on eligible product detail screens.
- Show product image, name, current API-provided price and availability using existing mobile product-card conventions.
- Allow navigation to recommended product detail using existing mobile navigation.
- Allow quantity selection and require variation selection when the product has selectable variations.
- Add selected products through the existing mobile cart API/client operation.
- Refresh cart state using existing mobile state-management conventions.
- Handle loading, empty, unavailable, network failure, API failure and add-to-cart result states.
- Do not cache prices or availability as authoritative purchasing data.

## 3. Dependencies

1. Main monolith Unit 043: Customer Recommendation Retrieval API must be implemented and its contract published.
2. Mobile repository's existing product catalogue and product detail units must be complete.
3. Mobile repository's existing cart integration must be available.

Do not begin implementation until each dependency is complete and its visible result has been verified. Reuse existing project decisions and components; do not rebuild them inside this unit. The cross-project reference number above does not establish execution order or prove that the mobile dependencies exist.

## Completed Unit Protection and Incremental Implementation

All previously completed units are established project deliverables. Their implementation, functionality, visual results, architecture and approved decisions must be preserved.

### 1. Protect Completed Work
- Treat every completed dependency as an existing, working part of the project.
- Do not replace, recreate, reset, overwrite or remove previously implemented functionality.
- Do not rebuild components, layouts, pages, routes, styles or infrastructure already delivered by completed units.
- Do not replace an existing application entry point, build configuration, routing system or component architecture without explicit approval.
- Do not modify files belonging to completed units unless the current unit genuinely requires an extension or integration change.
- Preserve existing functionality, styling, responsive behaviour, interactions and component contracts.

### 2. Extend, Do Not Rebuild
- Inspect and understand existing implementations before making changes.
- Reuse existing components, layouts, design tokens, utilities, configurations and architectural decisions.
- Extend existing functionality through composition, additional modules or compatible integrations.
- Make the smallest change necessary when an existing implementation needs modification.
- Do not introduce parallel implementations of existing functionality.

### 3. Baseline Verification
Before implementation:
- Run the existing application and relevant test suite.
- Identify the visible results delivered by completed dependencies.
- Verify their primary functionality.
- Record relevant routes, components, services, models, migrations and configurations.
- Identify files expected to be created or extended.
- Record pre-existing failures before making changes.

### 4. Regression Protection
After implementation:
- Re-run baseline verification.
- Confirm dependency deliverables remain functional.
- Confirm existing pages, routes, components, APIs and interactions have not regressed.
- Investigate and resolve regressions introduced by this unit.

### 5. Modification Approval
If implementation requires changing or replacing a completed deliverable:
- Explain why the change is necessary.
- Identify affected units and files.
- Explain the impact and propose the smallest compatible change.
- Obtain approval before destructive, architectural or breaking changes.

### 6. Completion Requirement
The unit is not complete merely because its own acceptance criteria pass. It must also demonstrate that previously completed dependencies remain intact and functional.

**Core rule: Add to the existing project without destroying, weakening or unnecessarily reconstructing earlier work.**


## 4. Acceptance Criteria

- [ ] Mobile product detail displays eligible API recommendations up to the configured response limit.
- [ ] Product detail remains usable when recommendation retrieval fails.
- [ ] Customer must explicitly choose a recommended product and quantity.
- [ ] Required variation must be selected before add-to-cart.
- [ ] Existing cart operation is used; no duplicate mobile cart logic is created.
- [ ] Mobile UI follows the repository's existing design, accessibility and navigation conventions.
- [ ] No recommendation relationships or business rules are hard-coded in the mobile client.

## 5. Explicit Exclusions

- Cart-screen recommendation display (Unit 047).
- Backend or API implementation.
- Offline purchase guarantees or local authoritative pricing/stock.
- Automatic cart additions.

## 6. Verification Checklist

- [ ] Test zero and multiple recommendations.
- [ ] Test product navigation, variation selection and quantity selection.
- [ ] Test add-to-cart success/failure and cart refresh.
- [ ] Test network/API failure and unavailable product handling.
- [ ] Verify supported device sizes and the repository's build/test process.

Before marking this unit complete:
- [ ] Confirm every acceptance criterion has been demonstrated.
- [ ] Run relevant automated tests and record results.
- [ ] Confirm no unrelated files, domains or dependencies were changed.
- [ ] Update the project progress tracker with status, completion date and evidence.
- [ ] Record unresolved issues as blockers or decisions; do not silently guess.

## 7. Decisions to Confirm

- Confirm NativePHP version, UI stack and navigation/state conventions from the actual mobile repository.
- Confirm whether product cards or variation selectors can be reused.
- Confirm the exact API client response mapping from Unit 043.

Resolve only decisions that block this unit. Preserve approved business invariants. Where a decision remains open, document the assumption and obtain approval before implementation if it affects data integrity, security, purchasing or architecture.

## 8. Agent Execution Rules
- **Repository boundary: NativePHP mobile repository only.** Do not implement mobile screens, navigation, local persistence or mobile packages in the Laravel monolith.
- Before implementation, inspect the mobile repository's own `AGENTS.md`, specification tracker, architecture, coding standards, navigation, state management, API client, design system and test setup.
- Treat the Laravel monolith API as the sole authority for recommendation associations, product eligibility, prices, stock, cart validation and business rules.
- Do not create a mobile recommendation database, duplicate recommendation rules, or hard-code product relationships.
- Reuse existing mobile API client, product models, cart operations, design components, loading/error patterns and offline/cache conventions.
- Follow the mobile repository's own unit format and numbering. The 046/047 labels here are proposed cross-project sequence labels; reconcile them with its tracker before adoption.
- Do not change Laravel API contracts from the mobile repository. Raise contract gaps against Unit 043 instead.
- Work on this unit only and report changed files, device/build verification, tests, API assumptions and unresolved issues.

