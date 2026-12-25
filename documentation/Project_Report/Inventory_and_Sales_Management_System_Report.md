# INVENTORY AND SALES MANAGEMENT SYSTEM

## Academic Project Report

**Project Title:** Inventory and Sales Management System

**Technology Stack:** Laravel 13, PHP 8.3, MySQL 8.4, Bootstrap 5, JavaScript

**Project Type:** Final Year Academic Project

**Academic Year:** 2026

---

# Table of Contents

1. Introduction
2. Problem Statement
3. Objectives
4. Scope of the Project
5. Existing System
6. Proposed System
7. Feasibility Study
8. System Requirements
9. System Analysis and Design
10. Database Design
11. System Implementation
12. Testing
13. Results and Discussion
14. Limitations
15. Future Enhancements
16. Conclusion
17. References

---

# Chapter 1: Introduction

## 1.1 Background

Inventory and sales management are important activities in retail shops and small distribution businesses. These businesses need to maintain accurate information about products, available stock, suppliers, purchases, and sales. Proper inventory management helps businesses avoid stock shortages, reduce unnecessary purchases, and maintain accurate transaction records.

In many small businesses, inventory and sales records are maintained manually using registers or basic spreadsheet applications. These methods can become difficult to manage as the number of products and transactions increases. Manual record-keeping can also lead to calculation errors, duplicate entries, incorrect stock information, and delays in preparing reports.

The Inventory and Sales Management System is developed as a web-based application to simplify these activities. It provides a centralized platform for managing products, categories, suppliers, purchases, sales, and stock movements.

## 1.2 Project Overview

The Inventory and Sales Management System is a web-based application developed using Laravel 13, PHP 8.3, MySQL 8.4, Bootstrap 5, JavaScript, and Blade templates.

The application provides two user roles: Admin and Staff. Admin users have access to administrative functions, including product management, category management, supplier management, purchase management, staff account management, and reports. Staff users have restricted access to product information, categories, suppliers, dashboard information, and sales operations.

The system automatically updates inventory quantities when purchases and sales are recorded. It also checks available stock before completing a sale and provides low-stock identification based on predefined reorder levels.

## 1.3 Purpose of the Project

The main purpose of this project is to develop a reliable and easy-to-use inventory and sales management application for small shops and distributors.

The application aims to reduce manual record-keeping, improve stock accuracy, simplify purchase and sales operations, and provide organized transaction information. It also helps administrators monitor inventory levels and review business transactions through reports.

## 1.4 Significance of the Project

The system provides several benefits:

- Centralized storage of product, supplier, purchase, and sales information.
- Improved accuracy of inventory records through automatic stock updates.
- Reduced manual calculations during purchase and sales operations.
- Better control over user access through Admin and Staff roles.
- Identification of products that have reached or fallen below their reorder levels.
- Generation of printable sales invoices.
- Availability of sales and inventory reports for administrative review.
- Improved traceability through stock movement records.

## 1.5 Organization of the Report

This report describes the development of the Inventory and Sales Management System. It covers the project objectives, scope, existing and proposed systems, feasibility, requirements, system design, database structure, implementation, testing, results, limitations, future enhancements, and conclusion.

# Chapter 2: Problem Statement

## 2.1 Problem Definition

Small retail shops and distribution businesses need to maintain accurate records of products, suppliers, purchases, sales, and available stock. When these activities are managed manually, maintaining accurate and updated information can become difficult.

Manual inventory and sales management can result in several problems, including incorrect stock calculations, duplicate records, difficulty tracking transactions, and delays in preparing reports.

There is also a need to control access to sensitive business information. For example, staff members may need to record sales and view product information, while administrative functions such as purchasing, product management, and staff account management should remain restricted to authorized users.

The Inventory and Sales Management System addresses these problems by providing a centralized web-based application for managing inventory and sales operations.

## 2.2 Identified Problems

The major problems identified in traditional inventory and sales management are:

1. Manual stock calculations can result in inaccurate inventory records.
2. Product and supplier information may be difficult to organize.
3. Purchase and sales records may be maintained separately.
4. Checking available stock before selling products can be time-consuming.
5. Identifying products that require restocking may be difficult.
6. Preparing sales and inventory reports manually requires additional effort.
7. Lack of role-based access can expose administrative information.
8. Tracking stock additions and deductions can be difficult without transaction history.

## 2.3 Proposed Solution

The proposed system provides a centralized application that manages product information, suppliers, purchases, sales, invoices, and inventory quantities.

