# Blade and Tailwind Quality

Load this reference before editing Tailwind classes, Blade markup, Livewire single-file component markup, reusable UI components, or repeated class patterns.

## Defaults

Use existing Flux, Blade, and Livewire components before writing new markup. When utility classes are needed, keep them intentional and local to the element that owns the visual responsibility.

## Class Placement

Choose where a class belongs before adding it:

- Parent: shared layout, stacking, gaps, typography inherited by children, repeated alignment.
- Child: unique size, state, color, border, interaction, or one-off alignment.
- Component: repeated button, field, table row, badge, card, or layout shell patterns.

Prefer `gap-*` for spacing between flex/grid siblings. Avoid repeating margin utilities on every child when parent gap solves the layout.

## Class Organization

Group utilities in a consistent mental order:

```text
layout -> spacing -> sizing -> typography -> color -> state -> effects
```

Example:

```blade
<flux:button class="inline-flex items-center gap-2 px-3 py-2 text-sm text-white bg-zinc-900 hover:bg-zinc-800">
    Save
</flux:button>
```

Do not churn unrelated class order in large templates. Improve organization only on touched elements or repeated patterns.

## Extraction

Extract repeated utility patterns when the same visual object appears in multiple places or the markup becomes hard to scan. Match existing project conventions:

- Flux component variant when Flux already provides the control.
- Blade component for reusable server-rendered markup.
- Livewire component when the repeated UI has server-side state or actions.

Do not extract a component for a one-off element just to reduce a single line of classes.

## Dark Mode and States

When nearby UI supports dark mode, new or edited UI should preserve that behavior. Include hover, focus, disabled, loading, and validation states when the element is interactive.
