# silokit/module-workflow: Workflow

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `workflow` (`$kit->extension('workflow')`) |
| **Composer** | `silokit/module-workflow` |
| **Platform** | Application Platform |
| **Scheduled** | Application Platform milestone ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-workflow`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.6; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Provide general application workflow orchestration: durable multi-step processes with retries, compensation and human approval steps.

## 2. What this module must achieve

- Workflow definitions and versioning
- Durable workflow state
- Step execution, retries and compensation
- Human approval steps
- Workflow observability and replay

## 3. Scope and ownership

General application workflows only.

## 4. Non-responsibilities

- Deployment and migrations (`module-deploy`)
- Infrastructure lifecycle (`module-infrastructure`)
- Recovery (`module-disaster-recovery`)
- Commerce domain workflows (`module-ecommerce`)
- Financial state transitions (the financial engine)

## 5. Consumers

Applications, `module-agent`, `module-channels`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('workflow')`), and `silokit module install workflow` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- Core Outbox and idempotency

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `workflow.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `WorkflowExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `workflow.started`, `workflow.step_completed`, `workflow.completed`, `workflow.failed`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Each step runs as an identified principal under Policy. Approval steps record who approved.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Workflow instances and step state in the Silo database. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Replay does not repeat irreversible steps; compensation runs on failure; approvals cannot be skipped.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Workflow/WorkflowExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §8.6.
2. Define workflow definition and instance schemas
3. Build one durable two-step workflow with a retry
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- Definition format (code vs data)
- Every interface below is proposed until it is approved in `Silokit/contracts`.
