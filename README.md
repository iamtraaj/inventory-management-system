# Inventory and Sales Management System

A web-based inventory and sales management application developed using Laravel 13, PHP 8.3, MySQL 8.4, Bootstrap 5, JavaScript, and Blade.

## 1. Project Overview

This system helps a small shop or distributor manage products, categories, suppliers, purchases, sales, stock levels, invoices, users, and reports.

It provides two user roles:

- **Admin:** Full system management access.
- **Staff:** Access to products, sales, invoices, dashboard, and low-stock information.

## 2. Technology Stack

- Backend: Laravel 13
- Language: PHP 8.3+
- Database: MySQL 8.4
- Frontend: Blade, HTML, CSS, Bootstrap 5, JavaScript
- Development Environment: WAMP
- Version Control: Git

## 3. Main Features

- Login and logout with role-based access control.
- Admin and staff user management.
- Category management.
- Supplier management.
- Product management with SKU and stock levels.
- Purchase recording and automatic stock increases.
- Sales recording and automatic stock deductions.
- Invoice generation and browser printing.
- Low-stock alerts.
- Sales and inventory reports.
- Search, filtering, and pagination.
- Transaction-safe stock updates and stock movement history.

## 4. Requirements

- PHP 8.3 or later
- Composer
- MySQL 8.4
- Node.js and npm
- WAMP or another PHP/MySQL development environment
- Git (optional, for cloning the repository)

Required PHP extensions include PDO, pdo_mysql, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo, and cURL.

## 5. Installation

### Step 1: Clone or copy the project

Place the project folder inside your web development directory.

### Step 2: Install PHP dependencies

```bash
composer install
```

### Step 3: Configure the environment

Copy the example environment file:

```powershell
Copy-Item .env.example .env
```

Open `.env` and configure the application and database settings:

```dotenv
APP_NAME="Inventory Management System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_management
DB_USERNAME=root
DB_PASSWORD=
```

Update the database username and password according to your MySQL configuration.

### Step 4: Generate the application key

```bash
php artisan key:generate
```

### Step 5: Create the database

Using phpMyAdmin or MySQL, create a database named:

`inventory_management`

Use the `utf8mb4` character set and `utf8mb4_unicode_ci` collation.

### Step 6: Run migrations and seed demo data

For a fresh installation, run:

```bash
php artisan migrate:fresh --seed
```

**Warning:** This command drops existing tables and recreates the database. Do not run it on a database containing data you want to preserve.

The database seeder creates the initial administrator, staff accounts, categories, suppliers, products, and demonstration transaction records.

### Step 7: Start the application

```bash
php artisan serve
```

Open the application in a browser:

`http://127.0.0.1:8000`

## 6. Demo Login Credentials

### Administrator

- Email: `admin@inventory.test`
- Password: `Admin@12345`

### Staff

- Email: `staff@inventory.test`
- Password: `Staff@12345`

Additional demonstration staff accounts are created by the database seeder.

**Security note:** These are demonstration credentials. Change passwords and use secure credentials before deploying the application in a real business environment.

## 7. User Roles and Permissions

### Admin

The administrator can:

- Access the administrative dashboard.
- Manage categories, suppliers, and products.
- Record and cancel purchases.
- Create, view, and cancel sales.
- View and print invoices.
- Manage staff accounts.
- View sales and inventory reports.
- View stock valuation and cost prices.

### Staff

Staff members can:

- Access the staff dashboard.
- View products without cost prices.
- View categories and suppliers.
- Create sales.
- View their own sales and invoices.
- View low-stock information.

Staff members cannot access administrative management functions, purchases, reports, or user management.

## 8. Inventory and Stock Management Rules

- Recording a purchase increases the product stock quantity.
- Recording a sale decreases the product stock quantity.
- Sales exceeding available stock are rejected.
- Cancelling a sale restores the sold quantities.
- Cancelling a purchase is prevented if it would result in negative stock.
- Cancelled transactions cannot be cancelled again.
- Transaction totals are calculated on the server.
- Stock updates are performed within database transactions.
- Stock movements are recorded for inventory tracking.
- Completed transaction records are not edited; cancellation and re-entry are used instead.

## 9. Automated Testing

Run the application's automated tests using:

```bash
php artisan test
```

The project also includes manual verification of authentication, role permissions, CRUD operations, purchase and sales workflows, stock calculations, invoice printing, reports, and database integrity.

## 10. Database Backup and Restore

A portable SQL database backup is provided separately:

`inventory_management_final_demo_portable.sql`

To restore it:

1. Create a MySQL database named `inventory_management`.
2. Import the SQL file using phpMyAdmin or the MySQL command line.
3. Configure the `.env` database connection to use that database.

Example MySQL import command:

```bash
mysql -u root -p inventory_management < inventory_management_final_demo_portable.sql
```

Do not run fresh migrations or seeders after importing a complete database backup unless you specifically intend to rebuild the database.

## 11. Important Project Directories

- `app/Models/` — Application models.
- `app/Http/Controllers/` — Application controllers.
- `app/Http/Middleware/` — Role and access-control middleware.
- `database/migrations/` — Database table migrations.
- `database/seeders/` — Demo data seeders.
- `resources/views/` — Blade templates and user interface.
- `routes/web.php` — Web application routes.
- `documentation/` — Project report, database documentation, and user guide.
- `tests/` — Automated tests.

## 12. Project Documentation

The `documentation` directory contains:

- Academic project report.
- Database table descriptions.
- User guide.
- User guide screenshots.

The project also includes an ER diagram in `ER_Diagram.md` and database structure documentation in `database_structure.sql`.

## 13. Scope and Limitations

The system is designed for a small shop or distributor.

The following features are outside the current project scope:

- Online payment gateway integration.
- Barcode hardware integration.
- Multiple branch management.
- Product returns workflow.
- Automated tax engine.
- Email and SMS notifications.
- Mobile application.
- Public API.

## 14. Developer and Academic Use

This application was developed as an academic final-year project to demonstrate inventory management, sales processing, database design, authentication, role-based access control, and web application development using Laravel.

## Demo Login Credentials

The application includes preconfigured demo accounts for testing.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@inventory.test` | `Admin@12345` |
| Staff | `staff@inventory.test` | `Staff@12345` |

**Note:** These are demo credentials for a locally installed application. They are not online login accounts. You must install the project and seed the database before using them.

To create the demo accounts, run:

```bash
php artisan migrate --seed
```

Then start the application:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser and sign in using the credentials above.
