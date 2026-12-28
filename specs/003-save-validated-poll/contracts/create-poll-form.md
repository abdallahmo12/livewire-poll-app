# UI Contract: Create Poll Form (with saving)

Replaces the [phase 002 contract](../../002-create-poll-form/contracts/create-poll-form.md).

**Location**: `GET /` renders `<livewire:create-poll />`.

**Component**: `App\Livewire\CreatePoll`, view `livewire.create-poll`.

## Elements, top to bottom

There is no `<form>` element. Every button has `type="button"`. Error messages use the existing `.error` style and appear only when there is an error.

| # | Element | Text | Binding / action |
|---|---------|------|------------------|
| 1 | Heading | Create Poll | — |
| 2 | Confirmation, `role="status"` | Poll created | Shown only in the response to a successful save |
| 3 | Label | Poll Title | `for="title"` |
| 4 | Text input, `id="title"` | — | `wire:model.live="title"` |
| 5 | Error | Title message | `@error('title')` |
| 6 | Button | Add Option | `wire:click="addOption"` |
| 7 | Error | Option-count message | `@error('options')` |
| 8 | Option rows | see below | |
| 9 | Button | Create Poll | `wire:click="createPoll"`, `wire:loading.attr="disabled"`, `wire:target="createPoll"` |

## Each option row

`wire:key="option-{key}"`

| Element | Text | Binding / action |
|---------|------|------------------|
| Label | Option N, N = position | `for="option-{key}"` |
| Text input, `id="option-{key}"` | — | `wire:model.live="options.{key}"` |
| Button | Remove | `wire:click="removeOption({key})"` |
| Error, below the input and button | Row message | `@error("options.{key}")` |

## Messages

| Case | Text |
|------|------|
| Title empty | The Poll Title field is required. |
| Title too short / long | The Poll Title field must be at least 3 characters. / must not be greater than 255 characters. |
| Option empty | The Option N field is required. |
| Option too short / long | The Option N field must be at least 3 characters. / must not be greater than 255 characters. |
| No options | At least one option is required. |
| More than 10 options | At most 10 options are allowed. |

## Actions

| Action | Result |
|--------|--------|
| `addOption()` | Adds an empty row, or shows the limit message at 10 rows |
| `removeOption(int $index)` | Removes that row; an unknown index changes nothing |
| `createPoll()` | Validates, stores, and resets, or shows errors and stores nothing |

Pressing Enter in a text field triggers nothing.
