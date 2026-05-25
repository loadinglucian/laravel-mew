# Livewire Single-File Components

Use this reference when building or refactoring Livewire SFCs.

## Role

Treat the SFC as an interactive adapter:

```text
SFC public state
  -> validation and authorization
  -> Data object if useful
  -> Action for durable work
  -> redirect, dispatch, toast, or rerender
```

Keep UI behavior in the SFC. Move business workflows to Actions.

## State

Good public state:

- Form fields: `public string $name = '';`
- Filters and search terms.
- Selected IDs.
- Modal and tab flags.
- Pagination/sorting state.
- Small arrays of user-editable form rows.

Avoid public state containing secrets or authoritative business facts. Anything public can be serialized to the browser and sent back.

## Reads

Simple reads can live in the component:

```php
public function with(): array
{
    return [
        'orders' => Order::query()
            ->latest()
            ->paginate(10),
    ];
}
```

Use scopes, builders, or query objects when filtering logic grows or is reused.

## Writes

Use method injection for one-off dependencies:

```php
public function save(CreateOrderAction $createOrder): void
{
    $validated = $this->validate();

    $order = $createOrder->execute(CreateOrderData::from($validated));

    $this->redirectRoute('orders.show', $order);
}
```

Use `boot()` only for dependencies needed across multiple methods on every request. Do not rely on constructor injection for Livewire components.

## Validation

Validate in component actions as if they were HTTP requests. Prefer rules close to the state they validate, unless the project uses Livewire Form classes or Data validation consistently.

When using Spatie Data as public Livewire state, do not assume the Data object validates itself during hydration. Validate explicitly before writes.

## Authorization

Authorize in every mutating action. Use policies or gates close to the operation:

```php
public function cancel(CancelOrderAction $cancelOrder, Order $order): void
{
    $this->authorize('cancel', $order);

    $cancelOrder->execute($order);
}
```

## Flux UI

Use Flux components for forms, modals, tables, buttons, toasts, and common controls when the project uses Flux. Keep Flux markup in the SFC view section and keep state/action logic in the PHP section.

Always include stable keys for loops:

```blade
@foreach ($orders as $order)
    <flux:table.row wire:key="order-{{ $order->id }}">
        ...
    </flux:table.row>
@endforeach
```

## Tests

Use Livewire tests for interaction:

```php
Livewire::test(CreateOrder::class)
    ->set('customerName', 'Ada')
    ->call('save')
    ->assertRedirect(route('orders.show', Order::first()));
```

Use Action tests for business rules that do not need the component.
