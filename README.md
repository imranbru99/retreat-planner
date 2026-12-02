# Retreatpath

Retreatpath plans a retreat: the center, the teacher, the dates, the silence rule, and the seats still open.

![List in Retreatpath](docs/screenshots/list.svg)

![Form in Retreatpath](docs/screenshots/form.svg)

![Pocket view of Retreatpath](docs/screenshots/pocket.svg)

Retreatpath is a Buddhism desk for **Retreat Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Retreats** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Retreatpath, that week is not a banner. You open **Retreats** and write **Retreat** while the date is still true. Retreatpath plans a retreat: the center, the teacher, the dates, the silence rule, and the seats still open.

## Screens

The three pictures are this product. The list shows saved retreats rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Retreat | `retreat_name` | string | written by the steward |
| Starts | `starts_on` | date | written by the steward |
| Ends | `ends_on` | date | written by the steward |
| Center | `center_name` | string | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Silent | `silent` | bool | written by the steward |
| Seats open | `seats_open` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Retreat.** On the Retreats form this is the string a steward fills for Retreatpath. A saved example from the seeder looks like: Retreat 1.

**Starts.** On the Retreats form this is the date a steward fills for Retreatpath. A saved example from the seeder looks like: 2026-12-02.

**Ends.** On the Retreats form this is the date a steward fills for Retreatpath. A saved example from the seeder looks like: 2026-12-02.

**Center.** On the Retreats form this is the string a steward fills for Retreatpath. A saved example from the seeder looks like: Center 1.

**Teacher.** On the Retreats form this is the string a steward fills for Retreatpath. A saved example from the seeder looks like: Teacher 1.

**Silent.** On the Retreats form this is the bool a steward fills for Retreatpath. A saved example from the seeder looks like: yes.

**Seats open.** On the Retreats form this is the int a steward fills for Retreatpath. A saved example from the seeder looks like: 3.

**Note.** On the Retreats form this is the text a steward fills for Retreatpath. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Retreat | Starts | Ends | Center | Teacher | Silent | Seats open | Note |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Retreat 1 | 2026-12-02 | 2026-12-02 | Center 1 | Teacher 1 | yes | 3 | Notes for note on record 1. |
| Retreat 2 | 2026-12-03 | 2026-12-03 | Center 2 | Teacher 2 | no | 7 | Notes for note on record 2. |
| Retreat 3 | 2026-12-04 | 2026-12-04 | Center 3 | Teacher 3 | yes | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Retreats can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts retreats rows and circle.
3. Open **Retreats**. Edit a seeded row or create one.
4. Fill Retreat, Starts, Ends, Center, Teacher, Silent, Seats open, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Retreatpath does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `retreat_plans` when a household asks for its own copy.
- Remind stewards the day before a dated **Starts** falls due.
- Let two people edit the same Retreatpath row without overwriting each other’s last note.
- Keep a weekly digest that lists open retreats rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

