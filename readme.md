# layout request template

## feature request
from Israel:
managers need the aiblity to assign tickets to other employees, so I'll need to create classes of user, e.g. admin, manager, engineer, csr
also display user activity in real time while users are logged in

my own idea:
have a save and review option or something, where the user can check the values of the form to confirm, or save it so they can come back to anything prior to submission

NEW SETUP FLOW
## create network
lr-network is "external" so you'll need to create it first
```
docker network create lr-network
```

if you're newly setting up for the first time on a machine, create the network,
juggle the comments in docker-compose, composer update, then kill the process,
juggle comments, and restart.

## Rebuild assets
docker exec -it lr-app npm run build

## Restart the containers
docker-compose down
docker-compose up -d

## Clear Laravel caches
docker exec -it lr-app php artisan config:clear
docker exec -it lr-app php artisan cache:clear
docker exec -it lr-app php artisan route:clear

## Ensure queue worker is running
docker exec -d lr-app php artisan queue:work

FEATURE requests
emails go to person who opened ticket, salesperson, engineer, and any others that they want to specify
make it so that people cannot edit any of these records once they're entered

the migration should take care of this, but in case it doesn't:
```
ALTER TABLE layout_requests
ADD COLUMN notification_emails JSON NULL AFTER closed_on,
ADD COLUMN completed_drawing VARCHAR(255) NULL AFTER notification_emails;
```

## Real-time Comments System Documentation

### Overview

The Layout Request application includes a real-time comments system that allows users to add comments to layout requests and see them appear in real-time for all users viewing the same request. This is implemented using Laravel Echo Server, Redis, and Livewire, without relying on external services like Pusher.

### System Components

1. **Laravel Echo Server**: A WebSocket server that handles broadcasting events to connected clients.
2. **Redis**: Used for both the queue system and as the pub/sub mechanism for broadcasting.
3. **Livewire**: For dynamic UI updates without page reloads.
4. **Laravel Events**: The `CommentAdded` event is dispatched when a new comment is created.

### Architecture

When a user adds a comment:
1. The Livewire component saves the comment to the database
2. It dispatches a `CommentAdded` event
3. Laravel broadcasts this event via Redis
4. Laravel Echo Server picks up the event and sends it to all connected clients
5. Client-side JavaScript receives the event and updates the UI

### Maintenance and Troubleshooting

If comments are not appearing in real-time:

1. **Check if Laravel Echo Server is running**:
   ```bash
   docker logs lr-echo-server

### further troubleshooting
  docker logs -f lr-echo-server
  docker exec lr-app php artisan queue:listen --verbose
  docker exec lr-app php artisan tinker --execute="echo \Illuminate\Support\Facades\Redis::connection()->ping();"


This will be a standalone implementation of functionality already present within kitquote - the "requests" section
	- collect information from csr's, send email to engineering
	- pretty much needs to preserve the functionality of kitquote's requests, e.g. comments, see who drawings are claimed by/assigned to,
	track progress, etc. Comments in particular are very helpful, so that needs to be in there.
	- this will probably require its own db, but if I can have this hosted internally rather than on the web, that might be best.

``` php artisan storage:link ``` may be required in order for uploads to work correctly.

table-specific migration: ```php artisan make:migration update_dwg_column_to_json --table=layout_requests```

## migration rollbacks

When you run the `php artisan migrate:rollback` command, Laravel determines which migrations to roll back based on the **migrations table** in your database. This table is automatically created by Laravel when you run your first migration, and it keeps track of all the migrations that have been executed.

Here’s how Laravel knows which table to drop during a rollback:

---

### 1. **The `migrations` Table**

The `migrations` table contains a record of all the migrations that have been run. It has the following structure:

| **id** | **migration**                  | **batch** |
|--------|--------------------------------|-----------|
| 1      | 2025_05_01_144107_create_layout_requests_table | 1         |
| 2      | 2025_05_02_123456_create_users_table           | 1         |

- **`migration`**: The name of the migration file (e.g., `2025_05_01_144107_create_layout_requests_table`).
- **`batch`**: The batch number, which groups migrations that were run together. For example, if you run `php artisan migrate` and it executes 5 migrations, all 5 will have the same batch number.

When you run `php artisan migrate:rollback`, Laravel looks at the **latest batch number** in the `migrations` table and rolls back all migrations in that batch.

---

### 2. **How Laravel Knows Which Table to Drop**

Each migration file contains two methods: `up()` and `down()`.

- The `up()` method defines what happens when the migration is applied (e.g., creating a table).
- The `down()` method defines what happens when the migration is rolled back (e.g., dropping the table).

When you run `php artisan migrate:rollback`, Laravel:
1. Looks at the latest batch in the `migrations` table.
2. Finds all migrations in that batch.
3. Executes the `down()` method for each migration in reverse order (last migration rolled back first).
