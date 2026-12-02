# Siftlist

Siftlist asks why a task exists and how reversible it is before it earns a place on the list.

![List of Smart To-Do records in Siftlist](docs/screenshots/list.svg)

![New Sift form in Siftlist](docs/screenshots/form.svg)

![Pocket view of Siftlist](docs/screenshots/pocket.svg)

Siftlist is the Smart To-Do for a person in Busan. The only working list in the admin is **Sift**. Records live in `sift_todos`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Siftlist when they need task written down before the day moves on. Siftlist asks why a task exists and how reversible it is before it earns a place on the list. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Sift, and add a row. Each row is one smart to-do entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Siftlist screens, not a shared mock. The list shows saved rows. The form shows a new sift entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Why now, Easy to undo, Confidence.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Why now | `why_now` | text | free value |
| Easy to undo | `reversible` | bool | free value |
| Confidence | `confidence` | select | low, medium, high |

- **Task** (`task`) is the string a person fills when they are working in Siftlist. On the Sift screen it is not optional decoration. Example: Task 1.
- **Why now** (`why_now`) is the text a person fills when they are working in Siftlist. On the Sift screen it is not optional decoration. Example: Notes for why now on record 1..
- **Easy to undo** (`reversible`) is the bool a person fills when they are working in Siftlist. On the Sift screen it is not optional decoration. Example: yes.
- **Confidence** (`confidence`) is the select a person fills when they are working in Siftlist. On the Sift screen it is not optional decoration. Example: low.

## Sample entries

| Task | Why now | Easy to undo | Confidence |
| --- | --- | --- | --- |
| Task 1 | Notes for why now on record 1. | yes | low |
| Task 2 | Notes for why now on record 2. | no | medium |
| Task 3 | Notes for why now on record 3. | yes | high |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many sift rows exist.
3. Open **Sift**.
4. Create a row. Start with **Task**.
5. Fill Why now, Easy to undo, Confidence.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Siftlist does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on smart to-do.

## Later

- Export the `sift_todos` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Why now** falls due.
- Let two people share one Siftlist login without overwriting each other's last edit.
- Add a quiet weekly email that lists open sift rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

