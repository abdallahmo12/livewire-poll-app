# Implementation Plan: Save Validated Poll

**Branch**: `003-save-validated-poll` | **Date**: 2026-12-28 | **Spec**: [spec.md](./spec.md)

## Summary

Extend the existing `CreatePoll` Livewire component with the requested validation rules, live checks while typing, and a `createPoll` action that stores the poll and its options in one database transaction. The view gains error messages, a "Create Poll" button, and a "Poll created" message. The models and tables do not change.

## Technical Context

**Language/Version**: PHP 8.2.12

**Primary Dependencies**: Laravel 12.78.0; Livewire 4.4.13; Tailwind CSS from the CDN script already in the layout. No new packages

**Storage**: Existing `polls` and `options` tables; MySQL locally, in-memory SQLite in tests

**Testing**: PHPUnit 11 with Livewire's test helpers, via `php artisan test`. Baseline on 2026-12-28: 31 tests pass

**Target Platform**: Local Laravel web application on Windows

**Project Type**: Laravel web application

**Performance Goals**: Messages appear or clear within 1 second after typing pauses (SC-003). Livewire's default delay for live text fields is 150 ms

**Constraints**: No custom JavaScript or hand-written Alpine. Rule strings exactly as requested. Enter in a text field does nothing

**Scale/Scope**: One component class, one component view, one new feature test file

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Pre-research | Notes |
|-----------|--------------|-------|
| I. Livewire-Only Interactivity | Pass | Live checks and saving use Livewire attributes and PHP only |
| II. Poll, Option, and Vote Integrity | Pass | Options are created through their poll. The limit of 10 is a validation rule, not a schema limit |
| III. Approved Technology Stack | Pass | Laravel, Livewire, Tailwind |
| IV. Versioned Feature Delivery | Pass | Phases `001` and `002` are complete. Changes to `002` behaviour are listed in the spec |
| V. Simplicity and Automated Tests | Pass | One component is extended; every scenario that can be automated gets a feature test |

## Project Structure

### Documentation (this feature)

```text
specs/003-save-validated-poll/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── checklists/
│   └── requirements.md
├── contracts/
│   └── create-poll-form.md
└── tasks.md             # Created later by /speckit-tasks
```

### Source Code (repository root)

```text
app/Livewire/
└── CreatePoll.php                          # rules, live checks, createPoll

resources/views/livewire/
└── create-poll.blade.php                   # errors, submit button, confirmation

tests/Feature/
├── CreatePollFormTest.php                  # unchanged; must still pass
└── SavePollTest.php                        # new
```

**Structure Decision**: Keep the single class-based component. The models, migrations, routes, and layout do not change; the layout already has an `.error` style.

## Design decisions

1. **Rules**: a `rules()` method holds the three requested rule strings unchanged. It is the only place the limits are written.
2. **Trimming**: override `prepareForValidation()` to trim the title and each option. Livewire skips Laravel's automatic trimming, and `validate()` then returns the trimmed values to store. The visitor's typed text is not altered.
3. **Live checks**: use `wire:model.live` on every field and `updated($property)` calling `validateOnly($property)`. Only the edited field is checked; other messages stay.
4. **Messages**: `validationAttributes()` names each row by its current position ("Option 2"), not its array key. `messages()` covers only the two option-count messages; the rest use Laravel's defaults.
5. **Add at the limit**: `addOption()` validates the list as it would be with the new row, then adds the row only if that passes.
6. **Remove**: `removeOption()` drops the removed row's error, then re-checks the rows that still have errors so their messages use the new numbers. It checks the option count last, because a failed check ends the action.
7. **Save**: `createPoll()` validates everything, then creates the poll and its options inside `DB::transaction()`. Afterwards it resets both properties.
8. **Confirmation**: a protected `$pollCreated` flag is passed to the view from `render()`. Livewire does not keep protected properties between requests, so the message disappears on the visitor's next change.
9. **Enter key**: replace the `<form>` element with a `<div>` and give every button `type="button"`. Without a form, the browser has nothing to submit.
10. **Repeated clicks**: put `wire:loading.attr="disabled"` with `wire:target="createPoll"` on the save button.

See [research.md](./research.md) for evidence and alternatives, and [contracts/create-poll-form.md](./contracts/create-poll-form.md) for the UI contract.

## Constitution Check (post-design)

| Principle | Post-design | Notes |
|-----------|-------------|-------|
| I. Livewire-Only Interactivity | Pass | Only `wire:` attributes and PHP actions |
| II. Poll, Option, and Vote Integrity | Pass | [data-model.md](./data-model.md): a poll and its options are stored together or not at all |
| III. Approved Technology Stack | Pass | No new packages |
| IV. Versioned Feature Delivery | Pass | Scope stays inside this feature |
| V. Simplicity and Automated Tests | Pass | No form object, service class, or custom rule class |

Post-design gate: **pass**.

## Complexity Tracking

No constitution violations to justify.
