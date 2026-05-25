# Laravel Mew Blueprint

This file records the audited Laravel Mew bootstrap behavior so the `laravel-mew` skill can apply the full starter stack directly and predictably.

Laravel Mew adds one intentional constraint on top of the audited workflow: every shell command must run non-interactively.

## Context

The blueprint is the source of truth for package lists, Composer mutations, command order, environment mutations, cleanup rules, verification requirements, manual follow-up steps, and known differences from secondary documentation. The `assets/payload` directory is the source of truth for copyable file payloads.

Use this file as an allow-list for non-file bootstrap behavior. If a package, command, environment mutation, cleanup rule, verification requirement, or manual follow-up step is not listed here, it is outside the audited Laravel Mew bootstrap unless the user explicitly asks for an additional change.

## Core Flow

The audited command runs in this order:

1. Run `composer update -W --no-scripts`.
2. Install the configured Composer packages.
3. Run `composer dump-autoload`.
4. Run deferred package commands.
5. Run `composer run-script post-update-cmd` with soft-fail behavior.
6. Detect the frontend package manager and run its update command.
7. Install the configured Node packages.
8. Remove legacy workflow files that conflict with the bundled testing workflow.
9. Remove legacy generic repository files from prior Mew payloads when they are still the thin generated versions.
10. Remove the prior generated `laravel-architecture` agent skill payload when it is still the old bundled version.
11. Force-copy every regular file from `assets/payload` into the Laravel project, preserving relative paths and excluding system metadata files.
12. Update every root `.env*` file so sessions use encrypted cookies.
13. Run `composer lint` from the project root, fix all reported linting issues, and re-run `composer lint` until it passes.
14. Run `composer test` from the project root, fix all reported test failures, and re-run `composer test` until it passes.
15. Report licensed manual follow-up commands.

The audited workflow included an upfront confirmation gate and then overwrote payload targets unconditionally once confirmed. Laravel Mew skips that confirmation layer and proceeds only when the user has requested or approved the bootstrap.

## Payload Copying

Recursively copy every regular file from `assets/payload` into the target Laravel project using the same relative path and overwrite semantics. Ignore system metadata files such as `.DS_Store`, `Thumbs.db`, `Desktop.ini`, AppleDouble `._*` files, and similar non-payload artifacts.

Do not maintain a duplicate file inventory in this blueprint. Add, remove, or rename bundled file payloads by changing the files under `assets/payload`; reserve this blueprint for packages, commands, environment mutations, cleanup behavior, verification, and other bootstrap behavior that cannot be represented as a file payload.

## Composer Packages

### `require`

- `livewire/flux`
  Prerequisite: only install when `livewire/livewire` already exists in `composer.json`.
  Manual follow-up: do not run `php artisan flux:activate`; tell the user to run `php artisan flux:activate <email> <key>` with their Flux credentials.

- `spatie/laravel-data`
  Deferred command: `php artisan vendor:publish --provider=Spatie\LaravelData\LaravelDataServiceProvider --tag=data-config`

- `loadinglucian/laravel-optimal-sqlite`

### `require-dev`

- Laravel Mew bootstrap scripts
  Implementation note: merge the Composer scripts in this blueprint directly as part of the bootstrap.

- `barryvdh/laravel-ide-helper`
  Composer `post-update-cmd` additions:
  `Illuminate\Foundation\ComposerScripts::postUpdate`
  `@php artisan ide-helper:generate`
  `@php artisan ide-helper:meta`
  `@php artisan ide-helper:models --nowrite`
  Deferred commands:
  `php artisan ide-helper:generate`
  `php artisan ide-helper:meta`
  `php artisan ide-helper:models --nowrite`

- `beyondcode/laravel-query-detector`

- `rector/rector`

- `laravel/pint`

- `larastan/larastan`

- `pestphp/pest`
- `pestphp/pest-plugin-arch`
- `roave/security-advisories:dev-latest`

## Composer Mutations

Merge these scripts into `composer.json` without duplicating existing commands:

