# FreshFreeze NativePHP Context Review

## Summary
The archive has a sound client/server split. The NativePHP app is a separate mobile client; the main Laravel monolith owns authoritative business data, rules and `/api/v1/` contracts.

This is a context-document review only. The actual NativePHP source repository was not included, so no source code, package versions, routes or runtime behaviour were inspected or changed.

## Adjustments made

| File | Adjustment | Reason |
|---|---|---|
| `code-standards.md` | Removed statement that React/NativePHP repository placement is undecided; added NativePHP-specific rules. | Conflicted with the already-confirmed separate mobile repository in `architecture.md`. |
| `specs/units/SPEC-TRACKER.md` | Distinguished local mobile sequence 001–005 from cross-project references 046–048. | Avoids treating monolith numbering as mobile build order. |
| `specs/units/006-...md` | Changed 046 to cross-project reference and status to draft. | Prevents a false local build-order/status assumption. |
| `specs/units/007-...md` | Changed 047 to cross-project reference and status to draft. | Same numbering issue; dependencies must exist first. |
| `specs/units/008-...md` | Marked 048 as a main-monolith acceptance unit, not mobile implementation. | Keeps cross-repository acceptance work in the correct repository. |
| `specs/units/001-...md` | Isolated mock data and made platform support evidence-based. | Prevents mock business data leaking into production and unsupported platform claims. |
| `specs/units/002-...md` | Added an API contract inventory gate and payment-secret warning. | `/api/v1/` alone is not a complete endpoint contract. |
| `ui-contexts.md` | Added native layout, safe-area, text-scaling and touch-target notes. | Web pixel/grid rules do not map directly to native UI. |
| `specs/units/MOBILE-IMPLEMENTATION-GUIDE.md` | Added client architecture, API, auth, cache, payment, push and release guidance. | Gives the mobile implementation agent a concise NativePHP-specific operating guide. |

## Short technical recommendations

1. **Keep Laravel monolith authoritative.** No mobile business database.
2. **Confirm NativePHP version first.** Verify platform/plugin support before selecting packages.
3. **Build one shared API client.** Centralize auth, errors, timeouts and response parsing.
4. **Use secure device storage.** Never store tokens in plain preferences or bundled config.
5. **Treat cache as display-only.** Revalidate price, stock and order/payment state on the server.
6. **Do not invent API endpoints.** Block integration until the main API contract is published.
7. **Push is split responsibility.** Mobile registers tokens; backend decides and dispatches events.
8. **Payments stay server-authoritative.** Client handoff/return is not proof of payment.
9. **Test real targets.** Do not claim iOS/Android support without build/device evidence.
10. **Keep recommendation units downstream.** Complete product/cart API and mobile foundations first.

## Suggested execution order

1. Inspect the actual NativePHP repository and reconcile its `AGENTS.md`, tracker and existing code.
2. Confirm NativePHP version, UI stack, Android/iOS target and local build environment.
3. Complete Unit 001 foundation.
4. Publish/confirm the backend API contract, then complete Unit 002.
5. Complete Unit 003 only after server notification APIs and provider are selected.
6. Complete Unit 004 automated tests.
7. Complete Unit 005 release validation.
8. Implement recommendation references 046 and 047 only after their main API and mobile dependencies are complete.
9. Main-monolith Unit 048 performs cross-platform acceptance; do not implement it in the mobile repo.

## Not changed / still needs confirmation
- Exact NativePHP version and packages.
- Actual mobile repository structure and existing implementation.
- Authentication/token contract and endpoint schemas.
- Push provider and notification backend readiness.
- Offline cache scope.
- Supported OS versions, signing setup and release route.
- Main API contract completeness.

No business rule or backend endpoint was invented during this review.
