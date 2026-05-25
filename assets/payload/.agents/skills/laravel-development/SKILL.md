---
name: laravel-development
description: "Use when designing, implementing, reviewing, or refactoring Laravel application code, especially features that touch controllers, Livewire components, Actions, Services, Eloquent models, Form Requests, policies, jobs, events, Spatie Laravel Data, Pest tests, Blade views, Tailwind classes, Flux UI, or application/domain boundaries. Provides Laravel architecture, PHP/Pest quality, UI hygiene, and verification guidance while choosing the smallest framework-native shape that fits. Pair with narrower skills for Fortify/auth, Livewire, Flux UI, Pest, Tailwind, or backend best practices when those domains apply. Do not use for documentation-only changes, dependency installation, deployment-only work, frontend-only work outside Laravel, or non-Laravel code."
---

# Laravel Development

## Core Principle

Use Laravel conventions first, then add custom architecture only where it protects a real boundary. Favor code that is explicit, testable, and boring over layered ceremony.

Default shape:

```text
HTTP controller or Livewire component
  -> validates and authorizes input
  -> creates typed Data when useful
  -> calls one Action for meaningful writes
  -> renders or redirects

Action
  -> coordinates the use case
  -> uses Eloquent, services, policies, jobs, events, transactions
  -> returns a model, result object, or Data object

Service
  -> implements reusable capability, domain process, or integration

Repository
  -> hides a real data-source boundary, not routine Eloquent CRUD
```

## Required Setup

Before making Laravel code changes, use the project's Laravel documentation search tooling when available. Scope docs searches to relevant packages such as `laravel/framework`, `livewire/livewire`, `livewire/flux`, `laravel/fortify`, `pestphp/pest`, or `spatie/laravel-data`.

Also activate companion skills when they apply:

- `laravel-best-practices` for any Laravel backend code.
- `livewire-development` for Livewire components, including single-file components.
- `fluxui-development` for `<flux:*>` UI.
- `pest-testing` for tests.
- `fortify-development` for authentication.
- `tailwindcss-development` for Tailwind component layout and styling.

Inspect sibling files before choosing names, namespaces, component format, DTO location, and test style. Existing project conventions beat generic preferences.

## Decision Matrix

Use this matrix before creating files:

| Need                                        | Prefer                                                    | Avoid                                                    |
| ------------------------------------------- | --------------------------------------------------------- | -------------------------------------------------------- |
| Simple page or REST endpoint                | Controller with route model binding and Form Request/Data | Custom service layer for one line of Eloquent            |
| Meaningful write workflow                   | Single-purpose Action                                     | Fat controller/component method                          |
| Reusable calculation/process                | Service                                                   | Static helper or unrelated model method                  |
| External API/provider                       | Service or Gateway behind interface                       | Concrete provider calls scattered through UI             |
| Test setup suggests a new layer             | Name the production concept or improve test setup         | Layer added only so the current test can mock it         |
| Complex reusable read query                 | Scope, custom builder, or query object                    | Repository with generic CRUD methods                     |
| Test setup is hard around Eloquent          | Factory states, scopes, query object, or named service    | Repository created only so Eloquent can be mocked        |
| Multiple data sources/swappable persistence | Repository contract                                       | Direct Eloquent in callers that must not know the source |
| Request/response payload contract           | Spatie `Data` or Form Request/API Resource                | Untyped arrays across layers                             |
| Livewire form state                         | Public scalar/array properties, then Data at submit       | Large mutable models as public state                     |

Load `references/decision-matrix.md` when the architecture choice is ambiguous or the feature touches several layers.

If testing pressure suggests adding a layer, first ask whether production code is missing a named concept or whether the test setup is merely inconvenient. Improve factories, fakes, scopes, test helpers, or boundary-level tests before adding architecture. Add a layer when it clarifies production behavior, protects a real boundary, or names a reusable concept.

## Controllers

Keep controllers as HTTP adapters. They should route, authorize through Form Requests or policies, delegate meaningful work, and return responses.

Good controller method:

```php
public function store(StoreOrderRequest $request, CreateOrderAction $createOrder): RedirectResponse
{
    $order = $createOrder->execute(CreateOrderData::from($request));

    return redirect()->route('orders.show', $order);
}
```

Use implicit route model binding and named routes. Do not put transactions, external API calls, multi-model orchestration, or business state machines in controllers.

## Actions

Create Actions for use cases, especially writes. Name them as verbs: `CreateOrderAction`, `CancelSubscriptionAction`, `ApproveTimesheetAction`.

Action rules:

- Use one public `execute()` or `handle()` method, following project convention.
- Inject dependencies through the constructor.
- Accept typed inputs when useful: models, IDs, Spatie Data, enums, value objects.
- Own transactions for the use case when multiple writes must succeed together.
- Dispatch events/jobs after the durable state change, preferably after commit when relevant.
- Return the domain result the caller needs.

Avoid generic multi-method managers like `OrderService` if the class is really a bag of unrelated use cases.

## Services

Use Services for cohesive reusable capabilities or integrations:

- `PriceCalculator`
- `InventoryAllocator`
- `StripeBillingGateway`
- `PdfGenerator`
- `TaxResolver`

Bind interfaces only at real boundaries: external providers, replaceable implementations, environment-specific fakes, or multiple implementations. Do not create interfaces for every concrete class by reflex.

## Repositories

Do not require Eloquent models to be accessed only through repositories. Eloquent is Laravel's native persistence and query layer.

Use repositories only when callers should not know where data comes from:

- Eloquent today, external API/search index/cache/remote database tomorrow.
- Multiple implementations selected by environment or tenant.
- A domain boundary where persistence details must be hidden.
- Complex read/write data access that cannot live cleanly as scopes, builders, or query objects.

