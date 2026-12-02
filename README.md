# Bookingslot

Bookingslot is a booking: who, when, the service, and a confirmed flag.

![List of Booking System records in Bookingslot](docs/screenshots/list.svg)

![New Bookings form in Bookingslot](docs/screenshots/form.svg)

![Pocket view of Bookingslot](docs/screenshots/pocket.svg)

Bookingslot is the Booking System for a person in Busan. The only working list in the admin is **Bookings**. Records live in `bookings`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Bookingslot when they need who written down before the day moves on. Bookingslot is a booking: who, when, the service, and a confirmed flag. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Bookings, and add a row. Each row is one booking system entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Bookingslot screens, not a shared mock. The list shows saved rows. The form shows a new bookings entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Who, When, Service, Confirmed.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Who | `who` | string | free value |
| When | `when_at` | datetime | free value |
| Service | `service` | string | free value |
| Confirmed | `confirmed` | bool | free value |

- **Who** (`who`) is the string a person fills when they are working in Bookingslot. On the Bookings screen it is not optional decoration. Example: Who 1.
- **When** (`when_at`) is the datetime a person fills when they are working in Bookingslot. On the Bookings screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Service** (`service`) is the string a person fills when they are working in Bookingslot. On the Bookings screen it is not optional decoration. Example: Service 1.
- **Confirmed** (`confirmed`) is the bool a person fills when they are working in Bookingslot. On the Bookings screen it is not optional decoration. Example: yes.

## Three saved records

| Who | When | Service | Confirmed |
| --- | --- | --- | --- |
| Who 1 | 2026-12-02 07:30 | Service 1 | yes |
| Who 2 | 2026-12-03 08:30 | Service 2 | no |
| Who 3 | 2026-12-04 09:30 | Service 3 | yes |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many bookings rows exist.
3. Open **Bookings**.
4. Create a row. Start with **Who**.
5. Fill When, Service, Confirmed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Bookingslot does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on booking system.

## What ships next

- Export the `bookings` table when a person asks for their own copy.
- Remind Busan users the day before a dated **When** falls due.
- Let two people share one Bookingslot login without overwriting each other's last edit.
- Add a quiet weekly email that lists open bookings rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

