# Lifeboard

Lifeboard is a weekly pulse: work, body, people, and money, each as a word.

![List of Life Dashboard records in Lifeboard](docs/screenshots/list.svg)

![New Pulse form in Lifeboard](docs/screenshots/form.svg)

![Pocket view of Lifeboard](docs/screenshots/pocket.svg)

Lifeboard is the Life Dashboard for a person in Helsinki. The only working list in the admin is **Pulse**. Records live in `life_pulses`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Lifeboard when they need week written down before the day moves on. Lifeboard is a weekly pulse: work, body, people, and money, each as a word. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Pulse, and add a row. Each row is one life dashboard entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Lifeboard screens, not a shared mock. The list shows saved rows. The form shows a new pulse entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Week, Work, Body, People.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week | `week_of` | date | free value |
| Work | `work` | string | free value |
| Body | `body` | string | free value |
| People | `people` | string | free value |
| Money | `money` | string | free value |

- **Week** (`week_of`) is the date a person fills when they are working in Lifeboard. On the Pulse screen it is not optional decoration. Example: 2026-12-02.
- **Work** (`work`) is the string a person fills when they are working in Lifeboard. On the Pulse screen it is not optional decoration. Example: Work 1.
- **Body** (`body`) is the string a person fills when they are working in Lifeboard. On the Pulse screen it is not optional decoration. Example: Body 1.
- **People** (`people`) is the string a person fills when they are working in Lifeboard. On the Pulse screen it is not optional decoration. Example: People 1.
- **Money** (`money`) is the string a person fills when they are working in Lifeboard. On the Pulse screen it is not optional decoration. Example: Money 1.

## Sample entries

| Week | Work | Body | People | Money |
| --- | --- | --- | --- | --- |
| 2026-12-02 | Work 1 | Body 1 | People 1 | Money 1 |
| 2026-12-03 | Work 2 | Body 2 | People 2 | Money 2 |
| 2026-12-04 | Work 3 | Body 3 | People 3 | Money 3 |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many pulse rows exist.
3. Open **Pulse**.
4. Create a row. Start with **Week**.
5. Fill Work, Body, People, Money.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Lifeboard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on life dashboard.

## Later

- Export the `life_pulses` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Work** falls due.
- Let two people share one Lifeboard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open pulse rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

