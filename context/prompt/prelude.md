Read and follow @AGENTS.md.

Read @context/specs/units/001-nativephp-application-foundation.md as the authoritative specification.

Read @context/ai-workflow-rules.md and @context/ui-context.md. Consult @context/project-overview.md only for relevant business and feature context.

### 1. Initial Inspection

- Check the existing codebase and Git working tree.
- Check the unit dependencies and verify that their visible results are complete.
- Update @context/progress-tracker.md to mark Unit 001 as IN PROGRESS.
- Inspect the NativePHP version, existing application structure, navigation, components, configurations and available assets before implementation.
- Locate and inspect the original FRESH FREEZE UI prototype and all approved mobile visual references.

If the required UI references are unavailable, report the missing dependency rather than inventing a replacement design.

### 2. Implementation Objective

Implement the complete FRESH FREEZE customer-facing mobile UI prototype, faithfully reproducing the supplied approved designs and customer journeys.

This is a complete UI implementation task, not merely an application scaffolding task.

The deliverable must include:

- Fully designed and populated customer-facing screens.
- Faithful reproduction of the approved visual language.
- Realistic local mock data.
- Reusable UI components.
- Complete mobile navigation.
- Responsive layouts and safe-area handling.
- Required visual assets and imagery.
- All specified prototype interactions.

Implement all screens and customer journeys specified in Unit 001, including:

- Home
- Shop/Catalogue
- Product Detail
- Cart
- Checkout
- Orders
- Tracking
- Account

Every screen must contain its actual designed interface and relevant visual components.

Do not consider a screen implemented merely because its route, container, heading or placeholder text exists.

Do not use generic placeholder screens, empty containers or messages such as "Placeholder screen — mock data only" as substitutes for the approved designs.

### 3. Functional Boundaries

Use isolated local mock data.

Focus exclusively on:

- Visual experience.
- Navigation.
- Layouts.
- Reusable components.
- Responsive behaviour.
- Specified prototype interactions.

Distinguish prototype interactions from real business operations.

Do not implement:

- Backend business functionality.
- Database migrations.
- Customer authentication.
- Payment processing or payment integrations.
- WebSockets.
- API integrations.
- Push notifications.
- Offline synchronisation.
- Rider application functionality.

Do not invent backend endpoints or duplicate business rules owned by the main Laravel repository.

### 4. Architecture and Design Requirements

- Preserve the existing NativePHP application structure.
- Reuse established components, design tokens, utilities and configurations.
- Follow the approved mobile visual references.
- Maintain consistent typography, spacing, colours and component styling.
- Implement appropriate responsive layouts and safe-area behaviour.
- Introduce no additional dependencies unless genuinely necessary for this unit.
- Do not modify unrelated files or completed deliverables.
- Extend existing functionality rather than unnecessarily rebuilding it.

### 5. Verification

Once implementation is complete:

- Verify every required screen.
- Verify all primary navigation paths.
- Test all specified prototype interactions.
- Check realistic mock data presentation.
- Verify responsive layouts and safe areas.
- Run the application on the agreed development targets.
- Capture screenshots of every implemented screen.
- Compare the screenshots against the approved UI references.
- Run relevant automated tests and checks.
- Review the Git diff for unintended changes.
- Confirm that existing functionality has not regressed.

Do not claim Android or iOS support unless the corresponding development target has actually been verified.

### 6. Completion and Git

Only when every acceptance criterion has been satisfied:

- Update @context/progress-tracker.md.
- Mark Unit 001 as COMPLETE.
- Record the completion date and verification evidence.
- Create a descriptive Git commit.
- Push to the current branch.

Do not mark the unit complete if any acceptance criterion remains unmet or any required dependency is unresolved.

### 7. Completion Report

Return a concise report containing:

1. Implementation summary.
2. Screens and components delivered.
3. Prototype interactions implemented.
4. Screenshots or visual verification evidence.
5. Tests and verification results.
6. Files changed.
7. Git commit reference and push status.
8. Remaining issues or blockers.

The final deliverable must be a complete, visually verified FRESH FREEZE mobile UI prototype, not simply a runnable NativePHP starter application.