It automatically updates stock when purchases and sales are recorded. It also validates stock availability before completing a sale and maintains stock movement records for transaction traceability.

The system provides separate Admin and Staff roles to restrict access to administrative functions.

---

# Chapter 3: Objectives of the Project

## 3.1 Main Objective

The main objective of the Inventory and Sales Management System is to develop a web-based application that simplifies inventory management and sales operations for small shops and distributors.

## 3.2 Specific Objectives

The specific objectives are:

1. To develop a secure login and authentication system.
2. To implement Admin and Staff role-based access control.
3. To provide product category management.
4. To maintain supplier information.
5. To manage product details, pricing, SKU, and reorder levels.
6. To record purchases and automatically increase product stock.
7. To record sales and automatically decrease product stock.
8. To validate available stock before completing sales.
9. To generate printable sales invoices.
10. To identify products that have reached their reorder levels.
11. To provide sales and inventory reports.
12. To maintain stock movement history.
13. To manage staff accounts through the Admin interface.
14. To maintain transaction accuracy using database transactions and validation.

## 3.3 Expected Outcomes

After implementation, the system is expected to provide:

- Organized inventory information.
- Accurate stock quantities.
- Simplified purchase and sales recording.
- Better monitoring of low-stock products.
- Controlled access to administrative functions.
- Printable invoices and reports.
- Improved tracking of inventory changes.

---

# Chapter 4: Scope of the Project

## 4.1 Project Scope

The project focuses on inventory and sales management for a small retail shop or distributor.

It provides the following functional modules:

| Module               | Description                                                                              |
| -------------------- | ---------------------------------------------------------------------------------------- |
| Authentication       | Login, logout, and account status verification                                           |
| Dashboard            | Displays product count, sales information, and low-stock products according to user role |
| Categories           | Manages product categories                                                               |
| Suppliers            | Maintains supplier contact information                                                   |
| Products             | Manages product information, prices, SKU, and reorder levels                             |
| Purchases            | Records supplier purchases and increases stock                                           |
| Sales                | Records customer sales and decreases stock                                               |
| Invoices             | Displays and prints sales invoices                                                       |
| Low-Stock Monitoring | Identifies products at or below their reorder levels                                     |
| Reports              | Provides sales and inventory reports                                                     |
| User Management      | Allows Admin to manage Staff accounts                                                    |
| Stock Movements      | Maintains a record of inventory quantity changes                                         |

## 4.2 User Roles

The system provides two types of users.

### Admin

The Admin has access to administrative operations, including:

- Viewing the administrative dashboard.
- Managing categories.
- Managing suppliers.
- Managing products.
- Recording and cancelling purchases.
- Viewing and managing all sales.
- Cancelling sales.
- Managing Staff accounts.
- Viewing sales reports.
- Viewing inventory reports.
- Viewing product cost information.

### Staff

Staff users have restricted access, including:

- Viewing the Staff dashboard.
- Viewing categories.
- Viewing suppliers.
- Viewing products.
- Creating sales.
- Viewing their own sales and invoices.
- Viewing low-stock information.

Staff users cannot manage products, purchases, staff accounts, or administrative reports. They cannot cancel sales.

## 4.3 Functional Scope

The application supports the following operations:

- Create, view, update, and delete permitted records.
- Search and paginate product, category, and supplier records.
- Record purchases containing multiple products.
- Record sales containing multiple products.
- Automatically calculate purchase and sales totals.
- Update stock quantities through transactions.
- Cancel eligible purchases and sales.
- Print invoices using the browser's print functionality.
- Generate reports using date filters.

## 4.4 Scope Limitations

The following features are outside the current project scope:

1. Online payment gateway integration.
2. Barcode scanner hardware integration.
3. Multiple branch management.
4. Product return management workflow.
5. Advanced tax calculation engine.
6. Email and SMS notifications.
7. Dedicated mobile application.
8. Public API integration.
9. Live analytical charts.

---

# Chapter 5: Existing System

## 5.1 Overview of Existing System

In many small shops, inventory and sales activities are maintained using handwritten registers, spreadsheets, or basic record-keeping applications.

These methods may be sufficient when the number of products and daily transactions is small. However, as business operations increase, maintaining accurate records becomes more difficult.

## 5.2 Limitations of Existing System

The common limitations include:

