# Persistence Contract: Poll Option Vote Models

**Feature**: `001-poll-option-vote-models`  
**Audience**: Developers and operators verifying Phase 1  
**Date**: 2026-12-27

This phase exposes no public HTTP API and no poll UI. The contract is the stored data shape, the write rules, and the seeded verification graph.

## Stores

After migrations, these stores MUST exist:

- `polls`
- `options`
- `votes`

See [data-model.md](../data-model.md) for fields and relationships.

## Write rules

| Action | Success | Rejection |
|--------|---------|-----------|
| Create Poll | Non-empty `title` is stored | Missing, empty, or whitespace-only `title` |
| Create Option | Non-empty `name` and existing `poll_id` are stored | Missing/empty `name`, missing Poll, or unknown Poll |
| Create Vote | Existing `option_id` and matching `poll_id` are stored | Missing Option, unknown Option, missing Poll, or Option that belongs to a different Poll |
| Delete Poll | Poll, its Options, and those Options' Votes are removed | — |
| Delete Option | Option and its Votes are removed | — |

## Seed contract

Running the application seeder on a migrated database MUST produce:

1. Exactly 2 Polls
2. Poll 1 with exactly 2 Options
3. Poll 2 with exactly 4 Options
4. Exactly 1 Vote on every seeded Option
5. Every Vote's Poll equals its Option's Poll

Factories MUST be the source of those seeded records. `DatabaseSeeder` MUST invoke the factories.

## Inspection contract

An operator MUST be able to confirm, in under 1 minute:

- the three stores exist
- the seeded counts above
- every seeded Option belongs to one of the two Polls
- every seeded Vote belongs to one of the seeded Options and to that Option's Poll

## Out of scope

- Poll creation screens
- Option editors
- Voting screens
- Public JSON API
- Custom client JavaScript
