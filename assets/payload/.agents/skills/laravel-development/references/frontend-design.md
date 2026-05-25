# Product UI Quality

Load this reference before building or redesigning Laravel pages, dashboards, onboarding flows, empty states, or complex Livewire interfaces.

## Product Context

Before editing UI, decide:

- Who uses this screen?
- What are they trying to complete?
- Is this a repeated work surface, a one-time setup flow, a report, or a marketing-style page?
- Should the screen prioritize speed, comparison, confidence, delight, or comprehension?

Let those answers drive density, hierarchy, copy length, controls, and visual tone.

## Laravel App Defaults

For SaaS, CRM, admin, and operational Laravel apps, prefer:

- Quiet, utilitarian layouts that support scanning and repeated use.
- Clear hierarchy through spacing, type scale, grouping, and alignment.
- Tables, lists, filters, segmented controls, tabs, badges, menus, and forms over decorative card-heavy pages.
- Full-width page sections and constrained content areas instead of nested card stacks.
- Flux components when available, with Tailwind utilities used to refine layout and state.

Use more expressive visual treatments only when the product context calls for it, such as onboarding, brand pages, reporting summaries, or user-facing landing pages.

## Visual Direction

Pick a clear direction before styling. The direction can be restrained or expressive, but it must be coherent:

- Minimal and precise.
- Dense and operational.
- Editorial and content-led.
- Warm and helpful.
- High-contrast and technical.
- Playful and approachable.

Avoid defaulting to generic AI aesthetics: purple/blue gradients, floating blobs, vague glass cards, stock-like dark hero imagery, unmotivated large rounded cards, and layouts that do not reveal the actual product state.

## Interaction States

Design every interactive surface with expected states:

- Empty, loading, disabled, hover, focus, active, selected, error, success, destructive confirmation.
- Use icons for familiar toolbar actions when available.
- Keep button labels short and specific.
- Keep forms close to the data they affect, with validation errors placed near fields.

## Typography and Layout

Use type scale according to context:

- Reserve large hero type for real heroes or page-level product moments.
- Use compact headings in dashboards, cards, modals, sidebars, and tables.
- Keep text from wrapping awkwardly inside buttons, badges, tabs, and narrow columns.
- Prefer stable dimensions for repeated controls, grid tiles, table rows, and toolbars so state changes do not shift the layout.

## Motion

Use motion to clarify state changes:

- Disclosure.
- Loading and completion.
- Row insertion/removal.
- Toasts and modal entry.

Keep motion brief and subtle in operational interfaces. Do not animate purely decorative elements when the user is trying to complete a task.