- Manual calculation of purchase and sales totals.
- Difficulty maintaining updated stock quantities.
- Increased possibility of human error.
- Difficulty identifying low-stock products.
- Separate records for purchases and sales.
- Time-consuming report preparation.
- Limited access control.
- Difficulty tracking previous inventory changes.

## 5.3 Need for an Improved System

A centralized computerized system can reduce repetitive manual work and improve record organization.

The proposed application provides automatic stock calculations, transaction records, role-based access, invoice printing, and reporting facilities.

---

# Chapter 6: Proposed System

## 6.1 Overview

The proposed Inventory and Sales Management System is a browser-based application developed using Laravel 13 and MySQL 8.4.

It provides a centralized interface for managing inventory and sales activities.

The application uses a relational database to maintain product, category, supplier, purchase, sales, user, and stock movement information.

## 6.2 Major Features

### 6.2.1 Authentication

The system provides login and logout functionality. It verifies user credentials and account status before granting access.

### 6.2.2 Role-Based Access Control

The application separates administrative and staff permissions using Admin and Staff roles.

### 6.2.3 Category Management

Admin users can create, update, view, and delete categories. A category cannot be deleted if products are associated with it.

### 6.2.4 Supplier Management

Admin users can manage supplier details, including name, phone number, email, and address.

Supplier records associated with purchase history cannot be deleted.

### 6.2.5 Product Management

The system maintains:

- Product name.
- SKU.
- Category.
- Cost price.
- Selling price.
- Available stock quantity.
- Reorder level.

Stock quantities are maintained through purchase and sales operations rather than direct product editing.

### 6.2.6 Purchase Management

Admin users can record purchases from suppliers. A purchase can contain multiple products.

When a purchase is completed, the system increases the stock quantity of the purchased products.

### 6.2.7 Sales Management

Admin and Staff users can record sales containing multiple products.

Before completing a sale, the system checks whether sufficient stock is available. If the requested quantity exceeds available stock, the transaction is rejected.

### 6.2.8 Invoice Generation

The system generates invoice details for completed sales. Users can print invoices using the browser's print functionality or save them as PDF through the browser.

### 6.2.9 Low-Stock Monitoring

Products are identified as low stock when their available quantity is less than or equal to their configured reorder level.

### 6.2.10 Reports

Admin users can access:

- Sales reports filtered by date range.
- Inventory reports.
- Low-stock product information.

### 6.2.11 Stock Movement Tracking

The system records stock additions, deductions, and cancellation-related movements to maintain an inventory audit trail.

## 6.3 Advantages of the Proposed System

- Centralized data management.
- Automatic stock updates.
- Improved transaction accuracy.
- Role-based access restrictions.
- Easier product and supplier management.
- Printable sales invoices.
- Low-stock identification.
- Sales and inventory reporting.
- Stock movement history.

---

# Chapter 7: Feasibility Study

## 7.1 Technical Feasibility

The project is technically feasible because it uses established web development technologies.

The application is developed using:

- Laravel 13.
- PHP 8.3.
- MySQL 8.4.
- HTML.
- CSS.
- Bootstrap 5.
- JavaScript.
- Blade templating engine.

The development environment uses WAMP, Composer, Node.js, npm, Git, and Visual Studio Code.

These technologies support application development, database management, interface design, and version control.

## 7.2 Economic Feasibility

The project uses open-source development technologies, reducing software licensing costs.

The application can be developed and tested on a standard Windows computer using the local WAMP environment.

Therefore, the development cost is relatively low compared with commercial inventory management software.

## 7.3 Operational Feasibility

The system provides a web-based interface with separate dashboards and permissions for Admin and Staff users.

Common operations such as adding products, recording purchases, creating sales, and printing invoices can be performed through the application interface.

The system is designed for small shops and distributors with basic computer operating knowledge.

## 7.4 Schedule Feasibility

The project follows a planned development schedule covering environment setup, database design, authentication, management modules, transaction processing, reports, testing, documentation, and final submission.

---

# Chapter 8: System Requirements

## 8.1 Hardware Requirements

The following hardware configuration is suitable for local development and testing.

| Component     | Minimum Requirement                                          |
| ------------- | ------------------------------------------------------------ |
| Processor     | Dual-core processor                                          |
| RAM           | 4 GB                                                         |
| Storage       | 10 GB available space                                        |
| Display       | Standard monitor                                             |
| Input Devices | Keyboard and mouse                                           |
| Network       | Internet connection for initial setup and external resources |

## 8.2 Software Requirements

