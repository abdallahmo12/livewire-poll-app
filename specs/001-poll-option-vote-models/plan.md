# Implementation Plan: Poll Option Vote Models

**Branch**: `001-poll-option-vote-models` | **Date**: 2026-12-27 | **Spec**: [spec.md](./spec.md)

**Planning input**: Create the Poll, Option, and Vote models from the spec. Verify the foundation by seeding 2 Polls, each with at least 2 and at most 4 Options, and 1 Vote for every Option. Create a factory for each model, then seed those factories from `DatabaseSeeder`.

## Summary

Phase 1 delivers the poll data foundation: Eloquent models, migrations, constrained relationships, factories, and a seeded verification graph. Existing Poll, Option, and Vote files are completed rather than replaced. Votes store both `poll_id` and `option_id`, and a Vote is accepted only when the Option belongs to that Poll. `DatabaseSeeder` uses the factories to create 2 Polls, 2 Options on the first Poll, 4 Options on the second Poll, and 1 Vote on every Option. No poll UI is included in this phase.

## Technical Context

**Language/Version**: PHP 8.2+

**Primary Dependencies**: Laravel 12, Eloquent ORM, Laravel migrations, Laravel factories and seeders

**Storage**: MySQL for local development (`livewire-poll`); SQLite in-memory for automated tests

**Testing**: PHPUnit 11 via `php artisan test`

**Target Platform**: Local Laravel web application on Windows

**Project Type**: Laravel web application; this phase is persistence only

**Performance Goals**: Operator can confirm table existence in under 1 minute after setup (SC-005)

**Constraints**: No poll, option, or vote screens in this phase. No custom JavaScript. Schema must keep Poll and Option counts dynamic. Seed sample uses 2–4 Options per Poll only as demonstration data.

**Scale/Scope**: Three models, three migrations, three factories, one seeder update, and feature tests for persistence, integrity, cascade deletes, and seeded counts

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Pre-research | Notes |
|-----------|--------------|--------|
| I. Livewire-Only Interactivity | Pass | This phase adds no UI and no custom JavaScript |
| II. Poll, Option, and Vote Integrity | Pass with required design change | Current Vote rows store only `option_id`. Design adds `poll_id` and a same-poll check |
| III. Approved Technology Stack | Pass | Laravel owns persistence, validation, factories, and seeders |
| IV. Versioned Feature Delivery | Pass | This plan covers only `001-poll-option-vote-models` |
| V. Simplicity and Automated Tests | Pass | Smallest persistence design plus PHPUnit coverage of acceptance scenarios. Livewire UI tests wait for later screen versions |

No unjustified violations.

## Project Structure

### Documentation (this feature)

```text
specs/001-poll-option-vote-models/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
│   └── persistence.md
└── tasks.md             # Created later by /speckit-tasks
```

### Source Code (repository root)

```text
app/Models/
├── Poll.php
├── Option.php
└── Vote.php

database/migrations/
├── *_create_polls_table.php
├── *_create_options_table.php
└── *_create_votes_table.php

database/factories/
├── PollFactory.php
├── OptionFactory.php
└── VoteFactory.php

database/seeders/
└── DatabaseSeeder.php

tests/Feature/
└── PollOptionVoteModelsTest.php
```

**Structure Decision**: Use the existing Laravel application layout. Models stay in `app/Models`, schema changes stay in `database/migrations`, factories stay in `database/factories`, and demonstration data is written from `database/seeders/DatabaseSeeder.php`. Feature tests live under `tests/Feature`.

## Design decisions

1. Complete the existing models and migrations in Poll → Option → Vote order.
2. Add `HasFactory` to Poll, Option, and Vote.
3. Add `poll_id` to Vote, with a constrained foreign key and cascade delete.
4. Reject a Vote when `poll_id` does not match the Option's Poll.
5. Reject empty or whitespace-only Poll titles and Option names.
6. Create `PollFactory`, `OptionFactory`, and `VoteFactory`.
7. Update `DatabaseSeeder` to seed 2 Polls, 2 Options on the first, 4 Options on the second, and 1 Vote per Option.
8. Keep the schema open-ended so later versions can add any number of Polls and Options.
9. Prove the phase with feature tests and the [quickstart.md](./quickstart.md) checks.

## Constitution Check (post-design)

| Principle | Post-design | Notes |
|-----------|-------------|--------|
| I. Livewire-Only Interactivity | Pass | Design artifacts add no client-side feature code |
| II. Poll, Option, and Vote Integrity | Pass | [data-model.md](./data-model.md) stores Vote `poll_id` and `option_id` and requires the Option to belong to that Poll |
| III. Approved Technology Stack | Pass | Design uses Laravel models, migrations, factories, seeders, and PHPUnit |
| IV. Versioned Feature Delivery | Pass | Scope stays inside this feature directory |
| V. Simplicity and Automated Tests | Pass | Seed data is fixed and small. Tests cover the persistence scenarios. No speculative UI |

Post-design gate: **pass**.

## Complexity Tracking

No constitution violations to justify.
