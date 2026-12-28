# Data Model: Poll Option Vote Models

**Feature**: `001-poll-option-vote-models`  
**Date**: 2026-12-27

## Entities

### Poll

A question or prompt that can own many Options.

| Field | Type | Rules |
|-------|------|--------|
| `id` | integer, primary key | Assigned by the store |
| `title` | string | Required. Empty or whitespace-only values are rejected |
| `created_at` | timestamp | Set on create |
| `updated_at` | timestamp | Set on create and update |

**Relationships**:
- Has many Options

**Validation**:
- `title` MUST be present and non-empty after trimming whitespace

### Option

One choice on a Poll.

| Field | Type | Rules |
|-------|------|--------|
| `id` | integer, primary key | Assigned by the store |
| `poll_id` | integer, foreign key to `polls.id` | Required. Must reference an existing Poll. Cascade delete with the Poll |
| `name` | string | Required. Empty or whitespace-only values are rejected |
| `created_at` | timestamp | Set on create |
| `updated_at` | timestamp | Set on create and update |

**Relationships**:
- Belongs to exactly one Poll
- Has many Votes

**Validation**:
- `name` MUST be present and non-empty after trimming whitespace
- `poll_id` MUST reference an existing Poll
- Option names are not required to be unique within a Poll

### Vote

A single recorded choice.

| Field | Type | Rules |
|-------|------|--------|
| `id` | integer, primary key | Assigned by the store |
| `poll_id` | integer, foreign key to `polls.id` | Required. Must reference an existing Poll. Cascade delete with the Poll |
| `option_id` | integer, foreign key to `options.id` | Required. Must reference an existing Option. Cascade delete with the Option |
| `created_at` | timestamp | Set on create |
| `updated_at` | timestamp | Set on create and update |

**Relationships**:
- Belongs to exactly one Option
- Belongs to exactly one Poll
- The Option MUST belong to the same Poll stored on the Vote

**Validation**:
- `option_id` MUST reference an existing Option
- `poll_id` MUST reference an existing Poll
- `poll_id` MUST equal the parent Poll of the chosen Option
- A Vote with no Option, a missing Option, or an Option from a different Poll is rejected
- A Vote does not need a display name or voter identity in this phase

## Relationship diagram

```text
Poll 1 ─── * Option 1 ─── * Vote
  │                         │
  └─────────────────────────┘
         Vote.poll_id
```

## Integrity rules

1. An Option cannot be stored without a valid parent Poll.
2. A Vote cannot be stored without a valid parent Option and parent Poll.
3. A Vote is valid only when `Vote.poll_id` equals `Option.poll_id` for `Vote.option_id`.
4. Deleting a Poll deletes its Options and those Options' Votes.
5. Deleting an Option deletes its Votes.
6. A Poll may exist with zero Options. An Option may exist with zero Votes.
7. The number of Polls and the number of Options per Poll are not fixed by the schema.

## Factories

| Factory | Default state |
|---------|----------------|
| `PollFactory` | Non-empty `title` |
| `OptionFactory` | Non-empty `name` and a parent Poll |
| `VoteFactory` | Parent Option, and `poll_id` copied from that Option's Poll |

Factories MUST produce records that satisfy the validation rules above.

## Seeded demonstration graph

`DatabaseSeeder` MUST create this graph through the factories:

| Record | Count / rule |
|--------|----------------|
| Polls | Exactly 2 |
| Options on Poll 1 | Exactly 2 |
| Options on Poll 2 | Exactly 4 |
| Votes | Exactly 1 Vote for every seeded Option |
| Vote poll link | Each Vote's `poll_id` equals its Option's `poll_id` |

Expected totals after a clean seed: **2 Polls, 6 Options, 6 Votes**.

This seed range does not constrain later Polls or Options.

## State transitions

These records have no workflow states in this phase. A record is either stored or rejected.
