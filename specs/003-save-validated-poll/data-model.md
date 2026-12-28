# Data Model: Save Validated Poll

No migrations or model changes. Stored records come from [phase 001](../001-poll-option-vote-models/data-model.md).

## Poll draft (component state, not stored)

| Field | Type | Initial value | Rules |
|-------|------|---------------|-------|
| `title` | string | `''` | `required\|min:3\|max:255` |
| `options` | array of strings, keyed by row | `['']` | `required\|array\|min:1\|max:10` |
| `options.*` | string | `''` | `required\|min:3\|max:255` |

- Rules apply to trimmed values. Duplicate options are allowed.
- Row keys can have gaps after a removal. Labels and messages use the row's position, not its key.

`pollCreated` is a protected flag, `false` by default, that lasts for one response only.

## Mapping to stored records

| Draft | Stored as |
|-------|-----------|
| Trimmed `title` | `polls.title` |
| Each trimmed option, in display order | One `options` row: `options.name`, with `options.poll_id` set to the new poll |

Row keys are not stored. Display order is the order in which the option records are created, so it follows `options.id`.

## State changes

| Event | Result |
|-------|--------|
| Type in a field | The value is updated and that field is checked |
| Add option, fewer than 10 rows | An empty row is added; any option-count message clears |
| Add option, 10 rows | No row is added; the "at most 10" message shows |
| Remove option | The row and its error are removed; remaining row errors are renumbered; the option count is checked |
| Create poll, invalid | Nothing is stored; all errors show; values are kept |
| Create poll, valid | One poll and its options are stored; the draft resets; `pollCreated` is `true` for that response |
| Create poll, storage failure | Everything is rolled back; values are kept |