Avoid repositories that only proxy `find`, `create`, `update`, `delete`, or return an Eloquent builder without adding a real boundary.

Do not introduce a repository only to make Eloquent mockable. When direct Eloquent is clean in production but awkward in tests, first improve factories, add factory states, extract a local scope/custom builder, or name the query with a query object. If the same testing pressure keeps returning, treat it as evidence that a production concept may deserve a name, not as automatic justification for a repository.

## Eloquent Models

Use models for persistence behavior that belongs to the entity:

- Relationships, casts, accessors/mutators, factories, scopes, custom builders.
- Small invariant methods that describe the model's own state.
- Domain language that does not coordinate unrelated services.

Avoid making models responsible for external APIs, broad workflows, UI state, or operations involving many aggregates. Move those to Actions or Services.

## Spatie Laravel Data

Use Spatie Data at boundaries where typed payloads reduce ambiguity:

- Incoming request payloads.
- Livewire submit payloads.
- API responses.
- External API payloads.
- Job/event payloads when arrays would become unclear.
- TypeScript contracts when the project uses that generation.

Do not replace every Form Request or model with Data automatically. Use Data when a typed contract is valuable.

Load `references/spatie-data.md` before implementing Data classes or choosing between Form Requests, API Resources, and Data objects.

## Livewire Single-File Components

Treat a Livewire component as the interactive adapter, similar to a controller plus view state.

SFCs may own:

- UI state: filters, modal flags, selected IDs, current step, form fields.
- Validation and authorization for user-triggered actions.
- Simple read queries for rendering.
- Calls to Actions for durable business operations.

Move business workflows, transactions, external APIs, and cross-model orchestration out of the SFC.

Load `references/livewire-sfc.md` before creating or refactoring Livewire components.

## PHP and Pest Quality

Use the local PHP and Pest rules from `AGENTS.md` and companion skills first. This skill adds a quality overlay for Laravel development work:

- Keep production PHP strict, typed, dependency-injected, and readable.
- Add docstrings to every class, function, and method. Each docstring must describe what the class, function, or method does; keep the wording concise, behavior-focused, and useful beyond repeating the signature.
- When fixing static-analysis issues, prefer precise annotations, narrow type guards, or small boundary casts before changing runtime behavior.
- Do not use PHP `assert()` in production code to satisfy analysis.
- Make Pest tests prove behavior. Avoid type-only, null-only, or `expect(true)->toBeTrue()` assertions.
- Structure tests around observable outcomes: persisted state, redirects, events, queued jobs, rendered output, authorization, validation, or external boundary interactions.
- Use datasets for repeated validation or scenario matrices, and chain related assertions when they describe one object or outcome.

Load `references/php-pest.md` before writing or reviewing PHP production code, Pest tests, static-analysis fixes, mocks, datasets, or architecture tests.

## Blade and Tailwind Quality

For Laravel UI work, use Flux and Livewire conventions first, then Tailwind utilities where appropriate.

- Put shared layout, spacing, and typography classes on the nearest sensible parent instead of repeating them on every child.
- Group utilities consistently: layout, spacing, sizing, typography, color, state, effects.
- Extract repeated utility patterns into Blade, Flux, or Livewire components that match existing project conventions.
- Keep dark-mode behavior consistent with nearby UI when the project already supports it.

Load `references/blade-tailwind.md` before editing Tailwind classes, Blade markup, Livewire SFC markup, reusable UI components, or repeated class patterns.

## Product UI Quality

Laravel UI work should feel designed for the product context, not generated from a generic dashboard template.

- Identify the user, task density, and tone before choosing layout, visual hierarchy, and interaction patterns.
- For operational SaaS and admin interfaces, prefer quiet density, scan-friendly tables, predictable navigation, and restrained ornament.
- Use typography, spacing, state styling, and empty/loading/error states deliberately; the details should make the workflow easier to understand.
- Avoid one-note palettes, generic purple gradients, decorative blobs, stock-looking atmosphere, and oversized marketing composition inside app screens.
- Add motion sparingly for state changes, loading, disclosure, and feedback; never let animation obscure the task.

Load `references/frontend-design.md` before building or redesigning Laravel pages, dashboards, onboarding flows, empty states, or complex Livewire interfaces.

## Testing

Every architecture change needs programmatic verification. Prefer focused Pest feature tests or Livewire component tests over broad end-to-end coverage unless the workflow needs it.

Test at the boundary that proves the behavior:

- Action tests for use-case rules and transactions.
- Feature tests for HTTP flows.
- Livewire tests for component interaction and validation.
- Service tests with fakes for provider behavior.

## Verification

After making code changes, run the project lint command:

```bash
composer lint
```

Fix every linting, formatting, static analysis, or architecture issue it reports. Re-run `composer lint` until it exits successfully with no remaining issues.

After linting is clean, run:

```bash
composer test
```

Fix any failing tests or coverage failures, then re-run `composer test` until it passes. If a failure is unrelated to the current change or cannot be fixed safely, report it clearly with the command output summary and the suspected reason.

## Review Checklist

Before finishing, verify:

- The layer added has a clear reason.
- Controllers and Livewire components remain adapters.
- Eloquent is used directly where it is the clearest Laravel solution.
- Repositories exist only for real data-source boundaries.
- DTOs clarify payloads instead of duplicating model structure pointlessly.
- Authorization and validation happen before business mutations.
- Transactions wrap multi-write consistency.
- Every class, function, and method has a concise docstring that describes what it does.
- PHP and Pest changes prove behavior rather than types alone.
- Product UI choices match the user workflow, density, and tone.
- Blade and Tailwind changes avoid repeated utility noise and preserve local UI conventions.
- `composer lint` passes after all lint issues are fixed.
- `composer test` passes after linting is clean.
