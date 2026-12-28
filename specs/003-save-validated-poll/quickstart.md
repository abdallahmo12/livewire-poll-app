# Quickstart: Validate Saving a Poll

## Prerequisites

- PHP 8.2+, Composer, and the existing `.env`.
- MySQL running with migrations applied.
- Internet access for the Tailwind CDN script.

## Automated check

```powershell
php artisan test
```

Expected: the 31 existing tests and the new `SavePollTest` tests pass. Tests use an in-memory database, so local data is not touched. The new tests cover:

- A valid poll is stored with its options in order, and values are trimmed.
- After saving, the form is reset and "Poll created" shows, then disappears on the next change.
- Only the remaining options are stored after one is removed.
- A failure part-way through saving leaves no poll and no options.
- Invalid titles, options, and option counts store nothing and show the right message.
- Limits: 2, 3, 255, and 256 characters; 0, 1, 10, and 11 options.
- Live checks change only the edited field's message.
- Row messages follow their row and its number after a removal.
- Duplicate options are stored.

## Browser check

```powershell
php artisan migrate
php artisan serve
```

Open <http://127.0.0.1:8000>. Component tests do not run a browser, so confirm these by hand:

| Step | Expected |
|------|----------|
| Type "ab" in the title and pause | The "at least 3 characters" message appears within 1 second, with no reload |
| Type one more character | The message disappears |
| Press Enter in the title and in an option field | Nothing happens |
| Remove every option, then press Enter in the title | No reload; the title stays |
| Press "Add Option" until there are 10 rows, then once more | No 11th row; the limit message shows |
| Fill in a valid poll and double-click "Create Poll" | One poll is stored; the form clears; "Poll created" shows with no errors |
| Open the browser console | No errors |

## Database check

```powershell
php artisan tinker --execute="dump(App\Models\Poll::with('options')->latest('id')->first()->toArray());"
```

Expected: the title you entered and one option for each row, in the same order.

See the [UI contract](./contracts/create-poll-form.md) for exact messages and the [data model](./data-model.md) for state changes.
