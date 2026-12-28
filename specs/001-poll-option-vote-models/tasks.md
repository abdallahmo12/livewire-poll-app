# Tasks: Poll Option Vote Models

**Input**: Design documents from `/specs/001-poll-option-vote-models/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Included. The feature specification requires user-scenario testing, the constitution requires automated tests for each version, and plan.md specifies PHPUnit feature tests.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story. Stories are sequential because spec FR-008 introduces Poll, then Option, then Vote.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- Laravel application: `app/`, `database/`, `tests/` at repository root
- Paths below follow the structure in `specs/001-poll-option-vote-models/plan.md`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Confirm the existing Laravel project is ready for this persistence increment

- [X] T001 Confirm the Laravel 12 application entry points exist in `composer.json` and `artisan`
- [X] T002 [P] Confirm the local database connection keys exist in `.env` without changing unrelated foundation tables
- [X] T003 [P] Confirm PHPUnit uses SQLite in-memory for tests in `phpunit.xml`
- [X] T004 [P] Confirm the feature-test base class exists in `tests/TestCase.php`

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Shared test harness and confirmation that existing poll-domain files will be completed, not replaced

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [X] T005 Enable `RefreshDatabase` for poll-domain feature tests in `tests/TestCase.php`
- [X] T006 Create the feature test file `tests/Feature/PollOptionVoteModelsTest.php`
- [X] T007 Confirm existing Poll, Option, and Vote models are present in `app/Models/Poll.php`, `app/Models/Option.php`, and `app/Models/Vote.php`
- [X] T008 Confirm existing create-table migrations are present in `database/migrations/2026_12_27_121357_create_polls_table.php`, `database/migrations/2026_12_27_121409_create_options_table.php`, and `database/migrations/2026_12_27_121513_create_votes_table.php`

**Checkpoint**: Foundation ready - user story implementation can now begin in priority order

---

## Phase 3: User Story 1 - Persist a Poll with a Title (Priority: P1) 🎯 MVP

**Goal**: Store and retrieve a Poll with a required title, and return an empty option list when the Poll has no Options yet.

**Independent Test**: Create a poll with a title, retrieve it, and confirm the stored title matches. Confirm a poll cannot be stored without a title. Confirm `options()` returns an empty list for a new poll.

### Tests for User Story 1

> **NOTE: Write these tests FIRST, ensure they FAIL before implementation**

- [X] T009 [US1] Write failing tests in `tests/Feature/PollOptionVoteModelsTest.php` for storing and retrieving `Poll.title` as defined in `data-model.md` `Poll.title`, rejecting missing/empty/whitespace `Poll.title`, and returning an empty `Poll` options list

### Implementation for User Story 1

- [X] T010 [US1] Complete `database/migrations/2026_12_27_121357_create_polls_table.php` so `polls` stores `data-model.md` `Poll.id`, `Poll.title`, `Poll.created_at`, and `Poll.updated_at`
- [X] T011 [US1] Complete `app/Models/Poll.php` with fillable `title`, `HasFactory`, `options()` HasMany, and write-time rejection of invalid `data-model.md` `Poll.title`
- [X] T012 [P] [US1] Create `database/factories/PollFactory.php` that produces a valid non-empty `data-model.md` `Poll.title`
- [X] T013 [US1] Run User Story 1 tests in `tests/Feature/PollOptionVoteModelsTest.php` and confirm they pass

**Checkpoint**: User Story 1 is fully functional and testable independently

---

## Phase 4: User Story 2 - Persist Options that Belong to a Poll (Priority: P2)

**Goal**: Store Options with a required name, each belonging to exactly one existing Poll, and list those Options from the Poll.

**Independent Test**: Create a poll, add two options with names, retrieve the poll's options, and confirm both names appear. Confirm an option cannot be stored without a name or without a parent poll.

### Tests for User Story 2

> **NOTE: Write these tests FIRST, ensure they FAIL before implementation**

- [X] T014 [US2] Write failing tests in `tests/Feature/PollOptionVoteModelsTest.php` for creating Options with valid `data-model.md` `Option.name` and `Option.poll_id`, listing two Options from one Poll, allowing duplicate `Option.name` values, and rejecting missing/empty/whitespace `Option.name` or missing/unknown `Option.poll_id`

### Implementation for User Story 2

- [X] T015 [US2] Complete `database/migrations/2026_12_27_121409_create_options_table.php` so `options` stores `data-model.md` `Option.id`, `Option.poll_id`, `Option.name`, `Option.created_at`, and `Option.updated_at`, with a constrained `Option.poll_id` foreign key and cascade delete
- [X] T016 [US2] Complete `app/Models/Option.php` with fillable `poll_id` and `name`, `HasFactory`, `poll()` BelongsTo, `votes()` HasMany, and write-time rejection of invalid `data-model.md` `Option.name` and `Option.poll_id`
- [X] T017 [US2] Confirm `app/Models/Poll.php` `options()` returns only Options whose `data-model.md` `Option.poll_id` matches that Poll
- [X] T018 [P] [US2] Create `database/factories/OptionFactory.php` that produces a valid `data-model.md` `Option.name` and a parent Poll for `Option.poll_id`
- [X] T019 [US2] Run User Story 2 tests in `tests/Feature/PollOptionVoteModelsTest.php` and confirm they pass

**Checkpoint**: User Stories 1 AND 2 both work independently

---

## Phase 5: User Story 3 - Persist Votes that Belong to an Option (Priority: P3)

**Goal**: Store Votes that belong to exactly one Option and to the Poll that owns that Option. Reject Votes whose Option does not belong to the target Poll.

**Independent Test**: Create a poll and an option, record two votes on that option, retrieve the option's votes, and confirm both votes are present. Confirm a vote cannot be stored without a parent option. Confirm a vote is rejected when the option belongs to a different poll.

### Tests for User Story 3

> **NOTE: Write these tests FIRST, ensure they FAIL before implementation**

- [X] T020 [US3] Write failing tests in `tests/Feature/PollOptionVoteModelsTest.php` for recording Votes with valid `data-model.md` `Vote.option_id` and `Vote.poll_id`, listing two Votes from one Option, resolving the Vote's Poll through its Option, and rejecting a Vote with missing/unknown `Vote.option_id`, missing/unknown `Vote.poll_id`, or an Option that belongs to a different Poll

### Implementation for User Story 3

- [X] T021 [US3] Update `database/migrations/2026_12_27_121513_create_votes_table.php` so `votes` stores `data-model.md` `Vote.id`, `Vote.poll_id`, `Vote.option_id`, `Vote.created_at`, and `Vote.updated_at`, with constrained foreign keys and cascade deletes for `Vote.poll_id` and `Vote.option_id`
- [X] T022 [US3] Complete `app/Models/Vote.php` with fillable `poll_id` and `option_id`, `HasFactory`, `option()` BelongsTo, `poll()` BelongsTo, and write-time rejection unless `data-model.md` `Vote.poll_id` equals the parent Poll of `Vote.option_id`
- [X] T023 [US3] Confirm `app/Models/Option.php` `votes()` returns Votes whose `data-model.md` `Vote.option_id` matches that Option
- [X] T024 [P] [US3] Create `database/factories/VoteFactory.php` that sets `data-model.md` `Vote.option_id` and copies `Vote.poll_id` from that Option's Poll
- [X] T025 [US3] Run User Story 3 tests in `tests/Feature/PollOptionVoteModelsTest.php` and confirm they pass

**Checkpoint**: User Stories 1, 2, AND 3 are independently functional

---

## Phase 6: User Story 4 - Enforce Relationships and Confirm Data Stores Exist (Priority: P4)

**Goal**: Enforce constrained parent links and cascade deletes, confirm `polls`, `options`, and `votes` exist, and seed a verification graph through factories.

**Independent Test**: After the three records and their stores are created in order, inspect the database and confirm the poll, option, and vote stores exist, confirm parent links reject missing or invalid parents, and confirm the seeded graph is 2 Polls, 2 Options on the first Poll, 4 Options on the second Poll, and 1 Vote per Option.

### Tests for User Story 4

> **NOTE: Write these tests FIRST, ensure they FAIL before implementation**

- [X] T026 [US4] Write failing tests in `tests/Feature/PollOptionVoteModelsTest.php` for `Schema::hasTable` existence of `polls`, `options`, and `votes`; constrained rejection of invalid `data-model.md` `Option.poll_id`, `Vote.option_id`, and `Vote.poll_id`; cascade delete of dependent Options and Votes; and the seeded counts from `data-model.md`

### Implementation for User Story 4

- [X] T027 [US4] Confirm constrained parent links and cascade deletes remain in `database/migrations/2026_12_27_121409_create_options_table.php` and `database/migrations/2026_12_27_121513_create_votes_table.php` for `data-model.md` `Option.poll_id`, `Vote.poll_id`, and `Vote.option_id`
- [X] T028 [US4] Update `database/seeders/DatabaseSeeder.php` to create records only through `database/factories/PollFactory.php`, `database/factories/OptionFactory.php`, and `database/factories/VoteFactory.php`: exactly 2 Polls, 2 Options on the first Poll, 4 Options on the second Poll, and 1 Vote per Option with matching `data-model.md` `Vote.poll_id` and `Vote.option_id`
- [X] T029 [US4] Keep `database/seeders/DatabaseSeeder.php` from changing existing foundation user seeding behavior beyond adding the poll-domain factory calls
- [X] T030 [US4] Run `php artisan migrate:fresh --seed` against the database configured in `.env` and confirm `polls`, `options`, and `votes` exist
- [X] T031 [US4] Run User Story 4 tests in `tests/Feature/PollOptionVoteModelsTest.php` and confirm they pass

**Checkpoint**: All user stories are independently functional, stores exist, and the seeded graph matches the persistence contract

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Prove the full Phase 1 increment and keep scope limited to persistence

- [X] T032 Run the full suite in `tests/Feature/PollOptionVoteModelsTest.php` with `php artisan test`
- [X] T033 Execute the validation scenarios in `specs/001-poll-option-vote-models/quickstart.md`, including `php artisan db:table polls`, `php artisan db:table options`, and `php artisan db:table votes`
- [X] T034 Confirm no poll-creation screen, option editor, voting screen, or custom JavaScript was added under `app/`, `resources/`, or `routes/`
- [X] T035 Confirm the schema in `database/migrations/2026_12_27_121357_create_polls_table.php`, `database/migrations/2026_12_27_121409_create_options_table.php`, and `database/migrations/2026_12_27_121513_create_votes_table.php` still allows a dynamic number of Polls and Options

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies - can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion - BLOCKS all user stories
- **User Stories (Phase 3+)**: All depend on Foundational phase completion
  - Stories proceed sequentially: US1 → US2 → US3 → US4 because Option requires Poll and Vote requires Option
- **Polish (Final Phase)**: Depends on all user stories being complete

### User Story Dependencies

- **User Story 1 (P1)**: Can start after Foundational (Phase 2) - No dependencies on other stories
- **User Story 2 (P2)**: Depends on User Story 1 because every Option needs a stored Poll
- **User Story 3 (P3)**: Depends on User Story 2 because every Vote needs a stored Option and that Option's Poll
- **User Story 4 (P4)**: Depends on User Stories 1–3 because table inspection, cascade deletes, and seeding need all three stores

### Within Each User Story

- Tests MUST be written and FAIL before implementation
- Migrations and models before factories
- Factories before seeding
- Core implementation before integration
- Story complete before moving to next priority

### Parallel Opportunities

- Setup tasks T002, T003, and T004 can run in parallel
- After T011, T012 (`PollFactory`) can run in parallel with later US1 verification only after the Poll model exists; T012 is marked [P] because it is a different file from the migration
- After T016, T018 (`OptionFactory`) can run in parallel with T017
- After T022, T024 (`VoteFactory`) can run in parallel with T023
- User stories themselves are sequential, not parallel, because of FR-008 and foreign-key order

---

## Parallel Example: User Story 1

```bash
# Write US1 tests first:
Task: "T009 [US1] Write failing tests in tests/Feature/PollOptionVoteModelsTest.php ..."

