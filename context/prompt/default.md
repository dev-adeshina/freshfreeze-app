Read and follow `@AGENTS.md` and `@context/AI-IMPLEMENTATION-PROTOCOL.md` as the project's subsequent development instructions.

Read `@context/specs/units/002-nativephp-api-integration.md` as the authoritative specification for this task.

Before implementation:

1. Read `@context/ai-workflow-rules.md`.
2. Read only the relevant sections of the supporting project documentation required by this unit.
3. Check `@context/progress-tracker.md` to understand the current implementation status.
4. Check the existing codebase and Git working tree before making changes.
5. Confirm that the unit's dependencies have been completed.

Update `@context/progress-tracker.md` to mark this unit as IN PROGRESS.

Implement the unit strictly according to its specification.

Before implementation:
- Inspect the existing codebase and Git working tree.
- Verify all unit dependencies.
- Read only the relevant supporting documentation.
- Update the progress tracker to IN PROGRESS.

During implementation:
- Follow the established NativePHP architecture.
- Respect existing backend contracts and approved technical decisions.
- Avoid unnecessary dependencies, abstractions and unrelated modifications.
- Do not invent missing requirements or silently make significant architectural decisions.

Before completion:
- Verify every acceptance criterion.
- Run relevant tests and build checks.
- Review the Git diff.
- Update relevant documentation where necessary.

Upon successful verification:
- Update the progress tracker to COMPLETE.
- Create a descriptive Git commit.
- Push to the current branch.
- Provide a concise completion report with verification results, commit hash and push status.

Never mark an incomplete unit as COMPLETE. Never overwrite existing user changes, force-push or expose secrets.


