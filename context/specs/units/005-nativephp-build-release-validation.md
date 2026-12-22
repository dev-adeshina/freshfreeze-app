# Mobile Unit 005: NativePHP Build, Release and Cross-Repository Validation

- **Status:** Not started
- **Build order:** 5 of 5
- **System boundary:** NativePHP packaging, signing and release boundary
- **Visible result:** A reproducible, signed mobile release candidate is validated against the deployed main FRESH FREEZE API and documented for store or direct distribution.
- **Unit type:** Release / integration validation

> **Repository boundary:** This specification belongs to the separate NativePHP mobile application repository. The main Laravel monolith remains the sole owner of business data, business rules and the versioned API. This unit packages and validates the mobile client; it does not deploy or modify the main backend.

## 1. Objective

Prepare and validate the NativePHP mobile application for its approved Android/iOS distribution route, including compatibility with the main repository's API contract.

## 2. Scope

- Confirm the approved Android and/or iOS release targets.
- Configure application identifiers, icons, splash assets, versioning and environment-specific API base URLs.
- Configure platform build tooling, signing certificates/profiles and secure secret handling.
- Produce reproducible release builds using documented commands.
- Verify first launch, permissions, network/API connectivity, authentication, catalogue, cart, checkout/payment handoff, order tracking and push notifications on the agreed device matrix.
- Verify production API TLS, authentication, error responses and compatibility before release.
- Document app-store submission or direct distribution steps, release notes, rollback/disable strategy and support process.
- Record the main backend API version/compatibility baseline used for the release.

## 3. Dependencies

1. Mobile Unit 001: NativePHP Application Foundation
2. Mobile Unit 002: NativePHP API Integration
3. Mobile Unit 003: Mobile Push Notifications
4. Mobile Unit 004: NativePHP Mobile Testing and API Contract Verification

Cross-repository dependency: the main FRESH FREEZE monolith must have a deployed, approved API version and required server-side notification/device-token support. Coordinate against the main repository's release notes and API contract; do not refer to main units by mobile unit numbers.

## 4. Acceptance Criteria

- The agreed platform release builds successfully from a clean checkout.
- Signing material is stored securely and is not committed.
- The app uses the correct production API endpoint and does not ship development credentials.
- Critical journeys pass on the agreed physical device/emulator matrix.
- Push notification registration and delivery are verified end-to-end where push is in launch scope.
- The release is compatible with the documented main API version.
- Known limitations, supported OS versions, release steps and rollback/support instructions are documented.
- Business owner approves the release candidate.

## 5. Explicit Exclusions

- Do not deploy or migrate the main Laravel backend from this repository.
- Do not change backend business rules to work around a mobile defect without an approved main-repository change.
- Do not enable live payment or customer messaging without business approval.
- Do not publish to an app store without explicit release authorization.

## 6. Verification Checklist

- Rebuild from a clean checkout.
- Verify signing and version metadata.
- Verify production API connectivity and certificate validation.
- Verify critical journeys and device permissions.
- Verify app startup and safe failure when the API is unavailable.
- Confirm no secrets, debug tools or test endpoints are present in the release package.

## 7. Decisions to Confirm

- Confirm target platforms, minimum OS versions, distribution route, developer accounts, signing ownership, release approval owner and app-store submission requirements.
