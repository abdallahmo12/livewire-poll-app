# UI Contract: Create Poll Form

**Location**: `GET /` renders `<livewire:create-poll />` inside `resources/views/app.blade.php`.

**Component**: `App\Livewire\CreatePoll`, view `livewire.create-poll`.

## Elements, top to bottom

Elements 2–5 sit inside one `<form>`.

| # | Element | Text | Binding / action | Layout |
|---|---------|------|------------------|--------|
| 1 | Heading | Create Poll | — | Larger than body text |
| 2 | Label | Poll Title (shown uppercase) | `for="title"` | Above the field |
| 3 | Text input, `id="title"` | — | `wire:model="title"` | Full width |
| 4 | Button (first in the form) | Add Option | `wire:click.prevent="addOption"` | Compact, on its own line |
| 5 | Option rows | see below | | Below the button |

## Each option row

`wire:key="option-{key}"`

| Element | Text | Binding / action | Layout |
|---------|------|------------------|--------|
| Label | Option N (shown uppercase), N = loop position | `for="option-{key}"` | Above the field |
| Text input, `id="option-{key}"` | — | `wire:model="options.{key}"` | Fills the row |
| Button | Remove | `wire:click.prevent="removeOption({key})"` | Right of the input, same row |

## Excluded

No save button, `wire:submit` handler, validation messages, or custom JavaScript.
