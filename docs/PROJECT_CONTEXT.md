# Project context — Senior Backend Engineering Lab

## Why this exists
Practical preparation for Senior PHP Software Engineer (Symfony) interviews. The current target vacancy is Honeytech, based on the job description provided by the learner in ChatGPT. **Do not infer internal Honeytech architecture or hiring process.**

Goal: move from recognizing patterns to independently designing, implementing, testing, and explaining reliable backend systems.

## Learning workflow
**Interview question → theory → short handwritten note → independent coding lab → failure injection → code review → spaced repetition.**

Handwritten notes: black pen for definitions, algorithm, and short examples; red pen for invariants, limitations, failure scenarios, and personal mistakes.

Main responsibilities:
- Learner: reasoning and core implementation.
- ChatGPT: interview coaching, theory, scoring, architecture questions.
- Codex: repository-aware assistance, reproducible debugging and code review.
- GitHub: versioned code and shared learning handoff. Chat histories do not synchronize automatically.

## Known stack and repository
- PHP 8.3 CLI container / Symfony 7.4 in `app/`.
- PostgreSQL 17 / Docker Compose in repository root.
- Doctrine ORM is installed; use explicit SQL/Doctrine DBAL where the exercise tests transaction semantics.
- `db/schema.sql` creates `jobs` with: `id`, `status`, `worker_id`, `generation`, `lease_until`, `created_at`.
- `db/seed.sql` inserts three PENDING rows. Re-running it inserts three additional rows.
- RabbitMQ, Redis, Kafka, OpenTelemetry: planned later, not assumed to be configured now.

## Useful commands
From the repository root:

```bash
docker compose up -d --build
docker compose ps
docker compose exec db psql -U lab -d senior_lab
docker compose exec -T db psql -v ON_ERROR_STOP=1 -U lab -d senior_lab < db/schema.sql
docker compose exec -T db psql -v ON_ERROR_STOP=1 -U lab -d senior_lab < db/seed.sql
docker compose exec db psql -U lab -d senior_lab -c 'SELECT id, status, generation FROM jobs ORDER BY id'
```

The `-U lab` argument is required here; omitting it may cause `psql` to try PostgreSQL role `root`, which does not exist.

## Core design mindset
For every step specify: **invariant**, persistent state, atomic boundaries, failure points, retry semantics, observable outcome, and guarantees that are *not* provided.

Important distinctions:
- Lease expiration does not prove the old worker has stopped.
- Fencing/generation checks protect only resources that actually validate them.
- A timeout does not prove an external operation failed.
- Local idempotency does not automatically make external side effects idempotent.
