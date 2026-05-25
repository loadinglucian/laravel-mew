# PHP and Pest Quality

Load this reference for PHP production edits, Pest tests, static-analysis fixes, mocks, datasets, or architecture tests.

## Production PHP

Follow `AGENTS.md`, Laravel conventions, and the local Laravel skills first. Use these additional checks while editing:

- Keep `declare(strict_types=1);` in PHP files.
- Use explicit parameter and return types. Use PHPDoc for array shapes, generics, template-like types, or values that signatures cannot express.
- Use constructor property promotion when it improves clarity.
- Use braces for every control structure.
- Put literal and constant comparisons on the left side, while keeping normal comparison order for two variables.
- Prefer dependency injection over service location.
- Keep comments rare and useful; explain intent or non-obvious constraints, not mechanics.

## Static Analysis Fixes

When linting or PHPStan reports type issues, fix in this order:

1. Add or tighten the most local useful type annotation.
2. Add a narrow type guard when runtime data is genuinely mixed.
3. Add a small boundary cast when input crosses from an untyped source.
4. Change runtime behavior only when the failure exposes a real bug.

Do not use PHP `assert()` in production code only to satisfy analysis.

## Pest Tests

Write tests that would fail if the behavior regressed:

- Prefer behavior names such as `it('redirects guests away from billing')`.
- Use Arrange, Act, Assert structure when the test is more than a few lines.
- Assert outcomes: database state, model state, redirects, validation errors, authorization, rendered output, dispatched events, queued jobs, notifications, or provider interactions.
- Avoid type-only checks such as `toBeArray()`, `toBeInstanceOf()`, or `not->toBeNull()` unless paired with meaningful value assertions.
- Never use `expect(true)->toBeTrue()` as a skip or placeholder.
- Avoid `sleep()` or real-time waits. Prefer fakes, clocks, zero polling intervals, or direct state changes.
- Use datasets for repeated validation rules or scenario matrices.
- Chain related assertions for one object or response when it improves readability.

## Mocking

Mock external boundaries, not the code under test. Prefer Laravel fakes for framework services such as events, queues, notifications, mail, storage, HTTP, and time. When using Mockery or Pest mocks, assert the meaningful interaction, including arguments and call count when they matter.

## Architecture Tests

Use architecture tests to enforce stable project conventions, not temporary preferences. Avoid rules that force generic repositories, interfaces, or layers unless the project has a real boundary that needs them.
