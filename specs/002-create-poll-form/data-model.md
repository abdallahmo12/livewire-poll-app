# Data Model: Create Poll Form

No database tables, models, or migrations change. The only data is the unsaved draft held by the `CreatePoll` component.

## Poll draft

| Property | Type | Initial value | Meaning |
|----------|------|---------------|---------|
| `title` | string | `''` | Poll title as typed |
| `options` | array of strings | `['']` | Option values in display order. Keys identify rows and may have gaps |

## Actions

| Action | Before → After |
|--------|----------------|
| `addOption()` | Appends `''` at the end. Existing keys and values do not change |
| `removeOption(index)` | Deletes that key only. Other keys, values, and order do not change. An unknown key does nothing |

## Rules

- No validation in this phase: empty and duplicate values are allowed.
- Zero options is a valid draft state; there is no maximum.
- The draft is lost on page reload.
- The draft will map to `Poll.title` and `Option.name` when saving is specified.
