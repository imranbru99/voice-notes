# Voicecatch

Voicecatch logs a spoken note by its transcript, length, and whether you have typed it up.

![List of Voice Notes records in Voicecatch](docs/screenshots/list.svg)

![New Voice form in Voicecatch](docs/screenshots/form.svg)

![Pocket view of Voicecatch](docs/screenshots/pocket.svg)

Voicecatch is the Voice Notes for a person in Lagos. The only working list in the admin is **Voice**. Records live in `voice_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Voicecatch when they need transcript written down before the day moves on. Voicecatch logs a spoken note by its transcript, length, and whether you have typed it up. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Voice, and add a row. Each row is one voice notes entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Voicecatch screens, not a shared mock. The list shows saved rows. The form shows a new voice entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Transcript, Seconds, Typed up, Place.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Transcript | `transcript` | text | free value |
| Seconds | `seconds` | int | free value |
| Typed up | `typed_up` | bool | free value |
| Place | `place` | string | free value |

- **Transcript** (`transcript`) is the text a person fills when they are working in Voicecatch. On the Voice screen it is not optional decoration. Example: Notes for transcript on record 1..
- **Seconds** (`seconds`) is the int a person fills when they are working in Voicecatch. On the Voice screen it is not optional decoration. Example: 3.
- **Typed up** (`typed_up`) is the bool a person fills when they are working in Voicecatch. On the Voice screen it is not optional decoration. Example: yes.
- **Place** (`place`) is the string a person fills when they are working in Voicecatch. On the Voice screen it is not optional decoration. Example: Place 1.

## A worked week

| Transcript | Seconds | Typed up | Place |
| --- | --- | --- | --- |
| Notes for transcript on record 1. | 3 | yes | Place 1 |
| Notes for transcript on record 2. | 7 | no | Place 2 |
| Notes for transcript on record 3. | 11 | yes | Place 3 |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many voice rows exist.
3. Open **Voice**.
4. Create a row. Start with **Transcript**.
5. Fill Seconds, Typed up, Place.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Voicecatch does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on voice notes.

## Road ahead

- Export the `voice_notes` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Seconds** falls due.
- Let two people share one Voicecatch login without overwriting each other's last edit.
- Add a quiet weekly email that lists open voice rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

