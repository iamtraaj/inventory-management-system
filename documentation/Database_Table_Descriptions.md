# Database Table Descriptions

## 1. Users Table

**Table name:** `users`

**Purpose:** Stores the login accounts of system users, including Admin and Staff. It supports authentication, role-based access control, and account activation or deactivation.

### Fields

| Field             | Data Type       | Constraints                 | Description                             |
| ----------------- | --------------- | --------------------------- | --------------------------------------- |
| id                | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique user identifier                  |
| name              | VARCHAR(255)    | NOT NULL                    | User's name                             |
| email             | VARCHAR(255)    | NOT NULL, UNIQUE            | Login email address                     |
| email_verified_at | TIMESTAMP       | NULL                        | Email verification timestamp            |
| password          | VARCHAR(255)    | NOT NULL                    | Hashed user password                    |
| role              | VARCHAR(20)     | NOT NULL, DEFAULT 'staff'   | User role: admin or staff               |
| is_active         | TINYINT(1)      | NOT NULL, DEFAULT 1         | Indicates whether the account is active |
| remember_token    | VARCHAR(100)    | NULL                        | Supports remember-me authentication     |
| created_at        | TIMESTAMP       | NULL                        | Record creation timestamp               |
| updated_at        | TIMESTAMP       | NULL                        | Last update timestamp                   |

### Relationships

- One user can create multiple purchase records.
- One user can create multiple sales records.
- One user can record multiple stock movements.

### Business Rules

- Admin users have access to administrative functions.
- Staff users have restricted access based on their role.
- Only Admin users can manage staff accounts.
- Inactive users cannot log in.
- Passwords are stored as hashes, not plain text.
- User records referenced by purchases, sales, or stock movements cannot be deleted while those references exist.

### Description for Project Report

The `users` table stores the system's user account information. It maintains user identity, login credentials, role information, and account status. The role field supports Admin and Staff access permissions, while the is_active field allows the administrator to enable or disable accounts. The table is also related to purchases, sales, and stock movement records to maintain transaction accountability.

## 2. Categories Table

**Table name:** `categories`

**Purpose:** Stores product categories to organize inventory products into meaningful groups.

### Fields

| Field       | Data Type       | Constraints                 | Description                   |
| ----------- | --------------- | --------------------------- | ----------------------------- |
| id          | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique category identifier    |
| name        | VARCHAR(255)    | NOT NULL, UNIQUE            | Category name                 |
| description | TEXT            | NULL                        | Optional category description |
| created_at  | TIMESTAMP       | NULL                        | Record creation timestamp     |
| updated_at  | TIMESTAMP       | NULL                        | Last update timestamp         |

### Relationships

- One category can contain multiple products.
- Each product belongs to one category through `products.category_id`.

### Business Rules

- Category names must be unique.
- Only Admin users can create, edit, or delete categories.
- Staff users can view categories.
- A category cannot be deleted while products are associated with it.

### Description for Project Report

The `categories` table stores the different product categories used to organize inventory. Each category can be associated with multiple products through the `category_id` foreign key in the products table. The system enforces unique category names and prevents deletion of categories that are currently assigned to products.

## 3. Suppliers Table

**Table name:** `suppliers`

**Purpose:** Stores supplier contact and address information for recording inventory purchases.

### Fields

| Field      | Data Type       | Constraints                 | Description                |
| ---------- | --------------- | --------------------------- | -------------------------- |
| id         | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique supplier identifier |
| name       | VARCHAR(255)    | NOT NULL                    | Supplier or business name  |
| phone      | VARCHAR(255)    | NULL                        | Supplier contact number    |
| email      | VARCHAR(255)    | NULL                        | Supplier email address     |
| address    | TEXT            | NULL                        | Supplier business address  |
| created_at | TIMESTAMP       | NULL                        | Record creation timestamp  |
| updated_at | TIMESTAMP       | NULL                        | Last update timestamp      |

### Relationships

- One supplier can be associated with multiple purchase records.
- Each purchase references a supplier through `purchases.supplier_id`.

### Business Rules

- Only Admin users can create, edit, or delete supplier records.
- Staff users can view supplier information.
- Supplier records can be searched by name, phone number, or email.
- A supplier cannot be deleted while associated purchase records exist.

### Description for Project Report

