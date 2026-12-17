# Progress journal — transcript-derived baseline

**Last update:** 2026-12-17.
**Evidence scope:** the following scores are from prior spoken interview exercises in ChatGPT. They are **not** proof that a solution has been implemented or tested. The repository was initially created with Symfony/Docker/PostgreSQL scaffolding; lab implementation has not been verified.

## Module A — Idempotency & concurrency (theory)

| ID | Topic | Score recorded | Note |
| --- | --- | --- | --- |
| DIST-IDEMP-001 | Payment with uncertain result | 6.0/10 | Locking does not resolve uncertain external side effects. |
| DIST-IDEMP-002 | Conditional UPDATE / CAS | 9.0/10 | Correct mechanism and affected-row reasoning. |
| DIST-IDEMP-003 | Crash recovery | 5.5/10 | Needed more precise lease and ownership reasoning. |
| DIST-IDEMP-004 | Lease / stale worker | 7.0/10 | Owner checks understood after clarification. |
| DIST-IDEMP-005 | Payment reconciliation | 8.0/10 | Recognized need to verify uncertain provider outcome. |
| DIST-IDEMP-006 | HTTP idempotency API contract | Not finalized | Confusion between order ID, worker ID, and idempotency key. |
| DIST-IDEMP-007 | UNIQUE / ON CONFLICT | 9.0/10 | Identified atomic insertion strategy. |
| DIST-IDEMP-008 | Concurrent inserts | 6.5/10 | Needs review: uniqueness and uncommitted transactions. |
| DIST-IDEMP-009 | Expired lease / recovery | 8.0/10 | Identified need for atomic reassignment. |
| DIST-IDEMP-010 | Competing workers / generation | 9.0/10 | Correct CAS-based explanation. |

These are scores from **different prompts**, not a single reliable overall seniority score.

## Strengths observed in discussion
- Understanding of conditional UPDATE + affected rows.
- UNIQUE constraints and ON CONFLICT.
- Owner generation after coaching and worked examples.

## Priority gaps to retest without hints
- PostgreSQL transaction isolation and waiting on unique conflicts.
- HTTP idempotency key scope, request hash, completion/response replay.
- Leases vs fencing, crash-recovery guarantees, and external side effects.

## Practical evidence (not yet confirmed)
- [ ] LAB-001: own code for atomic claim.
- [ ] LAB-001: two-worker competition test observed.
- [ ] LAB-001: expiration/reclaim observed.
- [ ] LAB-001: stale-worker write rejected in observed test.
- [ ] LAB-002: HTTP idempotency implementation/tests.

## Session entry template
### YYYY-MM-DD — session name
- Linked vacancy: Honeytech (if applicable)
- Duration: unknown / observed minutes
- Topics and question/lab IDs:
- What learner independently produced:
- Tests actually run (commands and results):
- Scores (only if assessed):
- Strong points:
- Gaps / mistakes:
- Questions for spaced repetition:
- Next small task:
