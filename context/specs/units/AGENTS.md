# NativePHP Mobile Repository Agent Instructions

- This repository is the separate NativePHP mobile application, implemented using its own Laravel project.
- It is a client of the main FRESH FREEZE Laravel monolith, not a second business backend.
- Consume the main repository's published versioned API contract (initially `/api/v1/`).
- Do not create an authoritative business database or duplicate catalogue, pricing, inventory, cart, checkout, payment, order, fulfilment or authorization rules.
- Keep native UI, device integrations, local cache and platform build/release work in this repository.
- Treat prices, availability, order state and payment status returned by the API as authoritative.
- Cross-repository dependencies must be documented as API contract requirements, not as shared unit numbers.
- Build on completed work. Inspect before editing. Never rebuild or replace working deliverables without explicit approval.
- Run baseline and regression checks. Do not include unrelated working-tree changes in commits.
- Stop and ask when the API contract is missing, ambiguous or incompatible; do not invent endpoints silently.