The `suppliers` table stores information about businesses or individuals from whom the shop purchases inventory. It maintains supplier names, contact numbers, email addresses, and business addresses. The table is linked to the purchases table through the `supplier_id` foreign key, allowing the system to maintain supplier-wise purchase records. The system prevents deletion of suppliers who have associated purchase history.

## 4. Products Table

**Table name:** `products`

**Purpose:** Stores product details, pricing, stock quantities, and reorder levels for inventory management.

### Fields

| Field         | Data Type       | Constraints                 | Description                      |
| ------------- | --------------- | --------------------------- | -------------------------------- |
| id            | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique product identifier        |
| category_id   | BIGINT UNSIGNED | Foreign Key, NOT NULL       | References the product category  |
| name          | VARCHAR(255)    | NOT NULL                    | Product name                     |
| sku           | VARCHAR(255)    | NOT NULL, UNIQUE            | Unique stock keeping unit        |
| cost_price    | DECIMAL(10,2)   | NOT NULL                    | Product purchase cost per unit   |
| sale_price    | DECIMAL(10,2)   | NOT NULL                    | Product selling price per unit   |
| stock_qty     | INT UNSIGNED    | NOT NULL, DEFAULT 0         | Current available stock quantity |
| reorder_level | INT UNSIGNED    | NOT NULL, DEFAULT 0         | Minimum stock threshold          |
| created_at    | TIMESTAMP       | NULL                        | Record creation timestamp        |
| updated_at    | TIMESTAMP       | NULL                        | Last update timestamp            |

### Relationships

- Each product belongs to one category through `category_id`.
- One product can appear in multiple purchase items.
- One product can appear in multiple sale items.
- One product can have multiple stock movement records.

### Business Rules

- Each product must have a valid category.
- SKU values must be unique.
- Cost price and sale price must be greater than zero.
- New products start with zero stock.
- Stock quantities are updated through purchase and sales transactions, not directly through product editing.
- A product is considered low stock when `stock_qty` is less than or equal to `reorder_level`.
- Products with purchase, sales, or stock movement history cannot be deleted.
- Staff users can view products but cannot create, edit, or delete them.

### Description for Project Report

The `products` table stores the main inventory information, including product name, SKU, category, cost price, selling price, available stock quantity, and reorder level. It is connected to the categories table and is also referenced by purchase items, sale items, and stock movement records. The stock quantity is maintained through purchase and sales transactions to ensure inventory accuracy. The reorder level supports low-stock identification and alerts.

## 5. Purchases Table

**Table name:** `purchases`

**Purpose:** Stores purchase transactions made by the shop from suppliers.

### Fields

| Field         | Data Type       | Constraints                   | Description                                   |
| ------------- | --------------- | ----------------------------- | --------------------------------------------- |
| id            | BIGINT UNSIGNED | Primary Key, Auto Increment   | Unique purchase identifier                    |
| supplier_id   | BIGINT UNSIGNED | Foreign Key, NOT NULL         | References the supplier                       |
| user_id       | BIGINT UNSIGNED | Foreign Key, NOT NULL         | References the user who recorded the purchase |
| reference_no  | VARCHAR(255)    | NOT NULL, UNIQUE              | Unique purchase reference number              |
| purchase_date | DATE            | NOT NULL                      | Date of purchase                              |
| total         | DECIMAL(10,2)   | NOT NULL                      | Total purchase amount                         |
| status        | VARCHAR(255)    | NOT NULL, DEFAULT 'completed' | Purchase status                               |
| created_at    | TIMESTAMP       | NULL                          | Record creation timestamp                     |
| updated_at    | TIMESTAMP       | NULL                          | Last update timestamp                         |

### Relationships

- Each purchase belongs to one supplier.
- Each purchase is recorded by one user.
- One purchase contains multiple purchase items.

### Business Rules

- Only Admin users can create and manage purchases.
- A purchase must contain at least one item.
- Purchase totals are calculated by the server.
- Completing a purchase increases the stock quantity of the purchased products.
- Purchases can be cancelled by Admin.
- A purchase cannot be cancelled if reversing it would make any product's stock negative.
- A cancelled purchase cannot be cancelled again.

### Description for Project Report

The `purchases` table stores inventory procurement transactions. It records the supplier, responsible user, purchase reference number, purchase date, total amount, and transaction status. Each purchase can contain multiple items through the purchase_items table. When a purchase is completed, the system increases the stock quantity of the corresponding products.

---

## 6. Purchase Items Table

