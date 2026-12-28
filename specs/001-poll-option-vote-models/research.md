# Research: Poll Option Vote Models

**Feature**: `001-poll-option-vote-models`  
**Date**: 2026-12-27

## 1. Existing poll-domain files

**Decision**: Reuse and complete the Poll, Option, and Vote models and migrations that already exist. Do not recreate them from scratch.

**Rationale**: The repository already contains `app/Models/Poll.php`, `Option.php`, `Vote.php` and matching create-table migrations. The spec requires partial files to be brought into compliance.

**Alternatives considered**:
- Delete and regenerate all three models: rejected because it discards working relationship methods and migrations.
- Leave the current files unchanged: rejected because Vote does not yet store `poll_id`, models lack factories, and no seed verification exists.

## 2. Vote must reference both Poll and Option

**Decision**: Store `poll_id` and `option_id` on every Vote. Reject a Vote when the chosen Option does not belong to that Poll.

**Rationale**: Constitution Principle II requires a Vote to reference both the Poll and an Option that belongs to that same Poll. Spec FR-007 also requires rejecting a Vote whose Option does not belong to the target Poll. The current Vote model only stores `option_id`.

**Alternatives considered**:
- Resolve the poll only through `option.poll_id`: rejected because it does not satisfy the constitution's dual-reference rule.
- Add `poll_id` without a same-poll check: rejected because a Vote could then point at a Poll and an Option from a different Poll.

## 3. Required fields and whitespace

**Decision**: Keep `title` and `name` as required string columns. Treat missing, empty, and whitespace-only values as invalid at write time.

**Rationale**: Spec acceptance scenarios reject empty titles and names. Edge cases treat whitespace-only values as empty. Database `NOT NULL` alone does not reject blank strings.

**Alternatives considered**:
- Rely only on database `NOT NULL`: rejected because empty strings would still be stored.
- Add unique indexes on option names: rejected because the spec allows duplicate option names in this phase.

## 4. Cascade deletes

**Decision**: Keep constrained foreign keys with cascade-on-delete from Option to Poll and from Vote to Option. Also cascade Vote deletes when its Poll is removed.

**Rationale**: Spec FR-011 and User Story 4 require dependent Options and Votes to disappear with their parent, leaving zero orphans.

**Alternatives considered**:
- Restrict deletes: rejected because it would leave the operator unable to remove a Poll without manual cleanup.
- Soft deletes: rejected as unused complexity for this phase.

## 5. Factories and seeded verification data

**Decision**: Add `PollFactory`, `OptionFactory`, and `VoteFactory`. Seed from `DatabaseSeeder`:
- exactly 2 Polls
- each Poll has between 2 and 4 Options, inclusive
- each Option has exactly 1 Vote
- each Vote stores the Option's Poll as `poll_id`

Use deterministic option counts so verification is repeatable: first Poll gets 2 Options, second Poll gets 4 Options.

**Rationale**: Planning input requires factories, `DatabaseSeeder`, and a seeded graph that can be inspected after migrate/seed. Deterministic counts still satisfy "at least 2 and at most 4" and make the expected totals stable: 2 polls, 6 options, 6 votes.

**Alternatives considered**:
- Random option counts in `[2, 4]` on every seed: rejected because verification totals would change between runs.
- Hard-code inserts without factories: rejected because the planning input requires factories first, then seeding.
- Seed only one Poll: rejected because the requested verification uses 2 Polls.

## 6. Schema remains open-ended

**Decision**: The 2–4 option seed range is demonstration data only. The schema and models continue to allow any number of Polls and any number of Options per Poll.

**Rationale**: Spec FR-012 and Constitution Principle II forbid a fixed option count.

**Alternatives considered**:
- Add a database check that a Poll may have only 2–4 Options: rejected because it would lock the product to the seed sample.

## 7. Testing approach

**Decision**: Cover this phase with PHPUnit feature tests against SQLite in-memory, as already configured in `phpunit.xml`. Tests create records through models and factories, assert validation and relationship rules, assert cascade deletes, and assert the seeded graph.

**Rationale**: Constitution Principle V requires automated tests for the version's acceptance scenarios. This phase has no poll UI (`FR-014`), so Livewire browser tests belong to later versions.

**Alternatives considered**:
- Manual Tinker checks only: rejected because the constitution requires automated tests.
- Livewire UI tests in this phase: rejected because poll, option, and vote screens are out of scope.

## 8. Operator confirmation of tables

**Decision**: After migrations, confirm that `polls`, `options`, and `votes` exist using Laravel schema inspection (`Schema::hasTable` in tests, and `php artisan db:table` or equivalent during manual verification).

**Rationale**: Spec FR-013 and SC-005 require a fast existence check after the three stores are created.

**Alternatives considered**:
- Rely on migration success output alone: rejected because the operator still needs an explicit table-existence confirmation.

## 9. Livewire and UI

**Decision**: Do not add Livewire components, Blade poll screens, or custom JavaScript in this phase.

**Rationale**: Spec FR-014 keeps this increment as a data foundation. Constitution Principle I still applies to later UI work.

**Alternatives considered**:
- Add a temporary poll list page: rejected as out of scope for Phase 1.
