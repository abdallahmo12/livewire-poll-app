# Tasks: Create Poll Form

**Input**: Design documents from `specs/002-create-poll-form/`

**Prerequisites**: [plan.md](./plan.md), [spec.md](./spec.md), [research.md](./research.md), [data-model.md](./data-model.md), [contracts/create-poll-form.md](./contracts/create-poll-form.md), [quickstart.md](./quickstart.md)

**Tests**: Included, because the project constitution requires automated tests for every acceptance scenario. Write each story's tests first and see them fail.

**Organization**: Tasks are grouped by user story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependency on an unfinished task)
- **[Story]**: The user story the task belongs to

---

## Phase 1: Setup

**Purpose**: Install Livewire and create the component files

- [X] T001 Install Livewire with `composer require livewire/livewire:^4.4`, updating `composer.json` and `composer.lock`
- [X] T002 Run `php artisan make:livewire CreatePoll --class` to create `app/Livewire/CreatePoll.php` and `resources/views/livewire/create-poll.blade.php`

---

## Phase 2: Foundational

**Purpose**: Put the component on the home page. All stories depend on this.

- [X] T003 In `resources/views/app.blade.php`, replace the placeholder `<h1>` with `<livewire:create-poll />`, keeping the Tailwind styles, `@livewireStyles`, and `@livewireScripts`

**Checkpoint**: The home page loads with the empty component.

---

## Phase 3: User Story 1 - Open the Form and Enter a Title (Priority: P1) 🎯 MVP

**Goal**: The visitor sees the "Create Poll" form with one empty option and can type a title.

**Independent Test**: Open `/`; the heading, title field, "Add Option" button, and one "Option 1" row with "Remove" appear in that order, and a typed title is kept.

### Tests for User Story 1

- [X] T004 [US1] Create `tests/Feature/CreatePollFormTest.php` with tests that `GET /` includes the `CreatePoll` component, `title` starts as `''`, `options` starts as `['']`, the texts "Create Poll", "Poll Title", "Add Option", "Option 1", "Remove" render in order, and a set title is kept

### Implementation for User Story 1

- [X] T005 [P] [US1] In `app/Livewire/CreatePoll.php`, add the public properties defined in `data-model.md` (`Poll draft.title` and `Poll draft.options`) and keep `render()` returning the `livewire.create-poll` view
- [X] T006 [P] [US1] Build `resources/views/livewire/create-poll.blade.php` per `contracts/create-poll-form.md`: single root element, "Create Poll" heading, then a `<form>` holding the title label and input, the "Add Option" button, and a loop of option rows (`wire:key="option-{{ $index }}"`, label number from `$loop->iteration`, input and "Remove" button on one flex row). Give both buttons `type="button"` until their actions are wired in T009 and T012

**Checkpoint**: The form matches the reference picture and accepts a title.

---

## Phase 4: User Story 2 - Add Options (Priority: P2)

**Goal**: "Add Option" appends an empty option without reloading the page.

**Independent Test**: Press "Add Option" twice and type three different values; three numbered rows keep their own values.

### Tests for User Story 2

- [X] T007 [US2] In `tests/Feature/CreatePollFormTest.php`, add tests that `addOption` appends one empty string, keeps the title and earlier values, and renders "Option 2" after "Option 1"

### Implementation for User Story 2

- [X] T008 [P] [US2] Add `addOption()` to `app/Livewire/CreatePoll.php`, following the `addOption` action in `data-model.md` for `Poll draft.options`
- [X] T009 [P] [US2] In `resources/views/livewire/create-poll.blade.php`, give the "Add Option" button `wire:click.prevent="addOption"` and remove its `type="button"`, so it is the form's first submit button and Enter does not reload the page

**Checkpoint**: Options can be added; User Story 1 still works.

---

## Phase 5: User Story 3 - Remove Options (Priority: P3)

**Goal**: "Remove" deletes only its own row and the labels renumber.

**Independent Test**: With "First", "Second", "Third", remove "Second"; "First" and "Third" remain as Option 1 and Option 2.

### Tests for User Story 3

- [X] T010 [US3] In `tests/Feature/CreatePollFormTest.php`, add tests for: removing the middle option leaves `[0 => 'First', 2 => 'Third']` labelled 1 and 2; removing the only option leaves no rows while the title and "Add Option" remain; `addOption` afterwards shows "Option 1"; an unknown key changes nothing

### Implementation for User Story 3

- [X] T011 [P] [US3] Add `removeOption(int $index)` to `app/Livewire/CreatePoll.php`, following the `removeOption` action in `data-model.md` for `Poll draft.options` (unset the key, do not re-index)
- [X] T012 [P] [US3] In `resources/views/livewire/create-poll.blade.php`, give each "Remove" button `wire:click.prevent="removeOption({{ $index }})"` and remove its `type="button"`

**Checkpoint**: All three stories work.

---

## Phase 6: Polish

- [X] T013 Format `app/Livewire/CreatePoll.php` and `tests/Feature/CreatePollFormTest.php` with `vendor\bin\pint`
- [X] T014 Run `php artisan test` and confirm the existing 24 tests and `tests/Feature/CreatePollFormTest.php` pass
- [X] T015 Complete the browser check in `specs/002-create-poll-form/quickstart.md`, comparing the page with the reference picture and confirming no console errors

---

## Dependencies & Execution Order

```text
Setup (T001 → T002) → Foundational (T003) → US1 (T004–T006) → US2 (T007–T009) → US3 (T010–T012) → Polish (T013–T015)
```

- US2 and US3 need the view and properties from US1.
- US3 does not strictly need US2, but its "add after removing all" test calls `addOption`, and "Add Option" must be wired so Enter stays safe. Do US2 first.
- Within a story, write the test first, then the implementation.

## Parallel Examples

Each story's component change and view change are in different files:

```text
US1: T005 (CreatePoll.php)  |  T006 (create-poll.blade.php)
US2: T008 (CreatePoll.php)  |  T009 (create-poll.blade.php)
US3: T011 (CreatePoll.php)  |  T012 (create-poll.blade.php)
```

The test tasks share one file and run one after another.

## Implementation Strategy

### MVP First

Complete T001–T006, then stop and check the page against the picture.

### Incremental Delivery

Add User Story 2, run the tests, then add User Story 3 and run them again. Finish with the Polish phase.

## Notes

- No models, migrations, or routes change.
- No custom JavaScript and no save button in this phase.