**Table name:** `purchase_items`

**Purpose:** Stores individual products and quantities included in each purchase transaction.

### Fields

| Field       | Data Type       | Constraints                 | Description                      |
| ----------- | --------------- | --------------------------- | -------------------------------- |
| id          | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique purchase item identifier  |
| purchase_id | BIGINT UNSIGNED | Foreign Key, NOT NULL       | References the purchase          |
| product_id  | BIGINT UNSIGNED | Foreign Key, NOT NULL       | References the product           |
| quantity    | INT UNSIGNED    | NOT NULL                    | Quantity purchased               |
| unit_cost   | DECIMAL(10,2)   | NOT NULL                    | Purchase cost per unit           |
| subtotal    | DECIMAL(10,2)   | NOT NULL                    | Quantity multiplied by unit cost |
| created_at  | TIMESTAMP       | NULL                        | Record creation timestamp        |
| updated_at  | TIMESTAMP       | NULL                        | Last update timestamp            |

### Relationships

- Each purchase item belongs to one purchase.
- Each purchase item references one product.
- A purchase can contain multiple purchase items.
- A product can appear in multiple purchase items.

### Business Rules

- Each purchase item must reference an existing purchase and product.
- Quantity must be at least one.
- Unit cost must be greater than zero.
- Subtotal is calculated by the server.
- Purchase item records preserve the cost at the time of purchase.

### Description for Project Report

The `purchase_items` table stores the product-level details of purchase transactions. It records the purchased product, quantity, unit cost, and subtotal. It connects purchases and products and allows one purchase transaction to contain multiple products.

---

## 7. Sales Table

**Table name:** `sales`

**Purpose:** Stores customer sales transactions and invoice information.

### Fields

| Field         | Data Type       | Constraints                   | Description                               |
| ------------- | --------------- | ----------------------------- | ----------------------------------------- |
| id            | BIGINT UNSIGNED | Primary Key, Auto Increment   | Unique sale identifier                    |
| user_id       | BIGINT UNSIGNED | Foreign Key, NOT NULL         | References the user who recorded the sale |
| invoice_no    | VARCHAR(255)    | NOT NULL, UNIQUE              | Unique invoice number                     |
| customer_name | VARCHAR(255)    | NULL                          | Customer name                             |
| sale_date     | DATE            | NOT NULL                      | Date of sale                              |
| total         | DECIMAL(10,2)   | NOT NULL                      | Total sale amount                         |
| status        | VARCHAR(255)    | NOT NULL, DEFAULT 'completed' | Sale status                               |
| created_at    | TIMESTAMP       | NULL                          | Record creation timestamp                 |
| updated_at    | TIMESTAMP       | NULL                          | Last update timestamp                     |

### Relationships

- Each sale belongs to one user.
- One sale contains multiple sale items.

### Business Rules

- Admin and Staff users can create sales.
- Staff users can view their own sales.
- Admin users can view and manage all sales.
- Each sale must contain at least one item.
- The system checks available stock before completing a sale.
- Sales exceeding available stock are rejected.
- Sale totals are calculated by the server.
- Completing a sale decreases product stock.
- Admin users can cancel completed sales.
- Cancelling a sale restores the sold quantities to stock.
- A cancelled sale cannot be cancelled again.

### Description for Project Report

The `sales` table stores sales transactions and invoice information. It records the invoice number, customer name, responsible user, sale date, total amount, and transaction status. Each sale is associated with multiple sale items. The system reduces product stock when a sale is completed and restores stock when an Admin cancels a sale.

---

## 8. Sale Items Table

**Table name:** `sale_items`

**Purpose:** Stores individual products and quantities included in each sales transaction.

### Fields

| Field      | Data Type       | Constraints                 | Description                       |
| ---------- | --------------- | --------------------------- | --------------------------------- |
| id         | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique sale item identifier       |
| sale_id    | BIGINT UNSIGNED | Foreign Key, NOT NULL       | References the sale               |
| product_id | BIGINT UNSIGNED | Foreign Key, NOT NULL       | References the product            |
| quantity   | INT UNSIGNED    | NOT NULL                    | Quantity sold                     |
| unit_price | DECIMAL(10,2)   | NOT NULL                    | Selling price per unit            |
| subtotal   | DECIMAL(10,2)   | NOT NULL                    | Quantity multiplied by unit price |
| created_at | TIMESTAMP       | NULL                        | Record creation timestamp         |
| updated_at | TIMESTAMP       | NULL                        | Last update timestamp             |

