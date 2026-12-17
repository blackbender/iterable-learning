# Current session handoff — LAB-001

**Context date:** 2026-12-17.
**Active exercise:** `labs/LAB-001.md`.
**Goal right now:** verify local DB, then have the learner implement the **first atomic claim** of a PENDING job.

## Verified remotely
- Repository `blackbender/iterable-learning` exists, default branch `master`.
- Initial repo contains Docker Compose, Symfony app and SQL bootstrap files.
- `db/schema.sql` declares `jobs(id,status,worker_id,generation,lease_until,created_at)`.
- `db/seed.sql` inserts three PENDING jobs.
- No LAB-001 implementation or tests have been verified from the conversation so far.

## Previously observed locally (reported by learner)
- Running `docker compose exec -T db psql -d senior_lab < db/seed.sql` failed: `FATAL: role "root" does not exist`.
- Correction: supply `-U lab`.
- **Whether seeding subsequently succeeded is unknown**; verify before advancing.

## Immediate next steps
1. Inspect current repository and learner's uncommitted local changes.
2. Check `docker compose ps` and query the jobs table.
3. Invite learner to write an atomic claim for a single chosen PENDING job.
4. Review conditions, transaction boundary, result detection. Do not give the SQL solution unprompted.
5. Once it works, run competition test using two independent sessions/processes.
6. Then advance to expiration, reclaim, generation, stale-worker rejection.

## End-of-session handoff fields
- Last known commit:
- Verified commands & output:
- Code independently written:
- Invariants demonstrated:
- Open issues:
- Next exact action:
