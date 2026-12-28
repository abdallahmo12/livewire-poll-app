# Implementation Plan: Create Poll Form

**Branch**: `002-create-poll-form` | **Date**: 2026-12-27 | **Spec**: [spec.md](./spec.md)

## Summary

Install Livewire 4 and add one class-based `CreatePoll` component to the home page. It holds `title` and `options = ['']`, and its `addOption` and `removeOption` actions change the option list. The view follows the reference picture and uses the styles already in the layout. Nothing is saved.

## Technical Context

**Language/Version**: PHP 8.2.12

**Primary Dependencies**: Laravel 12.78.0; Livewire `^4.4` (new); Tailwind CSS from the CDN script already in the layout

**Storage**: No feature data is stored. Local page requests still use the MySQL database because `SESSION_DRIVER=database`

**Testing**: PHPUnit 11 with Livewire's test helpers, via `php artisan test`. Baseline on 2026-12-27: 24 tests pass

**Target Platform**: Local Laravel web application on Windows

**Project Type**: Laravel web application

**Performance Goals**: Add and remove actions visible within 1 second locally (SC-002)

**Constraints**: No custom JavaScript or hand-written Alpine. No save, submit button, or voting screen

**Scale/Scope**: One dependency, one component class, one component view, one layout edit, one feature test file

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Pre-research | Notes |
|-----------|--------------|-------|
| I. Livewire-Only Interactivity | Pass | All behavior is a Livewire component; no application JavaScript |
| II. Poll, Option, and Vote Integrity | Pass | No records are written. The option list has no fixed size |
| III. Approved Technology Stack | Pass | Laravel, Livewire, Tailwind |
| IV. Versioned Feature Delivery | Pass | Depends on the completed `001` phase; demonstrable on its own |
| V. Simplicity and Automated Tests | Pass | One component, no extra abstractions, feature tests per scenario |

## Project Structure

### Documentation (this feature)

```text
specs/002-create-poll-form/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
│   └── create-poll-form.md
└── tasks.md             # Created later by /speckit-tasks
```

### Source Code (repository root)

```text
composer.json                               # add livewire/livewire
composer.lock

app/Livewire/
└── CreatePoll.php                          # new

resources/views/
├── app.blade.php                           # replace placeholder <h1> with the component
└── livewire/
    └── create-poll.blade.php               # new

tests/Feature/
└── CreatePollFormTest.php                  # new
```

**Structure Decision**: Use the existing Laravel layout with Livewire's class-based locations. `routes/web.php`, the models, and the migrations do not change.

## Design decisions

1. Install with `composer require livewire/livewire:^4.4`.
2. Generate with `php artisan make:livewire CreatePoll --class`. The request asks for a `render` method, and Livewire 4 otherwise creates a single-file component.
3. State is exactly `public string $title = ''` and `public array $options = ['']`.
4. `addOption()` appends an empty string. `removeOption($index)` unsets that key and does **not** re-index, so each row keeps the same identity (`wire:key`) for its whole life.
5. Labels use the loop position, not the array key, so they always read 1, 2, 3.
6. Use plain `wire:model`; typed values reach the server with the next action.
7. Wrap the fields in a `<form>` and use `wire:click.prevent` on the action buttons, so clicking them never submits the page. "Add Option" is the first button in the form, so pressing Enter in a field adds an option instead of reloading.
8. The component view owns the "Create Poll" heading and has a single root element.
9. Keep the layout's `.btn`, `label`, and `input` styles and its Livewire directives.

See [research.md](./research.md) for alternatives and [contracts/create-poll-form.md](./contracts/create-poll-form.md) for the UI contract.

## Constitution Check (post-design)

| Principle | Post-design | Notes |
|-----------|-------------|-------|
| I. Livewire-Only Interactivity | Pass | Only `wire:` attributes and PHP actions |
| II. Poll, Option, and Vote Integrity | Pass | [data-model.md](./data-model.md) keeps the draft separate from stored records |
| III. Approved Technology Stack | Pass | No new tools beyond Livewire. The Tailwind CDN script is existing styling tooling, not feature code |
| IV. Versioned Feature Delivery | Pass | Scope stays inside this feature directory |
| V. Simplicity and Automated Tests | Pass | No second ID list, form object, or validation before saving exists |

Post-design gate: **pass**.

## Complexity Tracking

No constitution violations to justify.
