# Pipeline

A job application tracker: one board, one column per stage, a follow-up list that
tells you who to chase today, and a note on every application.

![Board](docs/screenshots/board.png)

## What it does

- **Board.** Wishlist, Applied, Screening, Interview, Offer. Cards move with the
  arrows or a dropdown, and every move is recorded.
- **Follow-ups.** A page that puts anything due today or overdue at the top, with
  the future ones underneath. The header shows the count.
- **History.** Each stage change is stored with its own timestamp, so the
  application page shows the trail instead of only the current stage.
- **Notes.** Who you spoke to, what they asked, what to send next.
- **Closed.** Rejected and archived applications drop off the board into their own
  list, and can be reopened.

## The parts that are actually interesting

**Stage changes are events, not a column.** Writing `stage = 'interview'` over the
old value loses the trail. `Application::moveTo()` writes the new stage and appends
a `stage_events` row in one place, so every path into a move (arrows, dropdown,
reopen) leaves the same history and nothing can bypass it.

**Closing clears the follow-up.** A rejected application that still has a
follow-up date will nag you forever. Moving into Rejected or Archived sets
`closed_at` and drops `next_follow_up_at`; reopening clears `closed_at`. All three
are covered by tests.

**Dates are compared as dates.** `next_follow_up_at` is a date, not a timestamp.
Comparing it to `now()` would mark a follow-up due this morning as overdue
yesterday and miss it entirely at midnight. The queries use `whereDate()` against
`today()`, and the tests check the first day, the last day of a month, and a
single-day window.

**The enum owns the rules.** `App\Enums\Stage` knows its label, which stage comes
next, and whether it closes an application. The board, the dropdowns and the
history rendering all read from it, so adding a stage is a one-line change.

## Run it

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Then open `/applications`. `DemoSeeder` is what the public demo runs: twelve
invented companies, no real data anywhere.

## Tests

```bash
php artisan test      # 19 tests
```

- Board renders each application under its stage.
- Create, validate (company, role, URL), update, delete.
- A move records a `stage_events` row; an unknown stage is rejected.
- Moving to Rejected closes the card and clears the follow-up; reopening clears the
  close date.
- Notes can be added, empty notes are rejected, deleting an application takes its
  notes with it.
- Follow-ups list overdue and today, not later; a month-end date counts; a
  single-day window is due on that day only; closed applications never appear.

## Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 13, Blade, no JS framework |
| Database | SQLite (any Laravel driver works) |
| Styling | one plain CSS file, no build step |
| Tests | PHPUnit feature tests |

## Screenshots

![Follow-ups](docs/screenshots/follow-ups.png)
![Application](docs/screenshots/application.png)

## License

MIT, Mostafa Ahmed.
