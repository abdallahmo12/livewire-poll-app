# Data Model: Available Polls

No migrations or model changes. Stored records come from [phase 001](../001-poll-option-vote-models/data-model.md).

## Stored records used

| Record | Fields used | Relationship |
|--------|-------------|--------------|
| Poll | `id`, `title` | Has many options |
| Option | `id`, `poll_id`, `name` | Belongs to one poll; has many votes |
| Vote | `poll_id`, `option_id` | Belongs to one option and to the poll that owns it |

## Displayed data (not stored)

| Value | Source |
|-------|--------|
| Poll order | `polls.id`, highest first |
| Option order | `options.id`, lowest first |
| Vote count | `votes_count`: the number of `votes` rows for the option |

## Component state

`AvailablePolls` has no public properties. `optionUnavailable` is a protected flag, `false` by default, that lasts for one response only.

## Vote rules

Enforced by the existing `Vote` model:

- The poll must exist.
- The option must exist.
- The option must belong to that poll.

There is no limit on repeat votes, and voters are not recorded.

## State changes

| Event | Stored | Displayed |
|-------|--------|-----------|
| Vote, valid | One `votes` row | The list refreshes; the option's count includes the new vote |
| Vote, rejected | Nothing | The list refreshes; `optionUnavailable` is `true` for that response |
| Poll created with the form | Handled by phase 003 | The list refreshes; the new poll is at the top with counts of 0 |
| Form save fails or is invalid | Nothing | The list does not change |
| Page idle | Nothing | The list does not change |
