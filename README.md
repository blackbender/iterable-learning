# Senior Backend Engineering Lab — Starter

Local **learning** environment: PHP 8.3 CLI, Symfony 7.4, PostgreSQL 17, Docker Compose. RabbitMQ/Redis intentionally deferred to later modules.

## Requirements
- Docker Engine/Desktop with Docker Compose plugin
- Internet access to pull images and Composer dependencies

## First run (from this folder)

```bash
docker compose up -d --build
docker compose exec app composer create-project 'symfony/skeleton:7.4.*' .
docker compose exec app composer require symfony/orm-pack
docker compose exec app php bin/console dbal:run-sql 'SELECT current_database(), current_user'
docker compose exec -T db psql -v ON_ERROR_STOP=1 -U lab -d senior_lab < db/schema.sql
docker compose exec -T db psql -v ON_ERROR_STOP=1 -U lab -d senior_lab < db/seed.sql
docker compose exec app php bin/console dbal:run-sql 'SELECT id, status, generation FROM jobs ORDER BY id'
```

Run `composer create-project` **only once**. If the app directory already has a Symfony project, skip that step.

## Tools

```bash
# PostgreSQL interactive shell
docker compose exec db psql -U lab -d senior_lab

# Symfony CLI inside PHP container
docker compose exec app php bin/console

# Observe container health
docker compose ps
```

Optional GUI database access from your host: `127.0.0.1:5433`, database `senior_lab`, username `lab`, password `lab_password` (local development only).

## LAB-001 (do not start by writing an HTTP controller)
Implement a PHP/Symfony command or service that **atomically claims a job**, including recovery after a lease expires. The starter deliberately does **not** contain the SQL/PHP solution.

**Acceptance criteria:**
1. Two competitors cannot both successfully claim the same job at the same time.
2. Claim sets a worker owner, lease end and increments `generation`.
3. Expired work can be reclaimed atomically.
4. The previous owner cannot complete a job after its `generation` becomes stale.
5. A process crash does not leave the job forever unclaimable.

At the end, produce a small write-up: guarantee, failure modes, screenshots/logs of a concurrency test, and limitations. For today, use `jobs`, **not** a payment provider.

## Notes
- The schema uses a simple SQL file for bootstrap. Later we will migrate to Doctrine Migrations.
- In-container database hostname: `db`. Host-machine access: `127.0.0.1:5433`.
- Docker volume preserves PostgreSQL data across container restarts. `docker compose down -v` destroys it.
- Composer recipes might generate an additional compose file inside `app/`; this lab uses the top-level `compose.yaml`.
- On Linux, Composer inside the root-run container may create root-owned files. If needed, fix ownership of the `app/` directory on your own machine.
- Local credentials are intentionally hardcoded for the learning lab; do not reuse in real deployments.
