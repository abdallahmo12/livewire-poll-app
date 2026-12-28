# Tasks: Available Polls

**Input**: Design documents from `specs/004-available-polls/`

**Prerequisites**: [plan.md](./plan.md), [spec.md](./spec.md), [research.md](./research.md), [data-model.md](./data-model.md), [contracts/available-polls.md](./contracts/available-polls.md), [quickstart.md](./quickstart.md)

**Tests**: Included, because FR-012 and the project constitution require them. Write each story's tests first and see the new behaviour fail.

**Organization**: Tasks are grouped by user story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependency on an unfinished task)
- **[Story]**: The user story the task belongs to

---

## Phase 1: Setup

**Purpose**: Confirm a clean starting point. No packages or migrations are needed.

- [ ] T001 Run `php artisan test` and confirm the 55 existing tests in `tests/` pass

---

## Phase 2: Foundational

No tasks. The `Poll`, `Option`, and `Vote` models and their tables already exist, and the base `tests/TestCase.php` already refreshes the database.

---

## Phase 3: User Story 1 - Browse Available Polls (Priority: P1) 🎯 MVP

**Goal**: Every stored poll shows below the "Create Poll" form with its title, options, and vote counts.

**Independent Test**: Store two polls with different options and vote counts, open the application, and confirm both appear below the form with the correct titles, options, and counts.

### Tests for User Story 1

- [ ] T002 [US1] Create `tests/Feature/AvailablePollsTest.php` with tests that: the home page shows the "Available Polls" heading after the "Create Poll" form; polls are listed newest first with options in creation order, and each row shows "Vote", the name, and the count in brackets, including (0); polls with the same title and options with the same name are listed separately with their own counts; "No polls available yet" shows only when there are no polls; a poll without options shows its title and "No options available" with no "Vote" button; HTML in a title or option name is shown as text; and loading the list takes the same number of queries for 1 poll as for 20

### Implementation for User Story 1

- [ ] T003 [P] [US1] Create `app/Livewire/AvailablePolls.php` with a `render()` that passes the polls to the view `livewire.available-polls`, following "Displayed data" in `data-model.md`: polls by `id` descending, with their options by `id` ascending and `withCount('votes')`. Do not add public properties (research.md §1–2)
- [ ] T004 [P] [US1] Create `resources/views/livewire/available-polls.blade.php` with the heading, poll blocks, option rows, both empty messages, and `wire:key` values from `contracts/available-polls.md`. Keep the button at its natural size and let long titles and names wrap. The "Vote" button has `type="button"` but no action until T008
- [ ] T005 [US1] In `resources/views/app.blade.php`, add `<livewire:available-polls />` directly after `<livewire:create-poll />` (depends on T003 and T004)

**Checkpoint**: Stored polls are visible on the home page with correct counts. "Vote" does nothing yet.

---

## Phase 4: User Story 2 - Vote on an Option (Priority: P2)

**Goal**: Each press of "Vote" stores one vote and updates that option's count.

**Independent Test**: Press "Vote" beside one option; exactly one vote is stored for that option and poll, its count rises by one, and all other counts stay the same.

### Tests for User Story 2

- [ ] T006 [US2] In `tests/Feature/AvailablePollsTest.php`, add tests that: `vote` stores one vote with the right poll and option and shows the new count; no other count changes, in the same poll or another; repeat votes on the same and on another option are all stored; a newly loaded list shows the same counts; a vote with an unknown option, an unknown poll, or another poll's option stores nothing and shows "This option is no longer available", which is gone after the next valid vote; an option deleted after the list was loaded gives the same message and disappears from the list; and each "Vote" button renders with `wire:click.async="vote({poll id}, {option id})"`

### Implementation for User Story 2

- [ ] T007 [P] [US2] In `app/Livewire/AvailablePolls.php`, add `vote(int $pollId, int $optionId): void`, which creates a `Vote` and relies on the model to enforce "Vote rules" in `data-model.md` for `Vote.poll_id` and `Vote.option_id`. Add a protected `bool $optionUnavailable = false`, set it to `true` when the model throws `ValidationException`, and pass it to the view from `render()` (research.md §3–4)
- [ ] T008 [P] [US2] In `resources/views/livewire/available-polls.blade.php`, add `wire:click.async="vote({{ $poll->id }}, {{ $option->id }})"` to the "Vote" button. Do not use a plain `wire:click` or disable the button, because either would drop quick repeated presses (research.md §5). Below the heading, add the rejection message with `role="alert"` and the `.error` class, kept at the top of the window while scrolling

**Checkpoint**: Visitors can browse and vote. New polls still need a page reload to appear.

---

## Phase 5: User Story 3 - See a New Poll Immediately (Priority: P3)

**Goal**: A poll saved with the form appears in the list without a page reload.

**Independent Test**: Save a valid poll with the form; it appears at the top of the list with every count at 0, without a page reload.

### Tests for User Story 3

- [ ] T009 [US3] In `tests/Feature/AvailablePollsTest.php`, add tests that: `CreatePoll` dispatches `poll-created` after a valid save and still shows "Poll created"; it does not dispatch the event when the form is invalid; and after `poll-created`, an already loaded `AvailablePolls` shows the new poll first with counts of (0), replacing "No polls available yet" when it is the first poll

### Implementation for User Story 3

- [ ] T010 [P] [US3] In `app/Livewire/CreatePoll.php`, dispatch `poll-created` in `createPoll()` after `DB::transaction()` returns, so a failed save never sends it
- [ ] T011 [P] [US3] In `app/Livewire/AvailablePolls.php`, add `#[On('poll-created')]` to the class, which refreshes the component without an extra method (research.md §7)

**Checkpoint**: All three stories work.

---

## Phase 6: Polish

- [ ] T012 Format `app/Livewire/AvailablePolls.php`, `app/Livewire/CreatePoll.php`, and `tests/Feature/AvailablePollsTest.php` with `vendor\bin\pint`
- [ ] T013 Run `php artisan test` and confirm the 55 existing tests and `tests/Feature/AvailablePollsTest.php` pass, with the existing test files unchanged
- [ ] T014 Complete the browser and database checks in `specs/004-available-polls/quickstart.md`, including 5 fast presses of the same "Vote" button counting as exactly 5, typed form values staying after a vote, and no console errors. This adds real polls and votes to the local database, and one check deletes the newest option, so create a test poll first

---

## Dependencies & Execution Order

```text
T001 → US1 (T002 → T003, T004 → T005) → US2 (T006 → T007, T008) → US3 (T009 → T010, T011) → Polish (T012 → T013 → T014)
```

- US1 needs nothing beyond the existing models.
- US2 and US3 each need the list from US1, but not each other.
- Within a story, write the tests first, then the implementation.

## Parallel Examples

These pairs change different files, so they can be done at the same time:

```text
US1: T003 (AvailablePolls.php)  |  T004 (available-polls.blade.php)
US2: T007 (AvailablePolls.php)  |  T008 (available-polls.blade.php)
US3: T010 (CreatePoll.php)      |  T011 (AvailablePolls.php)
```

The test tasks share one file and run one after another.

## Implementation Strategy

### MVP First

Complete T001–T005, then stop and confirm that stored polls appear on the home page with correct counts.

### Incremental Delivery

Add User Story 2 and run the tests, then add User Story 3 and run them again. Finish with the Polish phase.

## Notes

- No models, migrations, routes, or packages change.
- No custom JavaScript.
- Votes are unlimited, all polls show on one page, and the list does not refresh by itself, as decided during clarification.
