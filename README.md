# Sanghahall

Sanghahall names a group sitting, the center, the teacher, and how many people took a cushion.

![List in Sanghahall](docs/screenshots/list.svg)

![Form in Sanghahall](docs/screenshots/form.svg)

![Pocket view of Sanghahall](docs/screenshots/pocket.svg)

Sanghahall is a Buddhism desk for **Buddhist Community**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sangha** and **Circle**.

## Why it exists now

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Sanghahall, that week is not a banner. You open **Sangha** and write **Group** while the date is still true. Sanghahall names a group sitting, the center, the teacher, and how many people took a cushion.

## Pictures

The three pictures are this product. The list shows saved sangha rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Group | `group_name` | string | written by the steward |
| Date | `sat_on` | date | written by the steward |
| Center | `center_name` | string | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| People | `cushions` | int | written by the steward |
| Beginners welcome | `beginners` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Group.** On the Sangha form this is the string a steward fills for Sanghahall. A saved example from the seeder looks like: Group 1.

**Date.** On the Sangha form this is the date a steward fills for Sanghahall. A saved example from the seeder looks like: 2026-12-02.

**Center.** On the Sangha form this is the string a steward fills for Sanghahall. A saved example from the seeder looks like: Center 1.

**Teacher.** On the Sangha form this is the string a steward fills for Sanghahall. A saved example from the seeder looks like: Teacher 1.

**People.** On the Sangha form this is the int a steward fills for Sanghahall. A saved example from the seeder looks like: 3.

**Beginners welcome.** On the Sangha form this is the bool a steward fills for Sanghahall. A saved example from the seeder looks like: yes.

**Note.** On the Sangha form this is the text a steward fills for Sanghahall. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Group | Date | Center | Teacher | People | Beginners welcome | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Group 1 | 2026-12-02 | Center 1 | Teacher 1 | 3 | yes | Notes for note on record 1. |
| Group 2 | 2026-12-03 | Center 2 | Teacher 2 | 7 | no | Notes for note on record 2. |
| Group 3 | 2026-12-04 | Center 3 | Teacher 3 | 11 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Sangha can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sangha rows and circle.
3. Open **Sangha**. Edit a seeded row or create one.
4. Fill Group, Date, Center, Teacher, People, Beginners welcome, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## What it will not decide

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Sanghahall does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `sangha_nights` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Sanghahall row without overwriting each other’s last note.
- Keep a weekly digest that lists open sangha rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

