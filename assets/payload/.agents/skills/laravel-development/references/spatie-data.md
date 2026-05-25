# Spatie Laravel Data

Use this reference when creating or reviewing `spatie/laravel-data` classes.

## Preferred Uses

Use Data objects when they clarify a boundary:

- Request payloads that feed Actions.
- API response shapes.
- External API input/output.
- Livewire form submission payloads.
- Job/event payloads with more than a few fields.
- Shared backend/frontend contracts through generated TypeScript.

Avoid Data objects when they only mirror an Eloquent model without adding validation, typing, transformation, or boundary clarity.

## Request Input Pattern

For HTTP controllers, either inject the Data object directly if the project embraces that pattern, or convert from a Form Request.

```php
public function store(CreateOrderData $data, CreateOrderAction $createOrder): RedirectResponse
{
    $order = $createOrder->execute($data);

    return redirect()->route('orders.show', $order);
}
```

```php
public function store(StoreOrderRequest $request, CreateOrderAction $createOrder): RedirectResponse
{
    $order = $createOrder->execute(CreateOrderData::from($request));

    return redirect()->route('orders.show', $order);
}
```

Choose Form Requests when authorization, conditional validation, or existing conventions are already request-centric. Choose Data validation when typed request payloads and response/resource reuse are the main benefit.

## Action Input Pattern

Prefer passing Data into Actions instead of raw validated arrays when the payload crosses a layer:

```php
final class CreateOrderAction
{
    public function execute(CreateOrderData $data): Order
    {
        return DB::transaction(function () use ($data): Order {
            return Order::create($data->toModelAttributes());
        });
    }
}
```

Define explicit conversion methods when model attributes differ from the external payload:

```php
public function toModelAttributes(): array
{
    return [
        'customer_id' => $this->customerId,
        'coupon_code' => $this->couponCode,
    ];
}
```

Avoid passing `$data->all()` blindly into models unless the Data object is intentionally shaped like fillable model attributes.

## Validation

Spatie Data can infer many rules from property types and supports validation attributes. Still prefer explicit rules when business semantics matter, such as uniqueness, enum constraints, dates, nested arrays, ownership, or file constraints.

Remember: validation happens before the Data object is created for request payloads. Once created, treat the object as valid input, not as an entity that revalidates itself.

## Naming

Use purpose-specific names:

```text
CreateOrderData
UpdateProfileData
OrderSummaryData
StripeCustomerData
```

Do not name every DTO after a model if the object represents a command or response variant.

## Livewire Note

For Livewire public properties, keep scalar state by default and create Data at submit time. If a Data object must be public Livewire state, implement `Wireable` and use Spatie's `WireableData` trait, then validate in the component because Laravel Data does not validate hydrated Livewire object state.
