# Research: Available Polls

Findings come from the installed Livewire 4.4.13 source and a temporary test component, run on 2026-12-28 and then deleted. Items marked *browser* come from reading the source only and need the manual checks in [quickstart.md](./quickstart.md).

## 1. Loading polls, options, and counts

- **Decision**: Load polls with their options and `withCount('votes')` in `render()`, and pass them to the view.
- **Rationale**: Tested: 2 queries with 1 poll and with 21 polls. Counts always come from the stored votes.
- **Alternatives considered**: `$option->votes->count()` in the view, which loads every vote; a stored counter column, which changes the tables and can drift from the real votes; a public property, which sends the poll data back and forth with every request.

## 2. Order

- **Decision**: Polls by `id` descending, options by `id` ascending.
- **Rationale**: Records created in the same second share a `created_at` value, so their order would not be reliable. Phase 003 already uses `options.id` as the display order.
- **Alternatives considered**: `latest()` on `created_at`, for the reason above.

## 3. Checking a vote

- **Decision**: Send both the poll and option ids, create the `Vote`, and let the model check them.
- **Rationale**: The model already enforces the rule in FR-008. Tested: a mismatched poll and an unknown option both store nothing and show the message.
- **Alternatives considered**: Sending only the option id and looking up its poll, which would leave no stated poll to check against; repeating the check in the component.
- **Known limit**: If an option is deleted between the check and the insert, the database's foreign key rejects the vote and Livewire's standard error screen appears. Nothing is stored.

## 4. Message for a rejected vote

- **Decision**: A protected flag passed to the view.
- **Rationale**: Livewire does not keep protected properties between requests. Tested: the message shows after a rejected vote and is gone after the next successful one.
- **Alternatives considered**: `addError()`, which Livewire keeps between requests, so it would need clearing on every vote and refresh.

## 5. Quick repeated presses (*browser*)

- **Decision**: `wire:click.async="vote(...)"`.
- **Rationale**: In Livewire's client code, presses made during a running request wait for it to finish and are then sent together. Calls with the same method and parameters are merged into one, so three quick presses would store two votes. Async calls skip both the waiting and the merging, so each press is sent as its own request.
- **Alternatives considered**: Plain `wire:click`, which loses votes and breaks FR-007; disabling the button while voting, which ignores presses and can take keyboard focus away from the button.
- **Known limit**: Async requests can finish out of order on a server that handles several at once. The count may then briefly show an older number until the next refresh. No vote is lost.

## 6. Votes from several visitors at once

- **Decision**: Store each vote as its own row and count the rows.
- **Rationale**: Inserts do not overwrite each other, so no vote is lost. This is the existing data design.
- **Alternatives considered**: Reading a total, adding one, and saving it, which can lose votes.

## 7. Showing a new poll

- **Decision**: `CreatePoll` dispatches `poll-created` after the transaction; `AvailablePolls` listens with `#[On('poll-created')]` on the class.
- **Rationale**: On a class, the attribute runs Livewire's built-in `$refresh`. Tested: the event replaces the "No polls available yet" message with the new poll. Only the list refreshes, so the form keeps its "Poll created" message. A failed save or invalid form never reaches the dispatch.
- **Alternatives considered**: Nesting the list inside `CreatePoll`, which ties the two together and does not refresh the child by default; `wire:poll`, which was rejected during clarification.

## 8. Effect on existing tests

- **Decision**: No changes to existing test files.
- **Rationale**: The home page will now read the database, and two existing tests load it. The base `TestCase` already uses `RefreshDatabase`, so the tables exist in every feature test.
- **Alternatives considered**: None needed.