| Software                   | Version / Description |
| -------------------------- | --------------------- |
| Operating System           | Windows 11            |
| Web Server Environment     | WAMP                  |
| PHP                        | 8.3                   |
| Framework                  | Laravel 13            |
| Database                   | MySQL 8.4             |
| Frontend Framework         | Bootstrap 5           |
| Scripting Language         | JavaScript            |
| Template Engine            | Blade                 |
| Dependency Manager         | Composer              |
| JavaScript Package Manager | npm                   |
| Code Editor                | Visual Studio Code    |
| Version Control            | Git                   |
| Browser                    | Modern web browser    |

## 8.3 Functional Requirements

The system must provide the following functionality:

1. Users must be able to log in and log out.
2. Inactive users must not be allowed to log in.
3. The system must enforce Admin and Staff permissions.
4. Admin users must be able to manage categories.
5. Admin users must be able to manage suppliers.
6. Admin users must be able to manage products.
7. Admin users must be able to record purchases.
8. Admin and Staff users must be able to record sales.
9. The system must update stock after completed purchases and sales.
10. The system must reject sales exceeding available stock.
11. The system must generate printable invoices.
12. The system must identify low-stock products.
13. Admin users must be able to view sales and inventory reports.
14. Admin users must be able to manage Staff accounts.
15. The system must maintain stock movement records.

## 8.4 Non-Functional Requirements

### Security

- Authentication is required for protected application pages.
- Role-based middleware restricts access to administrative functions.
- Passwords are stored using hashing.
- Input validation is performed before saving records.
- Inactive accounts are prevented from accessing the application.

### Reliability

- Database transactions are used for purchase and sales operations.
- Stock records are updated consistently.
- Transaction cancellation is protected against repeated execution.
- Stock changes are recorded in the stock movement table.

### Usability

- The application uses a browser-based interface.
- Forms provide validation feedback.
- Search and pagination support record navigation.
- Invoices and reports provide print-friendly layouts.

### Maintainability

- Laravel follows an organized MVC architecture.
- Database migrations maintain the database structure.
- Git provides version control.
- Models, controllers, and Blade views separate application responsibilities.

### Performance

- Database queries are used to retrieve application records.
- Pagination limits the number of records displayed per page.
- Database indexes and foreign keys support data retrieval and integrity.

---

# End of Part 1

# Chapter 9: System Analysis and Design

## 9.1 System Architecture

The Inventory and Sales Management System follows the Model-View-Controller (MVC) architectural pattern provided by Laravel.

The MVC architecture separates the application into three major components:

### Model

Models interact with the database and represent application entities.

The project includes models such as:

- User
- Category
- Supplier
- Product
- Purchase
- PurchaseItem
- Sale
- SaleItem
- StockMovement

### View

Views display application information to users through Blade templates.

The views provide interfaces for dashboards, forms, tables, invoices, and reports.

### Controller

Controllers handle application requests, validation, business logic, and communication between models and views.

The project includes controllers for authentication, dashboards, categories, suppliers, products, purchases, sales, users, and reports.

## 9.2 Application Architecture Flow

The application follows this general request-processing flow:

1. A user accesses the application through a web browser.
2. Laravel receives the HTTP request.
3. Authentication middleware verifies the user's login status.
4. Role middleware checks access permissions where required.
5. The appropriate controller processes the request.
6. The controller interacts with models and the MySQL database.
7. The application returns a Blade view or redirects the user.

## 9.3 System Flow Diagram

```mermaid
flowchart TD
    A[User] --> B[Web Browser]
    B --> C[Laravel Application]
    C --> D{Authenticated?}
    D -->|No| E[Login Page]
    E --> C
    D -->|Yes| F{User Role}
    F -->|Admin| G[Admin Dashboard]
    F -->|Staff| H[Staff Dashboard]
    G --> I[Administrative Modules]
    H --> J[Staff Modules]
    I --> K[Database]
    J --> K
    K --> L[Response to User]
```

## 9.4 Data Flow

The application handles different types of data:

- User authentication data.
- Product and category information.
- Supplier information.
- Purchase transaction data.
- Sales and invoice data.
- Inventory quantity changes.
- Report data.

Purchase and sales operations update inventory quantities and create corresponding stock movement records.

## 9.5 Purchase Process Flow

