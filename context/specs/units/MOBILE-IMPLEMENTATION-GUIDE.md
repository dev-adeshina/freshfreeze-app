# NativePHP Mobile Implementation Guide

## Purpose
This guide resolves implementation boundaries for the separate FRESH FREEZE NativePHP repository. It supplements, and does not override, the approved business rules in `architecture.md`, `project-overview.md` and the main API contract.

## 1. Responsibility split
**NativePHP repository:** mobile UI/navigation, API client, customer session lifecycle, secure device storage, approved display cache, native permissions/device integrations, push-token registration/handling, mobile tests, packaging/signing.

**Main Laravel monolith:** customer identity/authorization policy, catalogue, variations, current prices, stock, cart calculations, checkout validation, payment initiation/verification, orders, fulfilment, delivery state, recommendation rules and notification dispatch.

Do not add a second business database or implement authoritative rules locally.

## 2. Recommended client structure
Adapt names to the actual repository; inspect before creating folders.

- `app/` — Laravel application bootstrap and mobile-facing orchestration only.
- `resources/` or the selected NativePHP UI layer — screens and reusable presentation components.
- `app/Services/Api/` — shared HTTP client and feature API services.
- `app/Services/Auth/` — session lifecycle and authenticated-user state.
- `app/Services/Cache/` — display-only cache with freshness metadata.
- `app/Services/Device/` — secure storage, permissions and platform adapters.
- `tests/` — API client, state, navigation and customer journey tests.

These are suggested responsibility boundaries, not mandatory paths. Follow the existing repository conventions.

## 3. API client requirements
- Configure API base URL per environment; production must use HTTPS.
- Centralize auth headers, timeouts, JSON handling, request IDs where supported, pagination and error mapping.
- Handle 401/session expiry centrally; clear the local session safely and route to sign-in.
- Distinguish validation errors, authorization errors, not-found, rate limits, server errors, timeout and offline states.
- Use idempotency keys only where the backend contract supports them; prevent accidental repeated checkout/payment taps.
- Do not retry non-idempotent writes blindly.
- Keep API DTOs/response models aligned with the published contract. Do not infer missing fields.
- Never log access tokens, payment details, passwords or sensitive customer data.

## 4. Session and storage
- Confirm the main API's actual authentication flow and token lifecycle before implementation.
- Store credentials using a secure platform facility supported by the selected NativePHP version and target OS.
- Keep non-sensitive preferences separate from credentials.
- Clear/revoke sessions on logout according to the backend contract.
- Enforce ownership on the server; client-side filtering is not authorization.

## 5. Offline/cache rules
- Cache only approved display data (for example, previously viewed catalogue content).
- Attach fetched-at/expiry metadata and visibly indicate stale/offline content.
- Do not let cached data create or authorize cart checkout, payment, order placement, stock reservation or delivery-state changes.
- Reconnect and re-fetch current price, availability, customer ownership and order/payment state before consequential actions.
- Define cache scope, expiry and invalidation before adding persistence. Do not add offline sync infrastructure by default.

## 6. Native UX and platform behaviour
- Confirm exact NativePHP version, rendering approach, supported OS versions and build toolchain first.
- Use the existing navigation/state-management approach if one exists; avoid introducing parallel frameworks.
- Handle Android back navigation, iOS navigation conventions, safe areas, keyboard overlap, app resume/background and network transitions.
- Ask for permissions just in time and provide a usable fallback when denied.
- Keep Android/iOS-specific code behind small adapters where required.
- Do not assume a plugin or native API is supported until verified against the selected NativePHP release.

## 7. Payments and checkout
- The app requests payment initiation from the main API and follows the documented provider handoff.
- Never bundle gateway secret keys or independently verify a payment in the client.
- The backend remains authoritative for payment status and order creation.
- On app return from a payment handoff, query the backend status endpoint; do not trust a deep-link/query parameter as proof of payment.
- Prevent duplicate submissions in the UI, while relying on backend idempotency and validation.

## 8. Push notifications
- The mobile app registers and refreshes device tokens through the backend contract.
- The backend decides which business events should trigger notifications and dispatches them.
- Treat push payloads as hints; fetch current order/payment state from the API before displaying detailed state.
- Do not include sensitive personal or payment details in push payloads.
- Handle token rotation, logout/unregistration, denied permissions and invalid tokens.

## 9. Quality and release gates
- Record baseline tests before changes and run regression tests after each unit.
- Test API success, malformed response, timeout, offline, expired session and authorization failure.
- Test on each platform/device combination claimed as supported.
- Keep development/staging/production API configuration separate.
- Keep signing materials and provider credentials out of source control and build logs.
- Do not publish or enable live payments/notifications without explicit release approval.

## 10. Decisions required before implementation
1. Exact NativePHP package/version and supported Android/iOS targets.
2. Actual mobile repository structure, UI/rendering layer and navigation/state approach.
3. Main API authentication flow, token expiry/revocation and endpoint contract.
4. Secure-storage capability supported by the selected NativePHP version.
5. Offline cache scope and expiry.
6. Push provider, platform credentials and server-side dispatch support.
7. Payment return/deep-link flow supported by the backend contract.
8. Build/signing environments, minimum OS versions and distribution route.

Do not block the foundation UI on decisions that are not needed yet. Do block the relevant integration unit when a missing decision affects security, data integrity, platform support or a live transaction.
