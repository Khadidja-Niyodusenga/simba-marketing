# SIMBA Supermarket – Marketing Website

A complete PHP marketing website for SIMBA Supermarket with a public front-end and admin panel.

## Features

- **Public site**: Home, Products (with search & category filter), Promotions, Store locations, Contact form
- **Admin panel**: Dashboard, Products (add/edit/delete with image & category), Promotions, Contact messages, Store info management
- **Security**: Prepared statements, CSRF tokens, secure session handling, safe file uploads
- **Database**: MySQL/MariaDB with categories, products, promotions, messages, store_info, users

## Requirements

- PHP 7.4+ (with mysqli, gd or fileinfo, session)
- MySQL 5.7+ or MariaDB 10.2+
- Web server (Apache with mod_rewrite optional, or XAMPP/WAMP)

## Installation

1. **Clone or copy** the project into your web root (e.g. `htdocs/simba-marketing-website`).

2. **Create the database** and import the schema:
   - Create a database named `simba_marketing_db` (or set `DB_NAME` in environment).
   - Import `database/simba_marketing_db.sql` via phpMyAdmin or CLI:
     ```bash
     mysql -u root -p simba_marketing_db < database/simba_marketing_db.sql
     ```
   - If your `products` table was created **without** a `stock` column, run:
     ```bash
     mysql -u root -p simba_marketing_db < database/migration_add_stock.sql
     ```

3. **Configure the database** (optional):
   - Default: `localhost`, user `root`, no password, database `simba_marketing_db`.
   - To override, set environment variables before starting the server:
     - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`

4. **Create uploads directory** (if not present):
   - The `uploads/` folder is used for product and promotion images. Create it if missing; the app will try to create it when uploading. Ensure the web server can write to it (e.g. `chmod 755 uploads`).

5. **Default admin login** (from the provided SQL):
   - Username: `admin`
   - Password: `password`  
   **Change this password after first login** (e.g. via phpMyAdmin: update `users` with a new `password_hash` from `password_hash('your_new_password', PASSWORD_DEFAULT)`).

## Project structure

```
simba-marketing-website/
├── admin/           # Admin panel (dashboard, products, promotions, messages, store info)
├── assets/          # CSS, JS (Bootstrap)
├── database/        # SQL schema and migration
├── includes/        # config, auth, header, footer, csrf
├── uploads/         # Product and promotion images (create if missing)
├── index.php        # Home
├── products.php     # Public product listing
├── promotions.php   # Public promotions
├── stores.php       # Store locations
├── contact.php      # Contact form
├── login.php        # Admin login
├── logout.php       # Admin logout
└── README.md
```

## Usage

- **Public**: Open `http://localhost/simba-marketing-website/` (or your base URL). Use the menu for Products, Promotions, Stores, Contact.
- **Admin**: Go to **Admin** in the nav (or `/login.php`), log in, then use the Dashboard to manage products, promotions, messages, and store info.

## Security notes

- Use HTTPS in production.
- Set strong admin passwords and restrict access to `/admin/` if possible (e.g. IP or HTTP auth).
- Keep `uploads/` not executable (the included `.htaccess` disallows PHP execution there).
- Do not expose database credentials; use environment variables or a config file outside the web root.

## License

Use as needed for the SIMBA Supermarket project.
