# Quickstart: Validate the Create Poll Form

## Prerequisites

- PHP 8.2+, Composer, and the existing `.env`.
- MySQL running (sessions are stored in the database) and migrations applied.
- Internet access for the Tailwind CDN script.

## Setup

```powershell
composer install
php artisan migrate
php artisan serve
```

Open <http://127.0.0.1:8000>.

## Automated check

```powershell
php artisan test
```

Expected: the existing 24 tests and the new `CreatePollFormTest` tests pass. The new tests cover:

- The home page includes the `CreatePoll` component.
- Initial state: empty `title`, one empty option.
- Setting the title keeps it through `addOption`.
- `addOption` appends without changing earlier values.
- Removing a middle option keeps the others in order and labelled 1 and 2.
- Removing every option, then adding one, shows "Option 1".

## Browser check

Component tests do not run the browser, so confirm these by hand:

| Step | Expected |
|------|----------|
| Load the page | Matches the [UI contract](./contracts/create-poll-form.md) and the reference picture |
| Type "First", press "Add Option" twice, type "Second" and "Third" | Three rows keep their own values; no reload |
| Press "Remove" on "Second" | "First" is Option 1, "Third" is Option 2 |
| Press "Add Option" | New empty Option 3; other values unchanged |
| Press "Remove" on every row, then Enter in the title field | No reload; the title stays and an empty Option 1 appears |
| Open the browser console | No errors |

State rules are in [data-model.md](./data-model.md).