### Relationships

- Each sale item belongs to one sale.
- Each sale item references one product.
- A sale can contain multiple sale items.
- A product can appear in multiple sale items.

### Business Rules

- Each sale item must reference an existing sale and product.
- Quantity must be at least one.
- The unit price is taken from the product's selling price when the sale is recorded.
- Subtotal is calculated by the server.
- Sale item records preserve the selling price at the time of sale.

### Description for Project Report

The `sale_items` table stores the individual product details of sales transactions. It records the product, quantity sold, unit selling price, and subtotal. It connects the sales and products tables and preserves the selling price applicable when the transaction was completed.

---

## 9. Stock Movements Table

**Table name:** `stock_movements`

**Purpose:** Maintains a record of inventory quantity changes caused by purchases, sales, and cancellations.

### Fields

| Field           | Data Type       | Constraints                 | Description                               |
| --------------- | --------------- | --------------------------- | ----------------------------------------- |
| id              | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique stock movement identifier          |
| product_id      | BIGINT UNSIGNED | Foreign Key, NOT NULL       | References the affected product           |
| user_id         | BIGINT UNSIGNED | Foreign Key, NOT NULL       | References the user responsible           |
| type            | VARCHAR(255)    | NOT NULL                    | Type of stock movement                    |
| quantity_change | INT             | NOT NULL                    | Quantity added or deducted                |
| balance_after   | INT UNSIGNED    | NOT NULL                    | Stock balance after the movement          |
| source_type     | VARCHAR(30)     | NOT NULL                    | Identifies the source transaction type    |
| source_id       | BIGINT UNSIGNED | NOT NULL                    | Identifies the related transaction record |
| created_at      | TIMESTAMP       | NULL                        | Record creation timestamp                 |
| updated_at      | TIMESTAMP       | NULL                        | Last update timestamp                     |

### Relationships

- Each stock movement belongs to one product.
- Each stock movement is recorded by one user.
- `source_type` and `source_id` identify the related transaction.

### Business Rules

- Stock movements are recorded when purchase or sales transactions change inventory.
- Positive quantity changes represent stock additions.
- Negative quantity changes represent stock deductions.
- Cancellation movements reverse the original stock change.
- The balance_after field records the resulting stock quantity.
- Stock movements provide an audit history of inventory changes.

### Description for Project Report

The `stock_movements` table maintains an audit trail of inventory changes. It records the affected product, responsible user, movement type, quantity change, resulting stock balance, and source transaction reference. This table supports inventory tracking and helps maintain accountability for stock additions, deductions, and transaction cancellations.

---

# Laravel Framework Tables

The following tables are generated or used by Laravel to support framework functionality. They are not primary business tables of the Inventory and Sales Management System.

## 10. Cache Table

**Table name:** `cache`

**Purpose:** Stores cached application data using Laravel's database cache driver.

| Field      | Data Type    | Constraints | Description                |
| ---------- | ------------ | ----------- | -------------------------- |
| key        | VARCHAR(191) | Primary Key | Unique cache key           |
| value      | MEDIUMTEXT   | NOT NULL    | Cached data                |
| expiration | INT          | NOT NULL    | Cache expiration timestamp |

## 11. Cache Locks Table

**Table name:** `cache_locks`

**Purpose:** Stores database-backed cache locks to prevent conflicting operations.

| Field      | Data Type    | Constraints | Description               |
| ---------- | ------------ | ----------- | ------------------------- |
| key        | VARCHAR(191) | Primary Key | Unique lock key           |
| owner      | VARCHAR(255) | NOT NULL    | Lock owner identifier     |
| expiration | INT          | NOT NULL    | Lock expiration timestamp |

## 12. Failed Jobs Table

**Table name:** `failed_jobs`

**Purpose:** Stores information about queued jobs that failed during execution.

| Field      | Data Type       | Constraints                 | Description                  |
| ---------- | --------------- | --------------------------- | ---------------------------- |
| id         | BIGINT UNSIGNED | Primary Key, Auto Increment | Unique failed job identifier |
| uuid       | VARCHAR(255)    | NOT NULL, UNIQUE            | Unique job identifier        |
| connection | TEXT            | NOT NULL                    | Queue connection             |
| queue      | TEXT            | NOT NULL                    | Queue name                   |
| payload    | LONGTEXT        | NOT NULL                    | Job payload                  |
| exception  | LONGTEXT        | NOT NULL                    | Failure details              |
| failed_at  | TIMESTAMP       | NOT NULL                    | Failure timestamp            |

