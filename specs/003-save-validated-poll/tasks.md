# Tasks: Save Validated Poll

**Input**: Design documents from `specs/003-save-validated-poll/`

**Prerequisites**: [plan.md](./plan.md), [spec.md](./spec.md), [research.md](./research.md), [data-model.md](./data-model.md), [contracts/create-poll-form.md](./contracts/create-poll-form.md), [quickstart.md](./quickstart.md)

**Tests**: Included, because FR-014 and the project constitution require them. Write each story's tests first and see the new behaviour fail.

**Organization**: Tasks are grouped by user story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependency on an unfinished task)
- **[Story]**: The user story the task belongs to

---

## Phase 1: Setup

**Purpose**: Confirm a clean starting point. No packages or migrations are needed.

- [ ] T001 Run `php artisan test` and confirm the 31 existing tests in `tests/` pass

---

## Phase 2: Foundational

**Purpose**: The validation rules that saving, blocking, and live checks all share

- [ ] T002 In `app/Livewire/CreatePoll.php`, add a protected `rules()` method with the rules defined in `data-model.md` for `Poll draft.title`, `Poll draft.options`, and `Poll draft.options.*`, and override `prepareForValidation($attributes)` to trim the title and each option, leaving non-string values unchanged (research.md §1–2)

**Checkpoint**: Existing tests still pass; the form behaves as before.

---

## Phase 3: User Story 1 - Save a Poll with Its Options (Priority: P1) 🎯 MVP

**Goal**: "Create Poll" stores the poll and all its options together, then clears the form and confirms.

**Independent Test**: Enter a valid title and three valid options and press "Create Poll"; exactly one poll and its three options are stored, in order.

### Tests for User Story 1

- [ ] T003 [US1] Create `tests/Feature/SavePollTest.php` using `RefreshDatabase`, with tests that `createPoll`: stores one poll and its options in display order with values trimmed; stores only the remaining options after a middle one is removed; stores duplicate options as separate records; resets `title` to `''` and `options` to `['']`, has no errors, and shows "Poll created", which is gone after the next change; and leaves no poll and no options, with the entered values kept, when storing the second option throws. Also test that the view has no `<form` element

### Implementation for User Story 1

- [ ] T004 [P] [US1] In `app/Livewire/CreatePoll.php`, add `createPoll()`: call `validate()`, then inside `DB::transaction()` create the `Poll` and its options through `options()->createMany()`, following "Mapping to stored records" in `data-model.md` for `polls.title`, `options.name`, and `options.poll_id`; then reset both properties. Add a protected `bool $pollCreated = false`, set it to `true` after saving, and pass it to the view from `render()`
- [ ] T005 [P] [US1] In `resources/views/livewire/create-poll.blade.php`, per `contracts/create-poll-form.md`: replace `<form>` with `<div>`; give every button `type="button"` and change `wire:click.prevent` to `wire:click`; add the "Poll created" message with `role="status"` below the heading; and add the "Create Poll" button below the options with `wire:click="createPoll"`, `wire:loading.attr="disabled"`, and `wire:target="createPoll"`

**Checkpoint**: Valid polls are saved. Invalid ones are already blocked, but without visible messages until User Story 2.

---

## Phase 4: User Story 2 - Block Invalid Polls (Priority: P2)

**Goal**: The visitor sees what is wrong beside each affected field, and nothing invalid is stored.

**Independent Test**: Press "Create Poll" on the untouched form; errors appear under the title and "Option 1", and nothing is stored.

### Tests for User Story 2

- [ ] T006 [US2] In `tests/Feature/SavePollTest.php`, add tests that: the untouched form shows both "required" messages; each case in the Messages table of `contracts/create-poll-form.md` shows its exact text, stores no poll or option, and keeps the entered values; only the invalid row gets a message, numbered by position even when the array keys have gaps; title and option lengths of 2 and 256 fail while 3 and 255 are stored; 0 and 11 options fail while 1 and 10 are stored; and `addOption` at 10 rows adds nothing and shows the limit message, which clears after a removal. The "stores nothing" checks may already pass because of T004; the message and limit checks must fail first

