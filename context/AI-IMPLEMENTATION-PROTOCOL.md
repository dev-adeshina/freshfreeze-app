# FRESH FREEZE – AI IMPLEMENTATION PROTOCOL

## 1. Purpose

This document defines the mandatory development procedure for AI coding agents working on the FRESH FREEZE NativePHP mobile application.

All implementation tasks must follow this protocol alongside `AGENTS.md`, `ai-workflow-rules.md` and the relevant unit specifications.

## 2. Instruction Hierarchy

Follow project instructions in this order:

1. `AGENTS.md` – Permanent project instructions.
2. `ai-workflow-rules.md` – AI development restrictions and operating rules.
3. Individual unit specification – Authoritative implementation requirements.
4. Approved architectural and technical documentation.
5. `project-overview.md` – Relevant business and feature context.

The individual unit specification determines what must be implemented.

Do not allow general documentation or assumptions to override explicit unit requirements.

If instructions conflict, stop and report the conflict rather than silently choosing an interpretation.

## 3. Pre-Implementation Requirements

Before modifying any files:

1. Inspect the existing project structure.
2. Read the relevant development instructions.
3. Read the authoritative unit specification.
4. Check the progress tracker.
5. Inspect the Git working tree and current branch.
6. Identify and verify unit dependencies.
7. Inspect existing implementations before creating new functionality.
8. Identify protected, generated and environment-specific files.

Do not overwrite existing user changes.

Do not begin implementation if required dependencies are incomplete.

If requirements are materially ambiguous, request clarification.

## 4. Scope Control

Implementation must remain strictly within the authoritative unit specification.

AI agents must:

- Avoid unrelated refactoring.
- Avoid speculative features.
- Avoid unnecessary dependencies.
- Avoid duplicate functionality.
- Respect existing architecture.
- Preserve established design tokens and coding standards.
- Avoid modifying unrelated documentation.
- Avoid changing approved architectural decisions without justification and authorization.

Only modify files outside the unit scope when strictly necessary.

Document and explain necessary exceptions.

## 5. NativePHP Development Standards

All mobile implementation must follow the established FRESH FREEZE NativePHP architecture.

Before implementing functionality:

- Inspect the installed NativePHP version.
- Verify available NativePHP capabilities.
- Follow existing application conventions.
- Respect native platform differences.
- Use established reusable components.
- Follow existing navigation and state-management patterns.
- Apply established security and storage requirements.

Do not assume that web Laravel functionality automatically translates to NativePHP mobile functionality.

Do not introduce alternative architectural patterns without authorization.

## 6. Backend and API Integration

Backend-dependent functionality must follow approved backend contracts.

AI agents must not invent:

- API endpoints.
- Request parameters.
- Response structures.
- Authentication mechanisms.
- Database relationships.
- Business rules.
- Payment verification procedures.

When a required backend contract is unavailable, identify the missing requirement and request clarification.

Mock data may only be used where the unit specification permits it.

Never present mock operations as completed production transactions.

## 7. Implementation Procedure

For each unit:

1. Understand the acceptance criteria.
2. Identify affected application components.
3. Inspect existing implementations.
4. Establish the smallest appropriate implementation plan.
5. Implement the specified functionality.
6. Reuse existing components and services.
7. Maintain consistency with project standards.
8. Avoid unnecessary changes.

Do not expand the implementation beyond the approved scope.

## 8. Progress Tracking

Update `context/progress-tracker.md` throughout implementation.

Use the following status definitions:

- NOT STARTED: Implementation has not begun.
- IN PROGRESS: Implementation is underway.
- BLOCKED: A dependency or unresolved requirement prevents progress.
- COMPLETE: All acceptance criteria have been implemented and verified.

A unit must not be marked COMPLETE merely because its code has been written.

Completion requires successful verification of every acceptance criterion.

If verification fails, retain an appropriate incomplete status.

## 9. Verification Requirements

Before declaring a unit complete:

1. Verify every acceptance criterion.
2. Run relevant automated tests.
3. Run applicable static analysis.
4. Run relevant build commands.
5. Verify navigation and interactions where applicable.
6. Check platform-specific behaviour where applicable.
7. Review error handling.
8. Inspect the final Git diff.
9. Confirm no unrelated files were modified.
10. Confirm no secrets or sensitive information are included.

Fix implementation-related failures before proceeding.

If a criterion cannot be verified, report it explicitly.

Do not claim successful verification without evidence.

## 10. Documentation Maintenance

Update documentation only when necessary.

Documentation changes must reflect:

- Approved architectural decisions.
- Actual implementation behaviour.
- Updated technical requirements.
- Changes to unit dependencies.
- Relevant integration contracts.

Do not rewrite unrelated documentation.

Never silently change authoritative specifications to accommodate an implementation that does not satisfy them.

## 11. Git Management

After successful implementation and verification:

1. Confirm the current working branch.
2. Review staged and unstaged changes.
3. Stage only files belonging to the unit.
4. Create a descriptive commit.
5. Push to the current branch.
6. Confirm the push succeeded.

Never:

- Overwrite existing user changes.
- Amend unrelated commits.
- Force-push.
- Reset unrelated work.
- Commit environment files or secrets.
- Commit incomplete implementations as completed units.

If Git operations fail, report the failure accurately.

Do not mark a unit COMPLETE if its acceptance criteria remain unmet.

## 12. Completion Report

Every completed unit must produce a concise report containing:

- Unit number and name.
- Implementation summary.
- Important files modified.
- Acceptance criteria verification.
- Tests and build results.
- Progress tracker status.
- Git commit hash.
- Push status.

Clearly identify outstanding issues or limitations.

Avoid unnecessary implementation narration.

## 13. Final Principle

Implement exactly what FRESH FREEZE requires.

Preserve the established architecture.

Respect existing work.

Verify before declaring completion.

Keep changes focused, maintainable and consistent with the project.