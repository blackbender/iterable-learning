# Learning plan — Senior PHP / System Design

This is an adaptive **sequence**, not a promise that all topics fit into a fixed calendar. Advance based on demonstrated competence and available study time.

## Module A — Idempotency, SQL concurrency, recovery
**State:** oral theory pass completed; independent coding assessment pending.
- HTTP idempotency key / request hash / response replay.
- PostgreSQL UNIQUE, ON CONFLICT, conditional UPDATE / CAS.
- Isolation levels, transactions, lock behavior, race conditions.
- Lease, heartbeat, generation/fencing, crash recovery, reconciliation.
- Practice: `labs/LAB-001.md`, followed by `labs/LAB-002.md`.

## Module B — Reliable messaging
**State:** not yet assessed.
- Dual-write problem and Transactional Outbox.
- Delivery semantics, acknowledgements, duplicates, ordering.
- Idempotent consumer, inbox pattern, retries, DLQ.
- RabbitMQ, Symfony Messenger; Kafka fundamentals and trade-offs.
- Practice: persist business change + outbox event in one DB transaction, then publish and consume safely.

## Module C — Resilience
**State:** not yet assessed.
- Timeouts (connection vs request budgets), retries/backoff/jitter, retry amplification.
- Circuit breakers, bulkheads, rate limits, backpressure.
- Graceful degradation and dependency failure.
- Practice: fault-injected HTTP dependency.

## Module D — Observability
**State:** not yet assessed.
- Structured logs, correlation IDs, metrics, distributed traces.
- OpenTelemetry, SLI/SLO, alerting and incident analysis.
- Practice: instrument the lab and explain a failure using recorded evidence.

## Module E — Database & System Design
**State:** not yet assessed.
- Indexing, query plans, transactions, data consistency.
- Capacity estimates, caching, replication, scaling.
- Modular monolith, domain boundaries, events, zero-downtime changes.
- Architecture interview: hypothetical high-traffic digital content platform.

## Module F — Target vacancy review
**State:** to be completed after relevant assessment.
- Cross-check job requirements against **observed** performance and verified code.
- Identify confirmed, partial, and unverified areas.
- Conduct a fresh System Design interview and prioritized remediation.

## Promotion rule
Treat a concept as consolidated only after:
1. An explanation without hints.
2. An implementation/design that satisfies declared invariants.
3. A concurrency or failure-path test, where relevant.
4. Successful delayed recall or an unfamiliar variation.

A good oral score on a single question does not verify coding proficiency.
