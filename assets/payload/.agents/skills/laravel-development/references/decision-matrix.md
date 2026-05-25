# Decision Matrix

Use this reference when a Laravel feature could plausibly fit several architecture styles.

## Boundary Questions

Ask these in order:

1. Is this just request handling, rendering, or redirecting?
   Keep it in the controller or Livewire component.

2. Is this a user/business operation with durable effects?
   Create an Action.

3. Is this reusable behavior that several use cases need?
   Create a Service.

4. Is testing pressure the main reason for adding a layer?
   Improve the test setup first unless production code is missing a named concept, reusable behavior, or real boundary.

5. Is this about retrieving/storing data from a source callers should not know about?
   Consider a Repository.

6. Is this mainly an Eloquent query?
   Prefer scopes, custom builders, query objects, or model methods.

7. Is test setup pushing toward a repository?
   First ask whether factories, factory states, scopes, a query object, or a named service would make the production concept clearer.

8. Is an array crossing a boundary and becoming unclear?
   Use a Data object.

## Actions vs Services

Use an Action when the class name naturally starts with a verb and represents one business operation:

```php
CreateInvoiceAction
ApproveInviteAction
SyncCustomerFromStripeAction
```

Use a Service when the class name is a capability or provider and may support several focused methods:

```php
TaxCalculator
InventoryAllocator
StripeBillingGateway
```

If a Service grows unrelated methods, split it into Actions or smaller Services.

## Query Objects vs Repositories

Use a query object when the data is still clearly Eloquent but the read query is complex or reused:

```php
final class SearchUsersQuery
{
    public function handle(UserSearchData $data): LengthAwarePaginator
    {
        return User::query()
            ->when($data->search, fn ($query) => $query->whereLike('name', "%{$data->search}%"))
            ->latest()
            ->paginate();
    }
}
```

Use a repository when the caller should depend on a contract instead of Eloquent:

```php
interface CustomerDirectory
{
    public function findByEmail(string $email): ?CustomerData;
}
```

The implementation may use Eloquent, an API, Scout, or a tenant-specific data source.

## Testing Pressure and Layers

Do not create architecture only because the current test would be easier to mock. Laravel tests can often use factories, database transactions, framework fakes, and focused feature/action tests more honestly than mocked indirection.

General rule:

```text
If testing pressure suggests a new layer,
first ask whether production code is missing a named concept
or whether the test setup is merely inconvenient.
```

Add a layer when it clarifies production behavior, protects a real boundary, or names a reusable concept. If it only shortens one test, improve the test setup instead.

### Eloquent and Repositories

Do not create repositories only because mocking Eloquent would make a unit test easier. Laravel tests can often use factories, database transactions, fakes, and focused feature/action tests more honestly than a mocked repository.

When direct Eloquent is clean in production but the test setup feels heavy, use this ladder:

```text
Direct Eloquent
-> factory state or test helper
-> local scope or custom builder
-> query object
-> domain service
-> repository or port
```

Choose the first step that makes the production code clearer. A repository is appropriate when the production code needs a data-source or domain boundary, not when the test only wants to avoid the database.

Good reason to extract:

```text
This eligibility rule is a named concept, reused in several flows, and hard to read inline.
```

Weak reason to extract:

```text
This direct model query is simple, but mocking a repository would make this one unit test shorter.
```

### Actions

Do not create an Action only because testing a controller or Livewire method is inconvenient.

```text
Controller or Livewire method
-> Form Request or Data object
-> local helper when truly local
-> Action when it becomes a business use case
```

Good Action pressure: `ApproveInvoiceAction` is a real operation with authorization, transaction, events, and reuse.

Weak Action pressure: a controller has one line of `Post::create(...)`, but an Action would be easier to mock.

### Services

Do not create Services just to mock ordinary PHP or Eloquent behavior.

```text
Inline logic
-> model method, enum, or value object
-> Action
-> focused Service
-> interface-backed Service or Gateway
```

Good Service pressure: `TaxCalculator`, `InventoryAllocator`, `StripeBillingGateway`, or `PermissionResolver` is a cohesive capability.

Weak Service pressure: `UserService::create()` wraps `User::create()` so tests can mock it.

### Interfaces and Contracts

Do not create interfaces only because mocking concrete classes feels cleaner.

```text
Concrete class injection
-> Laravel fake or test double at the framework boundary
-> mock concrete class when appropriate
-> interface only at a replaceable boundary
```

Good interface pressure: multiple implementations, provider swapping, external systems, tenant-specific behavior, or a meaningful port.

Weak interface pressure: every Service automatically gets a matching `ServiceInterface`.

### DTOs and Spatie Data

Do not create Data objects only to avoid passing arrays in tests.

```text
Validated array or named parameters
-> Form Request
-> Data object for boundary payload
-> specialized Data object for reused contract
```

Good Data pressure: the payload crosses a boundary, needs validation/transformation, or is reused as a request, response, event, job, or external API contract.

Weak Data pressure: a tiny internal two-field method feels easier to assert with a DTO.

### Form Requests

Do not create Form Requests only because controller tests are easier with `$request->validated()`. The threshold is lower than repositories because Form Requests are conventional Laravel HTTP boundaries, but they should still represent HTTP validation or authorization.

```text
Inline validation for tiny local cases
-> Form Request for named HTTP validation/authorization
-> Data object when a typed payload contract matters
```

### Events and Jobs

Do not introduce events or jobs only because they are easy to fake in tests.

```text
Inline side effect
-> defer() for lightweight post-response work
-> event for domain notification
-> job for retryable or async work
```

Good event/job pressure: the side effect should be decoupled, async, retryable, post-commit, or observed by multiple listeners.

Weak event/job pressure: synchronous local code becomes an event only because `Event::fake()` makes the test neat.

### Value Objects and Enums

Do not create value objects or enums only to isolate conditionals in tests.

```text
Inline conditional
-> named private method or model method
-> enum or value object when valid states/rules repeat
```

Good value-object pressure: the concept has valid states, formatting, comparison, or repeated behavior.

Weak value-object pressure: a one-off boolean branch is easier to unit test if wrapped.

## Interface Rule

Create interfaces for replaceable boundaries, not for every class.

Good interface targets:

- Payment providers.
- Search backends.
- External APIs.
- Storage adapters.
- Tenant-specific implementations.
- Local fake vs production implementation.

Usually unnecessary:

- Single-use Actions.
- Eloquent-only repositories that proxy CRUD.
- Services with one implementation and no boundary pressure.

## Placement

Follow the project first. If no convention exists, prefer:

```text
app/Actions/{Domain}/CreateThingAction.php
app/Data/{Domain}/CreateThingData.php
app/Services/{Domain}/ThingService.php
app/Contracts/{Boundary}/ThingGateway.php
app/Repositories/{Boundary}/EloquentThingRepository.php
```

For SFCs, follow Livewire configuration and existing component locations.
