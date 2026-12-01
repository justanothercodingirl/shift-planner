# Shift Planner

A web app for cafés and restaurants. The manager builds a weekly roster. Employees see their shifts, give their availability and swap shifts with colleagues. The API refuses every assignment that breaks a rule, and says why.

![The roster week view: seven day columns with shift cards, who is assigned and how many people are still missing](docs/screenshots/roster-week.png)

## What it does

| Role | Can do |
|---|---|
| Manager | Create shifts, assign people, approve swaps, publish the roster, manage employees, see everyone's hours |
| Employee | Set their own availability, see their own shifts and hours, ask a colleague to take over a shift |

- **Rule check on every assignment.** One class per rule: no overlapping shifts, 11 hours of rest between shifts (configurable), weekly hour cap, availability, matching position, shift full, already assigned. The API answers `422` with **all** broken rules at once.
- **Publish.** A published roster is emailed to every active employee: their own shifts in the text and a PDF of the whole week attached. Mails are sent by a queue worker, so a mail problem never blocks the manager. Later changes mail only the people they affect.
- **Shift swaps.** An employee asks a colleague (the list only shows colleagues who could really take the shift), the colleague accepts, the manager approves after the rules are checked again.
- **Hours overview** per employee and month, with CSV export.

| | |
|---|---|
| ![Login](docs/screenshots/login.png) | ![Employees](docs/screenshots/employees.png) |
| ![Manager approving a swap](docs/screenshots/swaps.png) | ![Hours overview](docs/screenshots/hours.png) |

<img src="docs/screenshots/my-shifts-phone.png" alt="An employee's My shifts screen on a phone, with a weekly hours bar" width="280">

## Stack

- **Backend:** PHP 8.4, Symfony 8.1, Doctrine ORM, Symfony Messenger (queue in PostgreSQL), PHPUnit, JWT login (lexik/jwt-authentication-bundle)
- **Frontend:** React 19, Vite, ESLint and Prettier
- **Database:** PostgreSQL 16

## Run with Docker

The only thing you need is Docker. From the project root:

```
docker compose up --build
```

The first start takes a few minutes (images, then `composer install` and `npm ci` inside the containers). It makes the login keys and brings the tables up to date by itself. This one command starts the API, the React app, the database, the mail worker and the mail inbox.

**Your data:** the database lives in the Docker volume `backend_database_data`, the same one `backend/compose.yaml` uses, so everything you already created shows up. The volume is marked `external` in `compose.yaml`, so no `docker compose` command deletes it, not even `docker compose down -v`. On a computer that has no such volume yet (a fresh checkout), create it once first: `docker volume create backend_database_data`.

**Demo data (only for an empty database):** the demo users and roster come from fixtures. Loading them **wipes every table**, so never run this against data you want to keep:

```
docker compose exec php php bin/console doctrine:fixtures:load --no-interaction
```

Then open the app:

| What | Address on your computer |
|---|---|
| **The app** | **http://localhost:5180** |
| The API | http://localhost:8081 |
| Mail inbox (Mailpit) | http://localhost:8026 |

> The log line `Local: http://localhost:5173/` is printed by Vite from inside its container. Docker maps that container port to **5180** on your computer (`ports: "5180:5173"` in `compose.yaml`), so always use the addresses in the table.

Demo logins (after loading the demo data): `manager@example.com`, `anna@example.com`, `ben@example.com`, `clara@example.com`, all with the password `password`. These are development values only.

Useful commands:

```
# Backend tests (the first time, create the test database)
docker compose exec php sh -c "php bin/console doctrine:database:create --env=test --if-not-exists && php bin/console doctrine:migrations:migrate --env=test --no-interaction"
docker compose exec -e MAILER_DSN=null://null php php bin/phpunit

# After changing config or routes, or adding a class (debug mode is off for speed)
docker compose exec php php bin/console cache:clear

# After changing mail code, the worker has to be restarted
docker compose restart worker

# Debug mode back on (error pages, automatic reload, but about 1 s per API call on Windows)
APP_DEBUG=1 docker compose up -d

# Stop everything (your data stays)
docker compose down
```

If a port is taken, set `API_PORT`, `APP_PORT` or `MAIL_UI_PORT`.

## Run without Docker for the app

> **Only one database container may use the data volume at a time.** This section starts the database from `backend/compose.yaml`, which uses the same volume as the stack above. Run `docker compose down` in the project root first, and `docker compose down` in `backend/` before going back to the one-command set-up. Two PostgreSQL servers on one volume can corrupt it.

You need PHP 8.4 with the `intl`, `pdo_pgsql` and `zip` extensions, Composer, the [Symfony CLI](https://symfony.com/download) and Node 22. Docker is only used for the database and the mail inbox.

```
# Database (PostgreSQL) and Mailpit, from backend/compose.yaml
cd backend
docker compose up -d

# Backend: install, login keys (kept out of git), tables, demo data, server
composer install
php bin/console lexik:jwt:generate-keypair
symfony console doctrine:migrations:migrate --no-interaction
symfony console doctrine:fixtures:load --no-interaction
symfony serve                      # http://127.0.0.1:8000

# Mail worker (sends the queued mails), in a second terminal
symfony console messenger:consume async -vv

# Frontend, in a third terminal
cd frontend
npm ci
npm run dev                        # http://localhost:5173, forwards /api to port 8000
```

Mails go to Mailpit at http://localhost:8025 when `MAILER_DSN` is set to `smtp://127.0.0.1:1025` (by default nothing is sent). `backend/php.ini` turns on OPcache for `symfony serve`.

## Checks and tests

The same commands run in GitHub Actions on every push to `main` and on every pull request (`.github/workflows/ci.yml`).

```
# Backend (from backend/)
vendor/bin/php-cs-fixer fix --dry-run --diff     # code style (@Symfony)
vendor/bin/phpstan analyse --memory-limit=1G     # static analysis, level 6
php bin/phpunit                                  # 595 tests

# Frontend (from frontend/)
npm run lint
npx prettier --check .
npm run build
```

## Where things are

```
backend/
  src/Controller/      thin: request in, response out
  src/Service/         RosterService, SwapService, ...
  src/Rule/            one class per rule, all implement ShiftRule
  src/Repository/      all database queries
  tests/               a unit test per rule, API tests for the main flows
frontend/
  src/pages/           one file per screen
  src/components/      small display pieces
  src/hooks/           state and loading/error logic
  src/api/             all HTTP calls
docker/                Dockerfile and nginx config for the Docker set-up
docs/                  SPEC.md, RULES.md, DESIGN.md, DECISIONS.md, TASK.md
```

Start with `docs/SPEC.md` (what the app does and the rules), `docs/RULES.md` (how the code is organised) and `docs/DECISIONS.md` (every non-obvious choice, with the reason).
