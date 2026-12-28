# Quickstart: Poll Option Vote Models

**Feature**: `001-poll-option-vote-models`  
**Date**: 2026-12-27

Use this guide after implementation to prove the data foundation, factories, and seeded graph.

Details of fields and rules live in [data-model.md](./data-model.md). Operator expectations live in [contracts/persistence.md](./contracts/persistence.md).

## Prerequisites

- PHP 8.2+
- Composer dependencies installed
- A working database connection in `.env`
- Application key generated

## Setup

From the repository root:

```powershell
php artisan migrate:fresh --seed
```

Expected result: migrations create `polls`, `options`, and `votes`, then `DatabaseSeeder` writes the demonstration graph through the Poll, Option, and Vote factories.

## Validation scenarios

### 1. Stores exist

Confirm the three tables are present.

```powershell
php artisan db:table polls
php artisan db:table options
php artisan db:table votes
```

Expected: each command reports that the table exists and shows the columns from the data model, including `votes.poll_id` and `votes.option_id`.

### 2. Seeded graph

Inspect the seeded records.

```powershell
php artisan tinker --execute="echo App\Models\Poll::count();"
php artisan tinker --execute="echo App\Models\Option::count();"
php artisan tinker --execute="echo App\Models\Vote::count();"
```

Expected:

- 2 Polls
- 6 Options
- 6 Votes

Then confirm per-Poll shape:

- one Poll has 2 Options
- the other Poll has 4 Options
- every Option has exactly 1 Vote
- every Vote's `poll_id` matches its Option's `poll_id`

### 3. Automated acceptance tests

```powershell
php artisan test
```

Expected: feature tests pass for:

- storing and retrieving a Poll title
- rejecting an empty Poll title or Option name
- attaching Options to a Poll
- recording Votes on an Option
- rejecting a Vote whose Option does not belong to the target Poll
- cascade removal of dependent records
- table existence
- seeded counts and relationships

## Manual rejection checks

These checks prove write rules without a UI:

1. Attempt to create a Poll with a blank title. Expected: rejected, no row stored.
2. Attempt to create an Option with no Poll. Expected: rejected, no row stored.
3. Attempt to create a Vote for an Option while naming a different Poll. Expected: rejected, no row stored.

## Done when

- `migrate:fresh --seed` completes
- the three stores exist
- the seeded graph matches 2 Polls, 2–4 Options each, and 1 Vote per Option
- `php artisan test` passes
