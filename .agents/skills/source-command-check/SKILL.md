---
name: "source-command-check"
description: "Check the current state read-only — report findings, no changes, no release"
---

# source-command-check

Use this skill when the user asks to run the migrated source command `check`.

## Command Template

Check the current state of the code and report findings. Do NOT modify logic in `src/`, and do NOT commit, tag, or release.

## Rules

- Re-read ALL involved files directly from disk — including line numbers. Do not use reads or memory from a previous turn; findings must come from the fresh file contents.
- A trailing newline at the end of a file does not need to be checked.
- Do not modify logic in `src/`; report findings and wait for the user's decision before implementing.
- Exceptions, which are the agent's job and are done directly, even during a check (list them in the report):
  - Docblocks: write or update the PHPDoc of new or changed functions/methods. Return types: add a missing one or fix a wrong one (`: mixed` when unclear).
  - Tests in `tests/` for new or changed behavior, `README.md` + `README.id.md`, and the `## [Unreleased]` entry in `CHANGELOG.md`. Do not report these as "not done yet" for the user. A test that fails because of a bug in `src/` stays failing; report the bug.

## Steps

1. `git status -sb` and `git log --oneline -10` — understand the current changes.
2. Re-read the involved source files from disk and analyze them.
3. Run tests when useful (e.g. `composer test`, or a temporary probe).
4. Report: what is correct, what is wrong or risky, with a `call → actual → expected` table where helpful.

Report findings only. If there is a critical bug, say so clearly and stop.
