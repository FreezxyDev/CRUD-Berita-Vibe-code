# Fishing News

Fishing News is a Laravel-based news portal for Indonesian fishing news and information. It provides a public news homepage and an authenticated management area for posts, categories, tags, and user profiles.

## Features

- Public news homepage with category filtering and keyword search
- Individual news detail pages with related news
- Post, category, and tag management
- Post thumbnails stored through Laravel's public filesystem
- User authentication and profile management
- Admin account redirection to the post management page
- Responsive interface built with Blade, Tailwind CSS, Alpine.js, and Vite

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- Laragon, Apache/Nginx, or another local PHP web server
- SQLite or MySQL

## Installation

### Laragon / Windows

1. Place the project inside the Laragon web directory, for example:
   ```text
   D:\laragon\www\web-berita
   ```

2. Install dependencies and create the environment file:
   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   npm install
   ```

3. Configure the database in `.env`.

   For SQLite (the project default):
   ```env
   DB_CONNECTION=sqlite
   SESSION_DRIVER=database
   QUEUE_CONNECTION=database
   CACHE_STORE=database
   ```

   Create the SQLite database file if it does not exist:
   ```powershell
   New-Item -ItemType File database\database.sqlite -Force
   ```

   Alternatively, configure MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=web_berita
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Run the migrations:
   ```powershell
   php artisan migrate
   ```

5. Create the public storage link for uploaded thumbnails:
   ```powershell
   php artisan storage:link
   ```

6. Start the application:
   ```powershell
   composer run dev
   ```

   The development command starts Laravel, the queue listener, log viewer, and Vite. You can also start the servers separately:
   ```powershell
   php artisan serve
   npm run dev
   ```

7. Open `http://127.0.0.1:8000` by default.

## Development Commands

```powershell
# Run the Vite development server
npm run dev

# Create a production frontend build
npm run build

# Run migrations
php artisan migrate

# Reset and rebuild the local database
php artisan migrate:fresh

# Run tests
php artisan test
```

## Main Routes

| Route | Description |
| --- | --- |
| `/` | Public news homepage |
| `/posts/{id}` | Public news detail |
| `/login` | User login |
| `/register` | User registration |
| `/dashboard` | Redirect to post management for authenticated users |
| `/posts` | Post management |
| `/categories` | Category management |
| `/tags` | Tag management |
| `/profile` | User profile management |

## Project Structure

- `app/Http/Controllers` - application controllers
- `app/Models` - Eloquent models
- `database/migrations` - database schema
- `resources/views/users/awal.blade.php` - public homepage
- `resources/views/posts` - news detail and post management views
- `resources/views/categories` - category management views
- `resources/views/tags` - tag management views
- `routes/web.php` - public and authenticated routes

## License

This project uses the Laravel framework, which is licensed under the MIT License.
