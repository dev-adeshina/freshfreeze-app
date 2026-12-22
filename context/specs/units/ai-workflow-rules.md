# AI Workflow Rules — NativePHP Mobile Repository

## Architecture authority
This repository contains only the NativePHP mobile application and its own Laravel project. The main FRESH FREEZE Laravel monolith owns the authoritative database, business logic and `/api/v1/` contract.

## Before every unit
1. Read this repository's `AGENTS.md`, the exact mobile unit specification, this file and the mobile tracker.
2. Inspect the current mobile project, Git status and completed mobile dependencies.
3. Read the current main-repository API contract/version notes relevant to the unit.
4. Stop and ask if a required endpoint, response field, auth flow or server-side capability is missing or ambiguous. Do not invent API behaviour.

## Client-only rule
- Treat API responses as authoritative for customer identity, pricing, availability, cart/checkout validation, payments, orders and delivery state.
- Do not create a second authoritative database or reimplement business rules.
- Local cache is display/support data only and cannot authorize an order or payment.
- Keep device SDKs, push registration client logic, native navigation, permissions, packaging and release work here.

## Incremental implementation and protection
- Build on what exists. Never rebuild working functionality without explicit authorization.
- Inspect before editing and reuse existing project conventions.
- Replacement, deletion, destructive changes or breaking API assumptions require approval.
- Never overwrite user changes, reset unrelated work, amend unrelated commits or force-push.

## Verification and completion
- Run mobile tests and relevant platform build checks.
- Verify API compatibility and regression behaviour.
- Inspect the diff and exclude secrets, signing materials and unrelated changes.
- Update the tracker only after acceptance criteria pass.
