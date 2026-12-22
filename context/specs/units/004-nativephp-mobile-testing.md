# Mobile Unit 004: NativePHP Mobile Testing and API Contract Verification

- **Status:** Not started
- **Build order:** 4 of 5
- **System boundary:** NativePHP repository test and client-contract boundary
- **Visible result:** A repeatable automated test suite verifies critical mobile journeys, API client behaviour and safe handling of authentication, cached data and failures.
- **Unit type:** Testing / verification

> **Repository boundary:** This specification belongs to the separate NativePHP mobile application repository. The mobile app is a client of the central FRESH FREEZE Laravel monolith, not a second business backend. Tests must not reproduce or redefine authoritative server-side business rules.

## 1. Objective

Establish automated and repeatable verification for the NativePHP mobile app and its integration with the main repository's published API contract.

## 2. Scope

- Add tests for mobile navigation and critical screen states.
- Test API client request construction, response parsing, validation errors, network failures, timeouts and expired sessions.
- Test authentication/session lifecycle and secure credential-storage boundaries using approved platform test facilities.
- Test customer profile, catalogue, cart, checkout handoff, order history and tracking client flows against mocked API responses or a controlled test backend.
- Test offline cache labelling, expiry and restrictions; cached values must never authorize checkout or payment.
- Test mobile push registration lifecycle and handling of notification payloads without exposing sensitive information.
- Document test commands and required platform/device test environments.

## 3. Dependencies

1. Mobile Unit 001: NativePHP Application Foundation
2. Mobile Unit 002: NativePHP API Integration
3. Mobile Unit 003: Mobile Push Notifications

The main repository must provide a stable documented API contract and a non-production test environment or suitable contract fixtures.

## 4. Acceptance Criteria

- Critical customer journeys have automated coverage appropriate to the NativePHP test environment.
- API failures and malformed responses produce safe, understandable states.
- Tests do not call live payment or messaging providers.
- Tests prove that cached data cannot create or authorize orders/payments.
- No test stores production credentials or personal data in source control.
- Test instructions work from a clean checkout.

## 5. Explicit Exclusions

- Do not re-test or duplicate the main backend's authoritative business-rule test suite.
- Do not use production payment credentials or send live customer notifications.
- Do not claim platform/device coverage that was not actually run.

## 6. Verification Checklist

- Run the documented test suite from a clean checkout.
- Run any available Android/iOS build validation supported by the configured environment.
- Verify contract fixtures match the currently published main API contract.
- Record untested device/platform combinations and known limitations.

## 7. Decisions to Confirm

- Confirm test framework, minimum supported OS versions, device test matrix and whether a main-repository staging API will be available.