1. Admin opens the purchase module.
2. Admin selects a supplier.
3. Admin adds one or more products.
4. The system validates the submitted information.
5. The system starts a database transaction.
6. Product records are locked for stock updates.
7. Purchase details and purchase items are saved.
8. Product stock quantities are increased.
9. Stock movement records are created.
10. The purchase total is calculated and saved.
11. The transaction is committed.

## 9.6 Sales Process Flow

1. Admin or Staff opens the sales module.
2. The user enters customer information.
3. The user selects products and quantities.
4. The system validates the submitted information.
5. The system starts a database transaction.
6. Product records are locked.
7. The system checks available stock.
8. If stock is insufficient, the operation is rejected.
9. If stock is sufficient, the sale and sale items are saved.
10. Product stock quantities are decreased.
11. Stock movement records are created.
12. The sale total is calculated and saved.
13. The transaction is committed.
14. The invoice becomes available for viewing and printing.

# Chapter 10: Database Design

## 10.1 Database Overview

The project uses MySQL 8.4 as its relational database management system.

The database is named `inventory_management`.

It contains 17 tables:

- 9 application tables.
- 8 Laravel framework tables.

The application tables store business information, while the framework tables support Laravel's internal operations.

## 10.2 Application Database Tables

| No. | Table Name      | Purpose                                       |
| --- | --------------- | --------------------------------------------- |
| 1   | users           | Stores Admin and Staff account information    |
| 2   | categories      | Stores product categories                     |
| 3   | suppliers       | Stores supplier information                   |
| 4   | products        | Stores product details and stock quantities   |
| 5   | purchases       | Stores purchase transactions                  |
| 6   | purchase_items  | Stores individual purchase products           |
| 7   | sales           | Stores sales transactions and invoice details |
| 8   | sale_items      | Stores individual sale products               |
| 9   | stock_movements | Records inventory quantity changes            |

## 10.3 Entity Relationship Diagram

The following ER diagram represents the relationships between the application tables.

```mermaid
erDiagram
    USERS ||--o{ PURCHASES : creates
    USERS ||--o{ SALES : creates
    USERS ||--o{ STOCK_MOVEMENTS : records

    CATEGORIES ||--o{ PRODUCTS : contains
    SUPPLIERS ||--o{ PURCHASES : supplies

    PURCHASES ||--|{ PURCHASE_ITEMS : contains
    PRODUCTS ||--o{ PURCHASE_ITEMS : included_in

    SALES ||--|{ SALE_ITEMS : contains
    PRODUCTS ||--o{ SALE_ITEMS : included_in

    PRODUCTS ||--o{ STOCK_MOVEMENTS : has
```

## 10.4 Primary Keys

Each application table uses a primary key named `id`.

The primary key uniquely identifies each record.

## 10.5 Foreign Keys

The database uses foreign keys to establish relationships and maintain referential integrity.

| Table           | Foreign Key | Referenced Table |
| --------------- | ----------- | ---------------- |
| products        | category_id | categories.id    |
| purchases       | supplier_id | suppliers.id     |
| purchases       | user_id     | users.id         |
| purchase_items  | purchase_id | purchases.id     |
| purchase_items  | product_id  | products.id      |
| sales           | user_id     | users.id         |
| sale_items      | sale_id     | sales.id         |
| sale_items      | product_id  | products.id      |
| stock_movements | product_id  | products.id      |
| stock_movements | user_id     | users.id         |

## 10.6 Data Types and Constraints

The database uses appropriate data types for different information:

- BIGINT UNSIGNED for primary and foreign key identifiers.
- VARCHAR for names, emails, SKU values, and references.
- DECIMAL(10,2) for monetary values.
- INT UNSIGNED for stock quantities and item quantities.
- DATE for purchase and sales dates.
- TIMESTAMP for record creation and modification times.
- TEXT for longer descriptions and addresses.

Unique constraints prevent duplicate email addresses, SKUs, purchase reference numbers, and invoice numbers.

Foreign key constraints help prevent deletion of records that are referenced by transaction history.

## 10.7 Inventory Data Integrity

Inventory accuracy is maintained through transaction processing.

The stock calculation rules are:

**Purchase:**

New Stock = Previous Stock + Purchased Quantity

**Sale:**

New Stock = Previous Stock - Sold Quantity

**Sale Cancellation:**

Restored Stock = Previous Stock + Cancelled Sale Quantity

**Purchase Cancellation:**

Restored Stock = Previous Stock - Cancelled Purchase Quantity

The application checks whether purchase cancellation would result in negative stock. If so, cancellation is rejected.