```json
{
  "scripts": {
    "lint": [
      "rector process",
      "pint --parallel",
      "phpstan analyse --memory-limit=2G"
    ],
    "lint:check": [
      "rector process --dry-run",
      "pint --parallel --test",
      "phpstan analyse --memory-limit=2G"
    ],
    "test": [
      "@php artisan config:clear --ansi",
      "@lint:check",
      "@php artisan test --parallel --coverage --min=74"
    ],
    "post-update-cmd": [
      "Illuminate\\Foundation\\ComposerScripts::postUpdate",
      "@php artisan ide-helper:generate",
      "@php artisan ide-helper:meta",
      "@php artisan ide-helper:models --nowrite"
    ],
    "autoload-dev": {
      "exclude-from-classmap": ["tests/CICanary.php"]
    }
  }
}
```

No repository entries or extra Composer config are currently defined by the audited bootstrap configuration.

## Command Execution

Prefer non-interactive forms when executing package installation and follow-up commands:

- Composer: use forms such as `composer require --no-interaction ...`, `composer dump-autoload --no-interaction`, and `composer run-script post-update-cmd --no-interaction`.
- Artisan: append `--no-interaction` when the command supports it.
- Other CLI tools: use `--force`, `--yes`, `CI=1`, or equivalent flags when they prevent prompts without changing the intended outcome.

Treat these commands as soft failures: `composer run-script post-update-cmd`. Report failures, but do not abort the whole bootstrap solely because one of these commands exits non-zero.

## Final Verification

After package installation, Composer mutations, payload copying, environment updates, and non-licensed follow-up commands are complete, run `composer lint` from the target project root. If it fails, inspect the output, fix the reported issues directly, and re-run `composer lint`; repeat until the command exits successfully or a blocker prevents safe repair.

After `composer lint` passes, run `composer test` from the target project root. If it fails, inspect the output, fix the reported failures directly, and re-run `composer test`; repeat until the command exits successfully or a blocker prevents safe repair.

Do not treat `composer lint` or `composer test` as soft failures. A bootstrap is not complete until both commands pass or the remaining blocker has been reported with the attempted fixes.

## Manual Follow-Up

When `livewire/flux` is installed, do not run `php artisan flux:activate` during bootstrap. Flux activation requires license credentials and supports the form `php artisan flux:activate <email> <key>`, so report that command as a manual follow-up for the user.

## Node Packages

Install these packages with the project’s existing package manager.

### Dependencies

- `tailwindcss`
- `@tailwindcss/vite`

### Dev Dependencies

- `prettier`
- `prettier-plugin-blade`
- `prettier-plugin-tailwindcss`

## Frontend Package Manager Detection

The upstream implementation checks for existing lockfiles and falls back to `npm`.

Its exact enum order is `yarn`, `pnpm`, `bun`, then fallback `npm`.

Laravel Mew should prefer the current project’s established package manager and avoid changing managers unnecessarily.

Confirm the selected package manager CLI is available before running frontend installs. If it is missing, report the blocker instead of silently switching to another manager.

## Environment Mutations

Update every root-level `.env*` file in the Laravel project:

- `SESSION_DRIVER=cookie`
- `SESSION_ENCRYPT=true`

The original service updates existing lines in place and appends missing keys.

## Workflow Cleanup

Remove these files from the target project when they exist because `.github/workflows/test.yml` replaces their testing and linting responsibilities:

- `.github/workflows/lint.yml`
- `.github/workflows/tests.yml`

Remove these files from the target project when they still match the old Laravel Mew thin repository payload. If either file has been customized or a project uses repositories as real data-source boundaries, do not delete the custom implementation; report the difference instead.

- `app/Contracts/RepositoryInterface.php`
- `app/Repositories/BaseRepository.php`

Remove these files from the target project when they still match the prior generated Laravel Mew `laravel-architecture` payload. If a target project has customized any of these files, do not delete the custom implementation; report the difference instead. The replacement audited payload is the broader `laravel-development` skill bundled under `assets/payload`.

- `.agents/skills/laravel-architecture/agents/openai.yaml`
- `.agents/skills/laravel-architecture/references/decision-matrix.md`
- `.agents/skills/laravel-architecture/references/livewire-sfc.md`
- `.agents/skills/laravel-architecture/references/spatie-data.md`
- `.agents/skills/laravel-architecture/SKILL.md`

## Known Differences

- The bootstrap script set is merged directly into `composer.json`.
- The audited workflow overwrote payload targets after confirmation. Laravel Mew preserves that overwrite behavior only after the user has requested or approved the bootstrap.
