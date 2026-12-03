# Workflow: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.6.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-workflow
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-workflow ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** General application workflows only.

**Does not own:**

- Deployment and migrations (`module-deploy`)
- Infrastructure lifecycle (`module-infrastructure`)
- Recovery (`module-disaster-recovery`)
- Commerce domain workflows (`module-ecommerce`)
- Financial state transitions (the financial engine)

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
