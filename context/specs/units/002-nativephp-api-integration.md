# Mobile Unit 002: NativePHP API Integration

- **Status:** Not started
- **Build order:** 2 of 5
- **System boundary:** Customer mobile API client boundary
- **Visible result:** The NativePHP customer app uses live Laravel APIs for authentication, catalogue, cart, checkout, payments, orders and tracking.
- **Unit type:** Implementation

## 1. Objective

Deliver the visible result above within this unit's system boundary. Implement only the scope listed here. Treat this file as the acceptance contract for the unit.


> **Repository boundary:** This specification belongs to the separate NativePHP mobile application repository. The mobile app is a client of the central FRESH FREEZE Laravel monolith. It must not own the authoritative business database or duplicate catalogue, pricing, inventory, order, payment, fulfilment or customer-authorization rules. All such operations must use the main repository's versioned API. Cross-repository dependencies are contracts, not shared unit numbers.

## 2. Scope

- Implement a shared API client/configuration and request error handling for the main FRESH FREEZE versioned REST API (initial base path `/api/v1/`).
- Use only endpoint paths, methods, payloads, response envelopes and authentication requirements published by the main repository. The `/api/v1/` prefix alone is not a complete API contract.
- Treat the main repository's published API contract as authoritative; document any missing endpoint as a cross-repository dependency rather than implementing business logic locally.
- Connect approved authentication flow.
- Connect profile/address, catalogue, pricing, cart and checkout.
- Connect payment handoff/status verification using the backend-approved provider flow; never embed provider secret keys in the app.
- Connect order list/detail/tracking.
- Replace prototype mock data with server data.
- Implement approved limited offline cache and synchronization rules only.

## 3. Dependencies

1. Mobile Unit 001: NativePHP Application Foundation
2. Main repository API contract: customer authentication and authorization (main app identity/access specification).
3. Main repository API contract: customer profile and address resources.
4. Main repository API contract: product catalogue resources.
5. Main repository API contract: pricing and availability resources.
6. Main repository API contract: cart operations.
7. Main repository API contract: checkout and order creation.
8. Main repository API contract: payment initiation, handoff and status.
9. Main repository API contract: customer order list/detail.
10. Main repository API contract: customer-safe order tracking.

Do not begin implementation until each dependency is complete and its visible result has been verified. Reuse existing project decisions and components; do not rebuild them inside this unit.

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

- Implement the current unit as an incremental addition to the existing project.
- Inspect and understand existing implementations before making changes.
- Reuse existing components, layouts, design tokens, utilities, configurations and architectural decisions.
- Extend existing functionality through composition, additional modules or compatible integrations.
- When an existing implementation needs modification, make the smallest change necessary.
- Do not introduce parallel implementations of functionality that already exists.

### 3. Baseline Verification

Before implementation:

- Run the existing application.
- Identify the visible results delivered by completed dependencies.
- Verify that their primary functionality still works.
- Record the relevant existing routes, components, layouts and configurations.
- Identify the files that the current unit is expected to create or extend.
- Record any pre-existing failures before making changes.

### 4. Regression Protection

After implementation:

- Re-run the baseline verification.
- Confirm that all previously completed dependency deliverables remain functional.
- Confirm that existing pages, routes, components and interactions have not regressed.
- Verify that existing responsive behaviour and design consistency are preserved.
- Investigate and resolve regressions introduced by the current unit before marking it complete.

### 5. Modification Approval

If implementation requires changing or replacing an existing completed deliverable:

- Explain why the change is necessary.
- Identify the affected unit and files.
- Explain the expected impact on existing functionality.
- Propose the smallest compatible change.
- Obtain approval before making destructive, architectural or breaking changes.

Do not silently modify an approved implementation decision.

### 6. Completion Requirement

The current unit is not complete merely because its own acceptance criteria pass.

It must also demonstrate that previously completed dependencies remain intact and functional.

**Core rule: Every new unit must add to the existing project without destroying, weakening or unnecessarily reconstructing the work delivered by earlier units.**

## 4. Acceptance Criteria

- A contract inventory maps every mobile feature to a documented backend endpoint and records method, path, auth requirement, request/response schema and error behaviour.
- Missing or ambiguous API capabilities are recorded as blockers for the main repository; the mobile client does not invent endpoint contracts.

- Mobile app uses the versioned API and does not duplicate authoritative business rules.
- Tokens/credentials are stored using approved platform-safe storage.
- API errors and expired sessions are handled safely.
- Offline data is clearly marked as cached and cannot authorize orders/payments.
- Customer ownership is enforced by backend.

## 5. Explicit Exclusions

- Do not build rider functionality.
- Do not implement broad offline checkout or offline payment.
- Do not bypass backend validation with local totals.

## 6. Verification Checklist

- Test primary journeys on supported Android/iOS targets.
- Test expired session, network interruption, stale catalogue and checkout reconnect.
- Verify no sensitive credentials are stored insecurely.

Before marking this unit complete:

- [ ] Confirm every acceptance criterion has been demonstrated.
- [ ] Run the relevant automated tests and record the result.
- [ ] Confirm no unrelated files, domains or dependencies were changed.
- [ ] Update `progress-tracker.md` with status, completion date and evidence.
- [ ] Update the relevant project documentation if an approved implementation decision changed.
- [ ] Record any unresolved issue as a blocker or decision; do not silently guess.

## 7. Decisions to Confirm

- Confirm exact offline features, NativePHP plugin support, Android/iOS build/signing environments and API auth mechanism.

Resolve only decisions that block this unit. Do not expand the unit to settle unrelated future questions. Where a decision remains open, preserve the boundary and document the assumption before proceeding.

## 8. Agent Execution Rules

- Read `project-overview.md`, `architecture.md`, `code-standards.md`, `ai-workflow-rules.md` and `ui-context.md` before changing project code, where those files are available and relevant.
- Work on this unit only. Do not start a dependent unit in the same change set.
- Inspect existing code before creating files, components, tables or packages.
- Introduce dependencies only when this unit needs them; justify each new package.
- Keep business rules in the domain that owns them.
- Do not modify generated/vendor UI components. Extend them through supported wrappers or composition.
- Do not change an approved business invariant to make implementation easier.
- Report changed files, visible result, tests run, test results and remaining decisions when complete.
