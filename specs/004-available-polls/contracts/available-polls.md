# UI Contract: Available Polls

**Location**: `GET /` renders `<livewire:available-polls />` directly after `<livewire:create-poll />`.

**Component**: `App\Livewire\AvailablePolls`, view `livewire.available-polls`.

## Elements, top to bottom

| # | Element | Text | Shown |
|---|---------|------|-------|
| 1 | Heading | Available Polls | Always |
| 2 | Message, `role="alert"`, `.error` style | This option is no longer available | Only in the response to a rejected vote; stays at the top of the window while scrolling |
| 3 | Poll blocks | see below | One for each poll, newest first |
| 4 | Message | No polls available yet | Only when there are no polls |

## Each poll block

`wire:key="poll-{poll id}"`

| Element | Text |
|---------|------|
| Heading | The poll title |
| Option rows | One for each option, in creation order |
| Message | No options available (only when the poll has no options) |

## Each option row, left to right

`wire:key="option-{option id}"`

| Element | Text | Binding / action |
|---------|------|------------------|
| Button, `type="button"`, `.btn` style | Vote | `wire:click.async="vote({poll id}, {option id})"` |
| Option name | The name, wrapping if long | — |
| Vote count | The number in brackets, for example (2) or (0) | — |

Titles and names are escaped, so any HTML in them is shown as plain text.

## Actions

| Action | Result |
|--------|--------|
| `vote(int $pollId, int $optionId)` | Stores one vote, or stores nothing and shows the "no longer available" message. The list refreshes either way |

## Events

| Event | Sent by | Parameters | Result |
|-------|---------|------------|--------|
| `poll-created` | `CreatePoll::createPoll()`, only after the poll is stored | None | `AvailablePolls` refreshes |

The [phase 003 contract](../../003-save-validated-poll/contracts/create-poll-form.md) still applies to the form. The event is the only addition.
