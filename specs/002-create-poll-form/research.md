# Research: Create Poll Form

There were no open `NEEDS CLARIFICATION` items. These are the choices that shape the implementation.

## 1. Livewire version

- **Decision**: `livewire/livewire:^4.4`.
- **Rationale**: Current major release. Composer metadata shows it supports PHP 8.1+ and Laravel 12, which this project meets.
- **Alternatives considered**: Livewire 3, still maintained and familiar from older tutorials, but there is no existing code that needs it.

## 2. Component format

- **Decision**: Class-based (`app/Livewire/CreatePoll.php` plus `resources/views/livewire/create-poll.blade.php`), created with `--class`.
- **Rationale**: The request refers to a `render` method and component properties and actions; this is the format that matches. See [Livewire components](https://livewire.laravel.com/docs/4.x/components).
- **Alternatives considered**: Single-file component (the v4 default, with a ⚡ filename) and multi-file component.

## 3. Removing an option

- **Decision**: `unset` the key and keep the other keys. Use the key for `wire:model`, `wire:key`, and `removeOption`; use the loop position for the label.
- **Rationale**: A row never changes identity, so a value cannot slide into another field. No second property is needed.
- **Alternatives considered**:
  - `array_values` after removal: keys become positions, so the same `wire:key` then points to a different option.
  - A separate list of row IDs: stable, but adds state beyond the two requested properties.
- **Note for the save phase**: `options` may have gaps in its keys; apply `array_values` before saving.

## 4. Enter key

- **Decision**: Use a `<form>`; "Add Option" and "Remove" use `wire:click.prevent` and set no `type` attribute (requested on 2026-12-27).
- **Rationale**: `.prevent` stops the button's default form submission. Pressing Enter in a field clicks the form's first button, "Add Option", which is always present and also prevented, so the page does not reload.
- **Consequence**: Enter adds an option. No entered value is lost.
- **Alternatives considered**:
  - No `<form>` element: Enter would do nothing, but a form is wanted.
  - `type="button"` on the buttons: with no options left, Enter in the title field would submit and reload the page.

## 5. Styling

- **Decision**: Reuse the layout's Tailwind CDN script and shared `.btn`, `label`, and `input` rules.
- **Rationale**: They already produce the look in the reference picture. The spec calls for reusing the existing layout.
- **Alternatives considered**: Move to the Vite and Tailwind 4 pipeline listed in `package.json`. Better for production, but it needs `npm install` and rewriting the styles, which this feature does not require.
- **Limit**: The page needs internet access to be styled.

## 6. Livewire assets

- **Decision**: Keep the existing `@livewireStyles` and `@livewireScripts` directives and load no separate Alpine.
- **Rationale**: Livewire bundles Alpine; loading a second copy causes errors. See [installation](https://livewire.laravel.com/docs/4.x/installation).
