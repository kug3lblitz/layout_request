# layout request template


FEATURE requests
emails go to person who opened ticket, salesperson, engineer, and any others that they want to specify
make it so that people cannot edit any of these records once they're entered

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