Purchase and sales operations use database transactions and product row locking to help prevent inconsistent inventory updates.

## 10.8 Database Documentation

Detailed descriptions of all database tables are maintained in:

`documentation/Database_Table_Descriptions.md`

The database structure export is maintained in:

`database_structure.sql`

The ER diagram is also maintained separately in:

`ER_Diagram.md`

---

# Chapter 11: System Implementation

## 11.1 Development Environment

The application was developed using the following environment:

| Component                  | Technology         |
| -------------------------- | ------------------ |
| Operating System           | Windows 11         |
| Local Server               | WAMP               |
| Backend Language           | PHP 8.3            |
| Framework                  | Laravel 13         |
| Database                   | MySQL 8.4          |
| Frontend Framework         | Bootstrap 5        |
| Scripting                  | JavaScript         |
| Template Engine            | Blade              |
| Package Manager            | Composer           |
| JavaScript Package Manager | npm                |
| Version Control            | Git                |
| Code Editor                | Visual Studio Code |

## 11.2 Authentication Implementation

The authentication module provides login and logout functionality.

The application validates user credentials and checks account activation status.

After successful authentication:

- Admin users are redirected to the Admin dashboard.
- Staff users are redirected to the Staff dashboard.

Inactive accounts are prevented from logging in.

## 11.3 Role-Based Access Implementation

The system uses Laravel middleware to restrict access based on user roles.

The Admin role provides access to administrative modules.

The Staff role provides restricted access to sales and permitted read-only modules.

Protected routes verify authentication and role permissions before processing requests.

## 11.4 Category Implementation

The category module allows Admin users to manage product categories.

The system supports:

- Adding categories.
- Editing categories.
- Viewing categories.
- Searching categories.
- Paginating category records.
- Preventing duplicate category names.
- Blocking deletion when products are associated with a category.

## 11.5 Supplier Implementation

The supplier module maintains supplier names and contact information.

Admin users can add, edit, search, and delete eligible supplier records.

Supplier deletion is blocked when purchase records are associated with the supplier.

## 11.6 Product Implementation

The product module maintains:

- Product name.
- SKU.
- Category.
- Cost price.
- Selling price.
- Stock quantity.
- Reorder level.

The system validates product information and prevents duplicate SKUs.

New products begin with zero stock.

Stock quantities are not directly editable through the product management form.

Cost prices are restricted to Admin users.

## 11.7 Purchase Implementation

The purchase module allows Admin users to record purchases from suppliers.

Multiple products can be included in one purchase.

The application calculates purchase totals on the server and updates stock quantities after successful transaction processing.

The system also supports purchase cancellation with stock validation and movement history.

## 11.8 Sales Implementation

The sales module allows Admin and Staff users to record customer sales.

Multiple products can be included in a sale.

The application checks available stock before completing the transaction.

Selling prices and totals are calculated using server-side product information rather than relying on submitted browser values.

Completed sales decrease stock quantities.

Admin users can cancel sales, which restores the sold quantities.

Staff users can view their own sales but cannot cancel them.

## 11.9 Invoice Implementation

The invoice module displays:

- Invoice number.
- Sale date.
- Customer name, when provided.
- User responsible for the sale.
- Product names and SKUs.
- Quantities.
- Unit prices.
- Subtotals.
- Grand total.
- Transaction status.

Invoices use a print-friendly Blade view and the browser's print functionality.

## 11.10 Dashboard Implementation

The Admin dashboard displays:

- Total product count.
- Today's completed sales.
- Current stock value.
- Low-stock products.

The Staff dashboard displays permitted operational information without exposing product cost values or stock valuation.

## 11.11 Reports Implementation

The reporting module provides:

- Sales reports filtered by date range.
- Completed sales and revenue totals.
- Inventory reports.
- Low-stock product information.

Cancelled sales are excluded from completed sales revenue calculations.

## 11.12 User Management Implementation

Admin users can:

- Create Staff accounts.
- Edit Staff account details.
- Update Staff passwords.
- Activate Staff accounts.
- Deactivate Staff accounts.

The system prevents administrative users from managing protected Admin accounts through Staff management operations.

## 11.13 Stock Movement Implementation

The stock movement module records inventory changes.

Each movement contains information about:

- Product.
- User responsible.
- Movement type.
- Quantity change.
- Resulting stock balance.
- Source transaction type.
- Source transaction identifier.

This supports traceability of inventory operations.

---

# Chapter 12: Testing

## 12.1 Introduction