### Implementation for User Story 2

- [ ] T007 [P] [US2] In `app/Livewire/CreatePoll.php`, add `messages()` with the two option-count messages (`options.required`, `options.max`) and `validationAttributes()` naming `title` "Poll Title" and each option key "Option N" by its current position
- [ ] T008 [US2] In `app/Livewire/CreatePoll.php`, change `addOption()` to run `validateOnly('options', dataOverrides: ...)` on the list with the new row before adding it, without re-indexing keys, and make `removeOption()` finish with `validateOnly('options')`, following "State changes" in `data-model.md` for `Poll draft.options` (depends on T007)
- [ ] T009 [P] [US2] In `resources/views/livewire/create-poll.blade.php`, add `@error` blocks with the `.error` class for `title` (below its input), `options` (below "Add Option"), and `options.{key}` (below each row's input and button)

**Checkpoint**: Every invalid submission is explained and stores nothing.

---

## Phase 5: User Story 3 - See Errors While Typing (Priority: P3)

**Goal**: Each field is checked as the visitor types.

**Independent Test**: Type "ab" in the title and a "too short" message appears; type a third character and it disappears.

### Tests for User Story 3

- [ ] T010 [US3] In `tests/Feature/SavePollTest.php`, add tests, without calling `createPoll`, that: setting `title` to "ab" shows its message and "abc" clears it; an invalid option shows a message on that row only; checking the title leaves untouched options without errors; removing a different row keeps the message on its own row with the new option number; removing the invalid row removes its message; and the inputs render with `wire:model.live`

### Implementation for User Story 3

- [ ] T011 [P] [US3] In `app/Livewire/CreatePoll.php`, add `updated(string $property)` calling `validateOnly($property)`. In `removeOption()`, before the final option-count check, clear the removed row's error and re-check each remaining row that already has an error, catching `ValidationException` and storing its errors so every such row is refreshed (research.md §4)
- [ ] T012 [P] [US3] In `resources/views/livewire/create-poll.blade.php`, change the title and option inputs from `wire:model` to `wire:model.live`

**Checkpoint**: All three stories work.

---

## Phase 6: Polish

- [ ] T013 Format `app/Livewire/CreatePoll.php` and `tests/Feature/SavePollTest.php` with `vendor\bin\pint`
- [ ] T014 Run `php artisan test` and confirm the 31 existing tests and `tests/Feature/SavePollTest.php` pass, with `tests/Feature/CreatePollFormTest.php` unchanged
- [ ] T015 Complete the browser and database checks in `specs/003-save-validated-poll/quickstart.md`, including Enter in each field, a double click on "Create Poll", and no console errors. This adds a real poll to the local database

---

## Dependencies & Execution Order

```text
T001 → T002 → US1 (T003 → T004, T005) → US2 (T006 → T007 → T008; T009) → US3 (T010 → T011, T012) → Polish (T013 → T014 → T015)
```

- US1 needs only the shared rules from T002.
- US2 needs the `createPoll` action from US1.
- US3 needs the messages and error blocks from US2 to be visible.
- Within a story, write the tests first, then the implementation.

## Parallel Examples

The component and the view are different files, so these can be done at the same time:

```text
US1: T004 (CreatePoll.php)         |  T005 (create-poll.blade.php)
US2: T007 → T008 (CreatePoll.php)  |  T009 (create-poll.blade.php)
US3: T011 (CreatePoll.php)         |  T012 (create-poll.blade.php)
```

The test tasks share one file and run one after another.

## Implementation Strategy

### MVP First

Complete T001–T005, then stop and confirm that a valid poll reaches both tables.

### Incremental Delivery

Add User Story 2 and run the tests, then add User Story 3 and run them again. Finish with the Polish phase.

## Notes

- No models, migrations, routes, layout, or packages change.
- No custom JavaScript.
- Keep the three requested rule strings exactly as written.
