# Implementation Plan: Available Polls

**Branch**: `004-available-polls` | **Date**: 2026-12-28 | **Spec**: [spec.md](./spec.md)

## Summary

Add an `AvailablePolls` Livewire component below the existing `CreatePoll` component. It lists every poll with its options and vote counts, and its `vote` action stores one vote per press. `CreatePoll` announces each saved poll with an event so the list refreshes without a page reload. The models and tables do not change.

## Technical Context

**Language/Version**: PHP 8.2.12

**Primary Dependencies**: Laravel 12.78.0; Livewire 4.4.13; Tailwind CSS from the CDN script already in the layout. No new packages

**Storage**: Existing `polls`, `options`, and `votes` tables; MySQL locally, in-memory SQLite in tests

**Testing**: PHPUnit 11 with Livewire's test helpers, via `php artisan test`. Baseline on 2026-12-28: 55 tests pass

**Target Platform**: Local Laravel web application on Windows

**Project Type**: Laravel web application

**Performance Goals**: New counts and new polls are visible within 1 second (SC-004). Showing the list takes 2 queries, however many polls there are

**Constraints**: No custom JavaScript or hand-written Alpine. Every press of "Vote" counts, including quick repeated presses. No background refreshing

**Scale/Scope**: One new component class and view, one new test file, one added line each in `CreatePoll` and the layout

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Pre-research | Notes |
|-----------|--------------|-------|
| I. Livewire-Only Interactivity | Pass | Voting and refreshing use Livewire attributes, events, and PHP only |
| II. Poll, Option, and Vote Integrity | Pass | Each vote names its poll and option; the `Vote` model rejects a mismatch |
| III. Approved Technology Stack | Pass | Laravel, Livewire, Tailwind |
| IV. Versioned Feature Delivery | Pass | Phases `001` to `003` are in place and their tests pass |
| V. Simplicity and Automated Tests | Pass | One small component; every scenario that can be automated gets a feature test |

## Project Structure

### Documentation (this feature)

```text
specs/004-available-polls/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── checklists/
│   └── requirements.md
├── contracts/
│   └── available-polls.md
└── tasks.md             # Created later by /speckit-tasks
```

### Source Code (repository root)

```text
app/Livewire/
├── AvailablePolls.php                      # new: list and vote action
└── CreatePoll.php                          # dispatch poll-created after saving

resources/views/
├── app.blade.php                           # add <livewire:available-polls />
└── livewire/
    └── available-polls.blade.php           # new

tests/Feature/
├── AvailablePollsTest.php                  # new
├── CreatePollFormTest.php                  # unchanged; must still pass
└── SavePollTest.php                        # unchanged; must still pass
```

**Structure Decision**: Add a separate class-based component beside `CreatePoll`, as requested. Because the two components are separate, voting cannot affect values typed in the form (FR-010). Models, migrations, and routes do not change.

## Design decisions

1. **Loading the list**: `render()` loads polls newest first by `id`, with their options in `id` order and `withCount('votes')`. The polls are passed to the view, not kept in a public property, so every response shows fresh data.
2. **Voting**: `vote(int $pollId, int $optionId)` creates a `Vote`. The existing `Vote` model already rejects a missing poll, a missing option, or an option from another poll, so the rule is not repeated in the component.
3. **Rejected votes**: `vote()` catches the model's `ValidationException` and sets a protected `$optionUnavailable` flag. As with `$pollCreated` in phase 003, the flag lasts for one response, so the message disappears on the next action.
4. **Quick repeated presses**: use `wire:click.async` on the "Vote" button. With a plain `wire:click`, Livewire merges identical presses that are waiting behind a running request, which would lose votes. The button is not disabled while voting.
5. **Refreshing after a poll is saved**: `createPoll()` dispatches `poll-created` after its transaction succeeds. `AvailablePolls` has a class-level `#[On('poll-created')]` attribute, which refreshes it without an extra method.
6. **Showing counts**: the count follows the option name in brackets, for example "PHP (2)". Without them, an option called "Python" with 3 votes would read as "Python 3".
7. **Layout**: each option row keeps the button at its natural size and lets long names wrap. The rejection message stays at the top of the window while scrolling, so it is visible when voting far down the list.

See [research.md](./research.md) for evidence and alternatives, and [contracts/available-polls.md](./contracts/available-polls.md) for the UI contract.

## Constitution Check (post-design)

| Principle | Post-design | Notes |
|-----------|-------------|-------|
| I. Livewire-Only Interactivity | Pass | Only `wire:` attributes, a Livewire event, and PHP actions |
| II. Poll, Option, and Vote Integrity | Pass | [data-model.md](./data-model.md): the model remains the single place that checks a vote |
| III. Approved Technology Stack | Pass | No new packages |
| IV. Versioned Feature Delivery | Pass | Scope stays inside this feature |
| V. Simplicity and Automated Tests | Pass | No service class, stored counter, paging, or background refreshing |

Post-design gate: **pass**.

## Complexity Tracking

No constitution violations to justify.
