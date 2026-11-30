## Installation & Setup

Follow these steps to run BookShelf locally after cloning the repository.

### 1. Clone the repository

```bash
git clone https://github.com/Leenbanihani/Laravel-Practice-Project.git
cd Laravel-Practice-Project
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment file

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Update your `.env` file with the following SQLite configuration:

```env
DB_CONNECTION=sqlite
```

Make sure the SQLite database file exists at:

```text
database/database.sqlite
```

### 6. Run migrations and seed the database

```bash
php artisan migrate:fresh --seed
```

This command recreates the database tables and runs the seeders.

**Warning:** This deletes existing database tables and data before recreating them.

### 7. Install frontend dependencies

```bash
npm install
```

### 8. Run the frontend development server

```bash
npm run dev
```

### 9. Run the Laravel server

Open another terminal in the project directory and run:

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## Delete Rules

- **Authors – Restrict:** Prevents deleting an author while books are still associated with them, ensuring that books do not reference a non-existent author.
- **Reviews – Cascade:** Automatically deletes all reviews associated with a book when that book is deleted, preventing orphaned records.
