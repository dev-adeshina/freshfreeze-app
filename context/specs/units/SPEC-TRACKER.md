# NativePHP Mobile Companion Specification Tracker

> This tracker is for the separate NativePHP repository. Units 001–005 are the proposed core mobile foundation sequence. Units 046–047 are cross-project reference IDs inherited from the main feature plan; they are not the mobile repository's local build numbers. Reconcile all statuses and numbering with the actual NativePHP repository before implementation.

| Mobile sequence | Cross-project reference | Specification | Status |
|---:|---:|---|---|
| 1 | — | NativePHP Application Foundation | DRAFT — VERIFY AGAINST REPOSITORY |
| 2 | — | NativePHP API Integration | DRAFT — API CONTRACT GATE |
| 3 | — | Mobile Push Notifications | DRAFT — PROVIDER/API GATE |
| 4 | — | NativePHP Mobile Testing and API Contract Verification | DRAFT |
| 5 | — | NativePHP Build, Release and Cross-Repository Validation | DRAFT |
| After core | 046 | NativePHP Product Detail Recommendations | DRAFT — DEPENDENCIES REQUIRED |
| After core | 047 | NativePHP Shopping Cart Recommendations | DRAFT — DEPENDENCIES REQUIRED |

Unit 048 is a main-monolith cross-platform acceptance unit. It is not a mobile implementation unit and must not be tracked as mobile repository work.

The Laravel monolith owns recommendation associations, product eligibility, pricing, inventory, cart rules and the versioned API. The mobile app consumes those contracts and reuses its existing cart operations.