Testing is performed to verify that the application behaves correctly and that its major modules operate according to the defined requirements.

The project uses automated Laravel tests and manual functional testing.

## 12.2 Testing Methods

### Functional Testing

Functional testing verifies individual application operations, including login, product management, purchases, sales, invoices, and reports.

### Validation Testing

Validation testing checks whether invalid inputs are rejected.

Examples include duplicate SKUs, invalid prices, missing required fields, and insufficient stock quantities.

### Access Control Testing

Access control testing verifies that Admin and Staff users can access only their permitted functions.

### Database Integrity Testing

Database integrity testing verifies that stock quantities and transaction records remain consistent.

### Integration Testing

Integration testing verifies that connected modules work together, especially purchases, sales, products, and stock movements.

## 12.3 Functional Test Cases

| Test ID | Test Scenario                          | Expected Result                    | Status |
| ------- | -------------------------------------- | ---------------------------------- | ------ |
| TC-01   | Admin login with valid credentials     | Admin dashboard opens              | Passed |
| TC-02   | Staff login with valid credentials     | Staff dashboard opens              | Passed |
| TC-03   | Access dashboard without login         | Redirects to login                 | Passed |
| TC-04   | Inactive user login                    | Login rejected                     | Passed |
| TC-05   | Staff accesses Admin dashboard         | Access denied                      | Passed |
| TC-06   | Create a category                      | Category saved                     | Passed |
| TC-07   | Duplicate category name                | Validation error                   | Passed |
| TC-08   | Delete category with products          | Deletion blocked                   | Passed |
| TC-09   | Create a supplier                      | Supplier saved                     | Passed |
| TC-10   | Delete supplier with purchases         | Deletion blocked                   | Passed |
| TC-11   | Create a product                       | Product saved with zero stock      | Passed |
| TC-12   | Duplicate SKU                          | Validation error                   | Passed |
| TC-13   | Negative product cost                  | Validation error                   | Passed |
| TC-14   | Search product by SKU                  | Matching product displayed         | Passed |
| TC-15   | Record a purchase                      | Purchase saved and stock increased | Passed |
| TC-16   | Record multiple purchase items         | All items and totals saved         | Passed |
| TC-17   | Cancel purchase                        | Stock reversed correctly           | Passed |
| TC-18   | Cancel purchase causing negative stock | Cancellation rejected              | Passed |
| TC-19   | Record a sale                          | Sale saved and stock decreased     | Passed |
| TC-20   | Sell more than available stock         | Sale rejected                      | Passed |
| TC-21   | Cancel a sale                          | Stock restored correctly           | Passed |
| TC-22   | Cancel an already cancelled sale       | Repeated cancellation prevented    | Passed |
| TC-23   | Staff views own sales                  | Own sales displayed                | Passed |
| TC-24   | Staff opens another user's invoice     | Access denied                      | Passed |
| TC-25   | Staff attempts sale cancellation       | Not permitted                      | Passed |
| TC-26   | Admin views sales report               | Completed sales displayed          | Passed |
| TC-27   | Cancelled sale in sales report         | Excluded from completed revenue    | Passed |
| TC-28   | Staff accesses reports                 | Access denied                      | Passed |
| TC-29   | Print invoice                          | Print-friendly invoice displayed   | Passed |
| TC-30   | Deactivate Staff account               | Account login blocked              | Passed |

## 12.4 Inventory Calculation Testing

The following stock calculation tests were performed:

| Operation                           | Stock Before | Quantity | Stock After |
| ----------------------------------- | -----------: | -------: | ----------: |
| Purchase                            |           25 |      +20 |          45 |
| Sale                                |           45 |       -2 |          43 |
| Sale cancellation                   |           43 |       +2 |          45 |
| Multi-item purchase: USB Keyboard   |           18 |       +5 |          23 |
| Multi-item purchase: A4 Notebook    |           50 |      +10 |          60 |
| Purchase cancellation: USB Keyboard |           23 |       -5 |          18 |
| Purchase cancellation: A4 Notebook  |           60 |      -10 |          50 |

The application also rejected a sale when the requested quantity exceeded available stock.

## 12.5 Automated Testing

Laravel's automated test suite was executed using:

`php artisan test`

The default feature test was updated to verify that unauthenticated users are redirected to the login page.

The automated test execution completed successfully:

- 2 tests passed.
- 3 assertions passed.

## 12.6 Testing Result