## 13. Job Batches Table

**Table name:** `job_batches`

**Purpose:** Stores information about batches of queued jobs managed by Laravel.

| Field          | Data Type    | Constraints | Description                  |
| -------------- | ------------ | ----------- | ---------------------------- |
| id             | VARCHAR(191) | Primary Key | Unique batch identifier      |
| name           | VARCHAR(255) | NOT NULL    | Batch name                   |
| total_jobs     | INT          | NOT NULL    | Total jobs in batch          |
| pending_jobs   | INT          | NOT NULL    | Pending jobs                 |
| failed_jobs    | INT          | NOT NULL    | Failed jobs                  |
| failed_job_ids | LONGTEXT     | NOT NULL    | Failed job identifiers       |
| options        | MEDIUMTEXT   | NULL        | Additional batch options     |
| cancelled_at   | INT          | NULL        | Batch cancellation timestamp |
| created_at     | INT          | NOT NULL    | Batch creation timestamp     |
| finished_at    | INT          | NULL        | Batch completion timestamp   |

## 14. Jobs Table

**Table name:** `jobs`

**Purpose:** Stores queued jobs waiting to be processed by Laravel.

| Field        | Data Type        | Constraints                 | Description            |
| ------------ | ---------------- | --------------------------- | ---------------------- |
| id           | BIGINT UNSIGNED  | Primary Key, Auto Increment | Unique job identifier  |
| queue        | VARCHAR(255)     | Indexed, NOT NULL           | Queue name             |
| payload      | LONGTEXT         | NOT NULL                    | Serialized job data    |
| attempts     | TINYINT UNSIGNED | NOT NULL                    | Number of attempts     |
| reserved_at  | INT UNSIGNED     | NULL                        | Reservation timestamp  |
| available_at | INT UNSIGNED     | NOT NULL                    | Availability timestamp |
| created_at   | INT UNSIGNED     | NOT NULL                    | Creation timestamp     |

## 15. Migrations Table

**Table name:** `migrations`

**Purpose:** Tracks database migrations that have already been executed by Laravel.

| Field     | Data Type    | Constraints                 | Description                        |
| --------- | ------------ | --------------------------- | ---------------------------------- |
| id        | INT UNSIGNED | Primary Key, Auto Increment | Unique migration record identifier |
| migration | VARCHAR(255) | NOT NULL                    | Migration file name                |
| batch     | INT          | NOT NULL                    | Migration batch number             |

## 16. Password Reset Tokens Table

**Table name:** `password_reset_tokens`

**Purpose:** Stores tokens used by Laravel's password reset functionality.

| Field      | Data Type    | Constraints | Description              |
| ---------- | ------------ | ----------- | ------------------------ |
| email      | VARCHAR(255) | Primary Key | User email address       |
| token      | VARCHAR(255) | NOT NULL    | Password reset token     |
| created_at | TIMESTAMP    | NULL        | Token creation timestamp |

## 17. Sessions Table

**Table name:** `sessions`

**Purpose:** Stores user session information when Laravel uses database-backed sessions.

| Field         | Data Type       | Constraints       | Description                   |
| ------------- | --------------- | ----------------- | ----------------------------- |
| id            | VARCHAR(255)    | Primary Key       | Unique session identifier     |
| user_id       | BIGINT UNSIGNED | NULL, Indexed     | Associated authenticated user |
| ip_address    | VARCHAR(45)     | NULL              | Session IP address            |
| user_agent    | TEXT            | NULL              | Browser or client information |
| payload       | LONGTEXT        | NOT NULL          | Serialized session data       |
| last_activity | INT             | Indexed, NOT NULL | Last activity timestamp       |

---

## Database Documentation Summary

The database contains 17 tables in total:

- **9 application tables:** users, categories, suppliers, products, purchases, purchase_items, sales, sale_items, and stock_movements.
- **8 Laravel framework tables:** cache, cache_locks, failed_jobs, job_batches, jobs, migrations, password_reset_tokens, and sessions.

The application tables support user management, product categorization, supplier management, purchases, sales, stock control, and inventory movement tracking. The framework tables support Laravel's internal functionality, including caching, sessions, migrations, and job processing.
