# shift-planner
Shift planner for cafés and restaurants The tool where manager prepares a weekly roster and employeessee their shifts , give availabilty and  swap shifts. App refuses roster that break rules.

## Run with Docker

The only thing you need is Docker. From the project root:

```
docker compose up --build
```

The first start takes a few minutes (images, then `composer install` and `npm ci` inside the containers). It creates the database, the login keys and the tables by itself. Load the demo data once (this wipes the Docker database):

```
docker compose exec php php bin/console doctrine:fixtures:load --no-interaction
```

| What | Address |
|---|---|
| The app | http://localhost:5180 |
| The API | http://localhost:8081 |
| Mail inbox (Mailpit) | http://localhost:8026 |

Demo logins: `manager@example.com`, `anna@example.com`, `ben@example.com`, `clara@example.com`, all with the password `password`. These are development values only.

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

# Stop, or stop and delete the database too
docker compose down
docker compose down -v
```

This set-up is separate from `symfony serve` plus `npm run dev` (database and Mailpit from `backend/compose.yaml`): different ports, its own database. Both can run at the same time. If a port is taken, set `API_PORT`, `APP_PORT` or `MAIL_UI_PORT`.
