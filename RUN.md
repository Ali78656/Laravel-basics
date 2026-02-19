# How to Run This Laravel Project

## Prerequisites

- **PHP** 8.2+ with extensions: BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PCRE, PDO, Tokenizer, XML
- **Composer**
- **Node.js** 18+ and **npm**
- **MySQL** (or MariaDB) for the Program Form backend – database name: **UKM_CMS**

## Steps

### 1. Create the database (MySQL)

Create the database **UKM_CMS** before running migrations:

```sql
CREATE DATABASE UKM_CMS CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or in MySQL CLI: `mysql -u root -p` then `CREATE DATABASE UKM_CMS;`

### 2. Configure environment

In `.env` set the database connection and name:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=UKM_CMS
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Install PHP dependencies

```bash
cd first-project
composer install
```

### 4. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`: set `APP_URL` (e.g. `http://localhost:8000`), and set `DB_DATABASE=UKM_CMS` with your MySQL credentials (see step 2).

### 5. Run migrations (create tables)

```bash
php artisan migrate
```

This creates the **Sessions_Program_Writes** table with: `id`, `userid`, `prog_id`, `status_id`, `status`, `created_at`, `updated_at`.

### 6. Install frontend dependencies and build

```bash
npm install
npm run build
```

For development with hot reload:

```bash
npm run dev
```

(Keep this running in a separate terminal while developing.)

### 7. Start the Laravel server

```bash
php artisan serve
```

The app will be at **http://localhost:8000** (or the port shown in the terminal).

### 8. Open the Program Form

- **Home:** http://localhost:8000 — click **Program Form** in the nav.
- **Direct:** http://localhost:8000/program-form

The form includes:

- **Program** – dropdown (BSCS, BSIT)
- **Session ID** – dropdown (Fall 2025, Spring 2026)
- **Status** – dropdown (Active, Inactive)

Submissions are saved to the **UKM_CMS.Sessions_Program_Writes** table. If a user is logged in, their `userid` is stored; otherwise it is null.

## Quick one-liner (after first-time setup)

From the project root:

```bash
cd first-project && php artisan serve
```

With frontend dev server (two terminals):

- Terminal 1: `cd first-project && npm run dev`
- Terminal 2: `cd first-project && php artisan serve`

Then open http://localhost:8000 and use **Program Form**.
