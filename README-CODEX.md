# Using ChatGPT + Codex with this repository

## Shared source of truth
The repository stores code, current lab requirements, learning plan, and verified progress; ChatGPT and Codex conversation histories are separate.

- `AGENTS.md` — instructions for Codex as learning assistant.
- `docs/PROJECT_CONTEXT.md` — purpose, stack, conventions.
- `docs/LEARNING_PLAN.md` — ordered modules and criteria.
- `docs/PROGRESS.md` — interview scores and verified lab evidence.
- `docs/CURRENT_SESSION.md` — current handoff.
- `labs/` — assignments without prewritten solutions.

## To begin in Codex
Open this repository and say:

> Прочитай AGENTS.md, docs/CURRENT_SESSION.md і labs/LAB-001.md. Перевір стан коду та бази. Не пиши рішення за мене: запропонуй один наступний крок і допоможи мені його перевірити.

## After work
Record only observed evidence in `docs/CURRENT_SESSION.md`; update `docs/PROGRESS.md` only after a completed assessment or verified test. Commit and push. In ChatGPT, ask for code review or a follow-up interview using the latest repo state.

## Privacy and integrity
This is a **public** GitHub repository. Do not push passwords/tokens, private CV files, provider data, or other personal records. Local demo database credentials are not for any real environment.
