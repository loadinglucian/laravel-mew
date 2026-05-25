---
name: laravel-mew
description: "Apply the curated Laravel Mew starter stack to a Laravel application: install audited packages, merge required Composer configuration, copy bundled payload templates, apply audited environment mutations, run expected follow-up commands, verify with `composer lint` and `composer test`, and report licensed manual follow-up steps. Use when the user wants to initialize a fresh Laravel app, apply the Laravel Mew baseline to an existing app, or reproduce the Mew bootstrap manually from audited instructions. Do not use for generic Laravel maintenance, framework upgrades, unrelated package installs, or partial refactors that should preserve a custom bootstrap."
---

# Laravel Mew

Bootstrap a Laravel application with the audited Laravel Mew starter workflow.

> **IMPORTANT**
>
> - Read [references/bootstrap-blueprint.md](references/bootstrap-blueprint.md) before making bootstrap edits.
> - Treat the blueprint and [assets/payload](assets/payload) as the authoritative audited sources. The payload directory is the source of truth for copyable files; the blueprint covers package lists, Composer mutations, command order, environment mutations, cleanup rules, and other non-file behavior. When copying payloads, ignore system dust such as `.DS_Store`, `Thumbs.db`, `Desktop.ini`, AppleDouble `._*` files, and similar metadata files.
> - Keep the workflow non-interactive. Never rely on prompts, confirmations, editor sessions, or manual terminal input.
> - Merge `composer.json` idempotently without duplicating scripts, repositories, config entries, or unrelated existing content.
> - If the user asks for a preview, dry run, audit, or plan only, stop after the analysis and proposed change summary.

## Context

Laravel Mew is an opinionated starter baseline with overwrite-oriented payload behavior. The skill applies that behavior directly, so inspect existing target files before editing and call out customizations that would be replaced unless the user has already approved the bootstrap.

## Documents

The blueprint expands the audited workflow into:

- Exact Composer and Node package sets
- Conditional package rules
- Composer script mutations
- Deferred, post-update, and post-payload command order
- Final `composer lint` and `composer test` verification loops
- Licensed manual follow-up commands
- Payload copy rules and environment mutations
- Audited differences between secondary documentation and actual runtime behavior

## Instructions

### Validate The Project

1. Confirm the current working directory is a Laravel application before making changes.
2. Verify that `composer.json` exists and that the project depends on `laravel/framework` or otherwise clearly identifies as Laravel.
3. Detect the frontend package manager from the project’s lockfiles, keep using the established manager, and confirm its CLI is available before installing Node packages.
4. Check whether key payload targets already exist and whether they appear customized.

### Install Packages

1. Install the Composer packages from the blueprint, preserving the `require` versus `require-dev` split.
2. Skip conditional packages only when their blueprint prerequisite is absent.
3. Run Composer and frontend package manager commands non-interactively, using flags such as `--no-interaction`, `--force`, `--yes`, or `CI=1` only when they prevent prompts without changing the intended result.
4. If a package install step cannot be performed non-interactively or the detected package manager is unavailable, stop and report the blocker instead of falling back to a prompt or switching managers silently.
5. Install the Node packages from the blueprint with the detected package manager.

### Merge Composer Configuration

1. Apply the Laravel Mew `composer.json` mutations directly instead of relying on any bootstrap package to contribute them.
2. Merge the audited Composer scripts without duplicating existing commands.
3. Merge any required repository, `config`, or `extra` sections idempotently.
4. Preserve unrelated `composer.json` content and ordering where practical.

### Copy Payload And Update Environment

1. Recursively copy every regular file from [assets/payload](assets/payload) into the target Laravel project using the same relative paths, excluding only system metadata files such as `.DS_Store`, `Thumbs.db`, `Desktop.ini`, AppleDouble `._*` files, and similar non-payload artifacts.
2. Remove blueprint-designated legacy files before copying the bundled payload.
3. Use overwrite semantics for Laravel Mew payload targets after the user has approved or requested the bootstrap.
4. Apply only the environment mutations listed in the blueprint unless the user explicitly asks for more.

### Run Follow-Up Commands

1. Run the deferred setup commands from the blueprint after package installation.
2. Run any remaining post-payload commands in blueprint order.
3. Do not run licensed manual follow-up commands; report the credentialed command form the user must run instead.
4. Treat only the blueprint-designated commands as soft failures: report non-zero exits, but do not abort the whole bootstrap solely because one of those commands fails.

### Verify The Project

1. After package installation, Composer mutations, payload copying, environment updates, and non-licensed follow-up commands are complete, run `composer lint` from the target project root.
2. If `composer lint` fails, inspect the reported issues, fix them directly, and re-run `composer lint`. Repeat until `composer lint` exits successfully or a blocker prevents safe repair.
3. After `composer lint` succeeds, run `composer test` from the target project root.
4. If `composer test` fails, inspect the failures, fix them directly, and re-run `composer test`. Repeat until `composer test` exits successfully or a blocker prevents safe repair.
5. Do not treat `composer lint` or `composer test` as soft failures. If either cannot be made green, stop and report the remaining failures with the attempted fixes.

### Report Results

1. Summarize installed packages, merged Composer changes, removed legacy workflows, copied or overwritten payload files, changed environment files, and follow-up command results.
2. Mention whether blueprint-designated legacy files were removed, skipped because customized, or absent.
3. Call out intentional deviations from the default Laravel Mew stack, whether user-requested or forced by project context.
4. Report the final `composer lint` and `composer test` results, including any blockers that prevented a green verification.
5. Mention soft-failed commands and any manual attention they need, including licensed activation commands that were intentionally not run.

## Standards

- Keep the skill portable across agent clients by describing required capabilities rather than product-specific features.
- Keep edits scoped to the Laravel Mew footprint unless the user explicitly asks for more.
- Preserve existing project conventions when choosing commands, package managers, and file-editing strategies.
- Run the required verification commands from the target project root.

## Constraints

- Never overwrite unrelated user changes outside the Laravel Mew footprint.
- Never skip the final `composer lint` and `composer test` verification loops during an approved bootstrap unless the user explicitly requests preview, dry-run, audit, or plan-only mode.
