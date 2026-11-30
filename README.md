# BookShelf

A Laravel-based book management application built to practice database design, Eloquent relationships, migrations, UUIDs, and CRUD operations.

## Features

- Manage authors and their books.
- Organize books by genres.
- Support multiple genres for each book.
- Add and manage book reviews.
- Use UUIDs as primary keys for books.
- Apply database constraints and delete rules to maintain data integrity.

## Technologies Used

- PHP
- Laravel
- SQLite
- Eloquent ORM
- Git & GitHub

## Database Structure

The application uses five database tables:

| Table | Description |
|---|---|
| `authors` | Stores author information. |
| `books` | Stores book details and author references. |
| `genres` | Stores book genres. |
| `book_genre` | Pivot table connecting books and genres. |
| `reviews` | Stores reviews associated with books. |

### Relationships

| Relationship | Model A | Model B |
|---|---|---|
| One-to-Many | `Author::books()` – `hasMany` | `Book::author()` – `belongsTo` |
| Many-to-Many | `Book::genres()` – `belongsToMany` | `Genre::books()` – `belongsToMany` |
| One-to-Many | `Book::reviews()` – `hasMany` | `Review::book()` – `belongsTo` |

## Delete Rules

- **Authors – Restrict:** Prevents deleting an author while books are still associated with them, preserving data integrity.
- **Reviews – Cascade:** Reviews are automatically deleted when their associated book is deleted.
- **Book Genres – Cascade:** Pivot table records are automatically deleted when their associated book or genre is deleted.

## Installation & Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/Leenbanihani/Laravel-Practice-Project.git
   ```

2. Navigate to the project directory:

   ```bash
   cd Laravel-Practice-Project
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell, you can use:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database in `.env`:

   ```env
   DB_CONNECTION=sqlite
   ```

   Make sure the SQLite database file exists at `database/database.sqlite`.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

9. Open the application:

   http://127.0.0.1:8000

## License

This project is built for learning and practice purposes.
