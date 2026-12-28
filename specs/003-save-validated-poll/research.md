# Research: Save Validated Poll

Findings come from the installed Livewire 4.4.13 source and a temporary test component, run on 2026-12-28 and then deleted. Items marked *browser* come from reading the source only and need the manual checks in [quickstart.md](./quickstart.md).

## 1. Where the rules live

- **Decision**: A `rules()` method with the three requested strings.
- **Rationale**: `validate()` and `validateOnly()` both read it, so live checks and saving cannot disagree.
- **Alternatives considered**: `#[Validate]` attributes, which split the option rules from the row naming that has to be computed; a form object, which is unnecessary for two properties.

## 2. Spaces around values

- **Decision**: Trim in `prepareForValidation()`.
- **Rationale**: Livewire turns off Laravel's `TrimStrings` middleware for its requests. Without trimming, "  a" would pass `min:3` and the model would then store "a". Tested: "  ab  " fails, and " Ruby " is stored as "Ruby".
- **Alternatives considered**: Trimming the properties while typing, which would remove a space the visitor has just typed between two words.

## 3. Live checks

- **Decision**: `wire:model.live` and `updated()` with `validateOnly()`.
- **Rationale**: `validateOnly()` replaces the edited field's messages and keeps the others. Livewire waits 150 ms after typing by default, which fits SC-003.
- **Alternatives considered**: `wire:model.blur`, which checks only on leaving the field and does not meet "when typing"; calling `validate()` on every change, which would show errors on untouched fields.

## 4. Error messages after rows are renumbered

- **Decision**: After a removal, re-check only the rows that already have errors.
- **Rationale**: Livewire keeps the finished message text between requests. After removing row 1, an error on row 3 would still say "Option 3" while its label says "Option 2". Tested: re-checking updates the text and leaves untouched rows alone.
- **Alternatives considered**: Messages without a row number, which would not meet FR-011; re-indexing the array, which would break the stable row keys from phase 002.

## 5. Option limit

- **Decision**: Validate the would-be list through the `dataOverrides` argument of `validateOnly()` before adding the row.
- **Rationale**: Reuses `max:10` and its message instead of a second hard-coded limit. Tested: the 11th row is not added, the message shows, and removing a row clears it.
- **Alternatives considered**: A `count() >= 10` check, which repeats the limit; disabling the button, which was rejected during clarification.
- **Note**: For an empty list the `required` rule fails first, so the "at least one option" message belongs to `options.required`.

## 6. Saving together or not at all

- **Decision**: `DB::transaction()` around creating the poll and its options.
- **Rationale**: Tested by forcing the second option to fail: neither the poll nor its first option remained.
- **Alternatives considered**: Saving without a transaction, which can leave a poll with missing options.
- **Note**: An unexpected database failure shows Livewire's standard error screen. The typed values stay on the page behind it.

## 7. Confirmation message

- **Decision**: A protected flag passed to the view from `render()`.
- **Rationale**: It lasts for one response, which is what FR-013 asks for. Tested: the message shows after saving and is gone after the next change.
- **Alternatives considered**: A session flash message, which can still be present on the following request; a public property, which would need clearing in every action.

## 8. Enter key (*browser*)

- **Decision**: Use a `<div>` instead of a `<form>`, with `type="button"` on every button.
- **Rationale**: Browsers submit a form on Enter when it has a submit button, or when it has only one text field. The second case would reload the page once every option is removed.
- **Alternatives considered**: Keeping the form and adding `wire:keydown.enter.prevent` to every input, which is easy to forget on a new field.

## 9. Repeated clicks (*browser*)

- **Decision**: Disable the save button while `createPoll` runs.
- **Rationale**: Livewire queues a second click and runs it after the first. It would not store a second poll, because the form is empty by then, but it would replace the confirmation with "required" errors.
- **Alternatives considered**: Disabling the button during every request, which would ignore a click made just after typing.
- **Known limit**: If a typing check is still running, a very fast double click can queue twice before the button is disabled. Only one poll is stored, but the errors may appear on the cleared form.
