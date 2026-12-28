# Quickstart: Validate Available Polls

## Prerequisites

- PHP 8.2+, Composer, and the existing `.env`.
- MySQL running with migrations applied.
- Internet access for the Tailwind CDN script.

## Automated check

```powershell
php artisan test
```

Expected: the 55 existing tests and the new `AvailablePollsTest` tests pass. Tests use an in-memory database, so local data is not touched. The new tests cover:

- The home page shows the list after the "Create Poll" form.
- Polls are newest first, options are in creation order, and each row shows "Vote", the name, and the count.
- The messages for no polls and for a poll without options.
- Polls with the same title and options with the same name keep separate counts.
- HTML in titles and names is shown as text.
- A vote is stored for the right option and poll, and changes no other count.
- Repeat votes are all stored, and counts are the same when the page is loaded again.
- A vote for a missing option, a missing poll, or another poll's option stores nothing and shows the message, which clears on the next vote.
- Saving a poll sends `poll-created`; an invalid or failed save does not.
- The list shows the new poll after `poll-created`.
- The "Vote" button uses `wire:click.async`.
- The number of queries does not grow with the number of polls.

## Browser check

```powershell
php artisan migrate
php artisan serve
```

Open <http://127.0.0.1:8000>. Component tests do not run a browser, so confirm these by hand:

| Step | Expected |
|------|----------|
| Create a valid poll | It appears at the top of the list within 1 second, with no reload; "Poll created" still shows |
| Press "Vote" once | That count rises by 1 within 1 second; no other count changes |
| Press the same "Vote" button 5 times as fast as possible | The count rises by exactly 5 |
| Type a title in the form without saving, then vote | The typed title stays |
| Vote in a second browser window, then leave the first one idle | The first window does not change until you vote, create a poll, or reload |
| Delete an option that is on screen (see below), then press its "Vote" button | "This option is no longer available" shows, and the option disappears from the list |
| Create a poll with a very long title and option name | The text wraps; the button and count stay visible |
| Open the browser console | No errors |

To delete the newest option for the check above:

```powershell
php artisan tinker --execute="App\Models\Option::latest('id')->first()->delete();"
```

## Database check

```powershell
php artisan tinker --execute="dump(App\Models\Option::withCount('votes')->latest('id')->take(5)->get(['id', 'poll_id', 'name'])->toArray());"
```

Expected: each `votes_count` matches the number shown on the page after a reload.

See the [UI contract](./contracts/available-polls.md) for exact text and the [data model](./data-model.md) for state changes.
