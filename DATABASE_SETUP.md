# Database setup for ukm_cms (phpMyAdmin online)

## 1. .env configuration

Point Laravel at your **online MySQL** where you created database `ukm_cms`:

```env
DB_CONNECTION=mysql
DB_HOST=your-mysql-host.com
DB_PORT=3306
DB_DATABASE=ukm_cms
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Use the host, username, and password from your phpMyAdmin (or hosting panel). Keep `SESSION_DRIVER=file` so sessions don’t require the database.

---

## 2. Table structure

The app expects table **`sessions_program_writes`** with these columns:

| Column       | Type        | Notes                          |
| ------------ | ----------- | ------------------------------ |
| `id`         | INT, PK, AI | Primary key, auto-increment    |
| `user_id`    | BIGINT NULL | User ID when logged in         |
| `program_id` | BIGINT      | 1 = BSCS, 2 = BSIT             |
| `status_id`  | TINYINT     | 1 = Fall 2025, 2 = Spring 2026 |
| `status`     | VARCHAR(20) | `active` or `inactive`         |
| `created_at` | TIMESTAMP   | Laravel fills this             |
| `updated_at` | TIMESTAMP   | Laravel fills this             |

---

## 3. If you already created the table with only 4 columns

If you created the table in phpMyAdmin with only **user_id, program_id, status_id, status**, add the missing columns.

In phpMyAdmin, open the **SQL** tab for database `ukm_cms` and run:

```sql
-- Add primary key and timestamps
ALTER TABLE sessions_program_writes
  ADD COLUMN id INT AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD COLUMN created_at TIMESTAMP NULL,
  ADD COLUMN updated_at TIMESTAMP NULL;
```

If your table already has an `id` column, add only the timestamps:

```sql
ALTER TABLE sessions_program_writes
  ADD COLUMN created_at TIMESTAMP NULL,
  ADD COLUMN updated_at TIMESTAMP NULL;
```

---

## 4. Optional: create table via Laravel migration

If you prefer to create the table with Laravel (e.g. on a new environment):

1. Set `.env` as in step 1.
2. Run:

```bash
php artisan migrate
```

That will create `sessions_program_writes` with the structure above.  
If the table already exists (e.g. you created it in phpMyAdmin), skip this or run the SQL in step 3 instead.

---

## 5. Form → table mapping

| Form field       | Request name | Table column |
| ---------------- | ------------ | ------------ |
| Program          | `program`    | `program_id` |
| Session ID       | `session_id` | `status_id`  |
| Status           | `status`     | `status`     |
| (logged-in user) | —            | `user_id`    |

After this setup, submitting the program form will insert a row into `sessions_program_writes`.
