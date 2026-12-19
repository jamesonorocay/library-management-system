# Library System

A library management web app built with **Laravel** (PHP) and **SQLite**, styled with Pico CSS and a custom cozy-library theme.

## Features

1. **Dashboard** - total, available, borrowed, and overdue counts, books per category, overdue list, your borrowed books, and recently added books.
2. **Filters and search** - search by title or author, filter by category (dropdown and quick chips) and availability, and sort by title, author, newest, or year.
3. **Borrow and return system** - borrow a book for 7 days (max 3 at a time), return it, overdue tracking, and a late fine of PHP 5 per day.
4. **Category management** - add, rename, and delete categories.
5. **Book management** - add, edit, delete books with cover photo upload and description.
6. **Roles** - Member, Librarian (staff), and Admin.

### Who can do what

| Action                               | Visitor | Member | Librarian | Admin |
|--------------------------------------|:-------:|:------:|:---------:|:-----:|
| Browse and search books              | yes     | yes    | yes       | yes   |
| Dashboard, borrow, return own books  |         | yes    | yes       | yes   |
| Add / edit books, manage categories  |         |        | yes       | yes   |
| See and return all loans             |         |        | yes       | yes   |
| Delete books and categories          |         |        |           | yes   |

New registrations are created as **Members**.

## Setup

Requirements: PHP 8.3+, Composer.

```bash
composer install
cp .env.example .env          # on Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed    # answer "yes" if asked to create the SQLite database
php artisan storage:link      # needed so uploaded book covers show up
php artisan serve
```

Open http://localhost:8000

To reset everything with fresh sample data: `php artisan migrate:fresh --seed`

## Demo accounts

Password for all accounts: `password`

| Email               | Role      |
|---------------------|-----------|
| admin@example.com   | Admin     |
| staff@example.com   | Librarian |
| member@example.com  | Member    |
| juan@example.com    | Member    |

The seeder also creates 7 categories, 25 books, and a few sample loans (including one overdue loan).

## Project structure (main parts)

- `app/Models` - `Book`, `Category`, `Loan`, `User`
- `app/Http/Controllers` - `BookController`, `CategoryController`, `LoanController`, `DashboardController`, `AuthController`
- `app/Http/Middleware` - `EnsureUserIsStaff`, `EnsureUserIsAdmin`
- `database/migrations` - books, categories, loans, user roles
- `resources/views` - Blade views and components
- `public/css/library.css` - custom theme