# After the Poll model is complete, create the factory:
Task: "T012 [P] [US1] Create database/factories/PollFactory.php ..."
```

## Parallel Example: User Story 2

```bash
# After Option model completion:
Task: "T017 [US2] Confirm app/Models/Poll.php options() ..."
Task: "T018 [P] [US2] Create database/factories/OptionFactory.php ..."
```

## Parallel Example: User Story 3

```bash
# After Vote model completion:
Task: "T023 [US3] Confirm app/Models/Option.php votes() ..."
Task: "T024 [P] [US3] Create database/factories/VoteFactory.php ..."
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL - blocks all stories)
3. Complete Phase 3: User Story 1
4. **STOP and VALIDATE**: Test User Story 1 independently
5. Demo Poll persistence if ready

### Incremental Delivery

1. Complete Setup + Foundational → Foundation ready
2. Add User Story 1 → Test independently → Poll persistence works
3. Add User Story 2 → Test independently → Options belong to Polls
4. Add User Story 3 → Test independently → Votes belong to Options and Polls
5. Add User Story 4 → Seed 2 Polls / 2–4 Options / 1 Vote each → Confirm tables exist
6. Polish → Run quickstart.md and the full test suite

### Sequential Team Strategy

This feature is small and ordered by foreign keys. Prefer one implementer moving US1 → US2 → US3 → US4. Factory tasks marked [P] can be done as soon as the matching model is complete.

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- Verify tests fail before implementing
- Existing Poll, Option, and Vote files must be completed, not skipped
- Seed range of 2–4 Options is demonstration data only; do not add a fixed option-count constraint
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
- Avoid: vague tasks, same file conflicts, and UI work that belongs to later versions