The performed manual and automated tests confirmed the core functionality of authentication, role restrictions, product management, purchase processing, sales processing, inventory updates, invoice printing, and reporting.

The test cases listed above reflect the development testing performed on the application.

---

# Chapter 13: Results and Discussion

## 13.1 Results

The Inventory and Sales Management System was developed successfully as a Laravel-based web application.

The implemented modules provide the following capabilities:

- User authentication and role-based access.
- Category and supplier management.
- Product management.
- Purchase recording.
- Sales recording.
- Automatic stock updates.
- Printable sales invoices.
- Low-stock identification.
- Sales and inventory reports.
- Staff account management.
- Stock movement recording.

## 13.2 Discussion

The application provides a centralized approach to inventory and sales management.

Purchase transactions increase stock quantities, while completed sales decrease stock quantities.

The stock validation mechanism prevents the completion of sales that exceed available inventory.

The use of database transactions and row locking supports consistent inventory updates during purchase and sales operations.

Role-based permissions restrict access to administrative features and protect sensitive information such as product cost prices and inventory valuation.

The reporting module provides administrators with transaction and inventory information that can support business monitoring.

## 13.3 Project Outcome

The project demonstrates the use of a modern PHP framework, relational database design, authentication, middleware, MVC architecture, transaction processing, validation, and browser-based interface development.

It provides a foundation for managing common inventory and sales activities in a small retail business.

---

# Chapter 14: Limitations

The current version of the system has the following limitations:

1. The system is designed for a single shop or business location.
2. Online payment gateway integration is not included.
3. Barcode scanner hardware integration is not included.
4. Product return management is not implemented.
5. Advanced tax calculation is outside the project scope.
6. Automated email and SMS notifications are not included.
7. The application does not provide a dedicated Android or iOS mobile application.
8. Public API integration is not included.
9. Advanced live analytical dashboards are not included.
10. The current invoice printing process uses the browser's print functionality.

These limitations are consistent with the defined scope of the academic project.

---

# Chapter 15: Future Enhancements

The application can be extended in future versions with the following features:

## 15.1 Barcode Integration

Barcode scanning can be added to simplify product identification and sales entry.

## 15.2 Multiple Branch Management

Support for multiple shop locations can be introduced with branch-wise inventory and reporting.

## 15.3 Payment Gateway Integration

Online payment processing can be integrated to support digital customer payments.

## 15.4 Product Return Management

A return management module can be developed to record returned products and apply appropriate stock adjustments.

## 15.5 Advanced Analytics

Interactive charts and analytical dashboards can be added to provide deeper insight into sales performance and inventory trends.

## 15.6 Email and SMS Notifications

Automated notifications can be introduced for low-stock alerts, transaction updates, and other important events.

## 15.7 Mobile Application

A dedicated mobile application can be developed to provide access to selected inventory and sales operations through smartphones.

## 15.8 Advanced Reporting

Additional reports can be developed for profit analysis, supplier performance, customer purchase history, and product sales trends.

---

# Chapter 16: Conclusion

The Inventory and Sales Management System was developed to provide a centralized web-based solution for managing inventory and sales activities in a small shop or distribution business.

The application uses Laravel 13, PHP 8.3, MySQL 8.4, Bootstrap 5, JavaScript, and Blade templates.

It provides modules for authentication, role-based access, category management, supplier management, product management, purchase processing, sales processing, invoice printing, low-stock monitoring, reporting, and staff account management.

The system automatically updates product stock quantities when purchases and sales are completed. It also validates stock availability before completing sales and maintains stock movement records to support inventory traceability.

The application separates Admin and Staff permissions to protect administrative functions and sensitive business information.

Development and testing demonstrated the integration of database design, MVC architecture, authentication, validation, transaction processing, and web interface development.

Overall, the project provides a functional foundation for inventory and sales management and demonstrates the practical application of modern web development technologies.

---

# Chapter 17: References

The following resources were used as technical references during the development of the project.

1. Laravel Documentation. https://laravel.com/docs
2. PHP Documentation. https://www.php.net/docs.php
3. MySQL Reference Manual. https://dev.mysql.com/doc/
4. Bootstrap Documentation. https://getbootstrap.com/docs/
5. JavaScript Documentation - MDN Web Docs. https://developer.mozilla.org/en-US/docs/Web/JavaScript
6. Composer Documentation. https://getcomposer.org/doc/
7. Git Documentation. https://git-scm.com/doc/

---

# End of Academic Project Report
