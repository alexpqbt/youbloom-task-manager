# Laravel Task Manager

A small task manager built with Laravel, SQLite and Bootstrap 4. Tasks can be created, listed, edited, deleted and switched between Pending and Completed. Search, status filter, pagination and drag-and-drop reordering are included as bonus features. Pages are server-rendered with Blade; there is no SPA and no API.

## Features

- Create a task: title (required), description (optional), status (`pending` or `completed`).
- List tasks with title, creation date and status badge, newest first. Completed tasks are visually distinct (green row, struck-through title).
- Edit a task with the same validation as creation.
- Delete a task after confirmation in a Bootstrap modal.
- Toggle a task between Pending and Completed directly from the list, without a page reload (fetch request; falls back to a normal form submit if the request fails).
- After editing, return to the list page (with search, filter and page) the user came from.
- Validation errors shown inline next to the fields; Bootstrap toast notifications after create, update, delete and toggle.
- Friendly 404, 419 (expired session) and 500 error pages.

## Bonus features

- B1. Search by title (substring) and filter by status.
- B2. Pagination, 10 tasks per page; search and status filters are preserved across pages. A page number past the last page redirects to the last page.
- B3. Drag-and-drop reordering with SortableJS. Order is stored in a `position` column (highest first; new tasks get the next position and appear at the top) and saved with one request after each drop; on failure the previous order is restored and an error is shown. Reordering is disabled while a search or status filter is active, and applies to the current page only: the dragged tasks reuse that page's existing position slots, so tasks on other pages are unaffected.

## Approach

- `TaskController` is a resource controller (all routes except `show`). Status toggle (`TaskStatusController`, returns JSON with the re-rendered row for JSON requests, otherwise redirects back) and reorder (`TaskReorderController`) are invokable controllers.
- `TaskRequest` is a single Form Request used for both store and update. `ReorderTasksRequest` validates the reorder payload.
- `TaskStatus` is a string-backed enum (`pending`, `completed`) providing the label and badge class.
- `Task` model query scopes: `ordered`, `search`, `withStatus`. A `creating` hook assigns the next `position`. The edit return URL is accepted only if it points to the task list.
- Blade views with a shared layout, form partial and toast partials. Bootstrap 4 precompiled CSS; no Sass.
- JavaScript (bundled with Vite) is limited to the Bootstrap modal and toast plugins (which need jQuery), wiring of the delete modal to the selected task, the status toggle script, and the reorder script, which is loaded only when the list is reorderable.
- Tests use Pest with `RefreshDatabase`.

## Assumptions

- No authentication; all tasks are global.
- Creation date is displayed as `M j, Y` (for example `Dec 12, 2026`); the full `Y-m-d H:i` timestamp is in the element's `title` attribute. Times use the application timezone (`config('app.timezone')`, default UTC).
- The create form pre-selects `pending`; status is still required and validated.
- Title is limited to 255 characters, description to 5000. Leading/trailing whitespace is trimmed and empty strings become `null` by Laravel's default middleware.
- Search is a SQLite `LIKE` on the title: case-insensitive for ASCII, and `%` and `_` in the search term act as wildcards.

## Requirements

- PHP 8.3+ with `pdo_sqlite`
- Composer 2
- Node 20.19+ or 22.12+

## Setup

```
git clone https://github.com/alexpqbt/youbloom-test.git
cd youbloom-task-manager
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm install
npm run build        # or, for development with hot reload: composer run dev
php artisan serve    # http://127.0.0.1:8000
php artisan test
```

The `php -r` commands are used so the same steps work in bash, cmd and PowerShell. `.env.example` ships with `DB_CONNECTION=sqlite`. The seeder creates 25 sample tasks.

## Testing

```
php artisan test
```

Pest feature and unit tests cover task create/list/edit/delete with validation, status toggle, return to the previous list page after editing, search and status filtering, pagination, reorder endpoint, toast messages, error pages and the `TaskStatus` enum. Test files are in `tests/Feature` and `tests/Unit`. Drag-and-drop in the browser is not covered by automated tests; only the markup and the reorder endpoint are.

## Known limitations

- Reordering requires a pointer; there is no keyboard or no-JavaScript alternative.
- Reordering is disabled while a search or status filter is active, and only reorders tasks within the current page.
- `%` and `_` in the search term act as `LIKE` wildcards.
- No authentication or per-user tasks.
