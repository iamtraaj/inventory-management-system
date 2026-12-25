# User Guide

## Inventory and Sales Management System

**Project:** Inventory and Sales Management System  
**Framework:** Laravel 13  
**Backend:** PHP 8.3  
**Database:** MySQL 8.4  
**Frontend:** Bootstrap 5, JavaScript and Blade

---

# 1. Introduction

## 1.1 Purpose of This Guide

This user guide explains how to use the Inventory and Sales Management System.

It provides instructions for logging in, managing products, recording purchases, processing sales, printing invoices, monitoring stock, and generating reports.

The guide covers two user roles:

- Admin
- Staff

## 1.2 System Overview

The Inventory and Sales Management System is a web-based application designed to manage inventory and sales activities in a small shop or distribution business.

The system provides the following features:

- User authentication.
- Role-based access control.
- Category management.
- Supplier management.
- Product management.
- Purchase management.
- Sales management.
- Invoice printing.
- Low-stock monitoring.
- Sales and inventory reports.
- Staff account management.

## 1.3 User Roles

### Admin

The Admin has access to all administrative functions, including:

- Dashboard.
- Category management.
- Supplier management.
- Product management.
- Purchase management.
- Sales management.
- Sales reports.
- Inventory reports.
- Staff account management.

### Staff

Staff users have restricted access to operational functions.

They can:

- View the Staff dashboard.
- View categories.
- View suppliers.
- View products.
- Create sales.
- View their own sales.
- View and print their own invoices.
- View low-stock information.

Staff users cannot access administrative functions such as purchases, reports, and staff account management.

---

# 2. System Requirements

The following software is required to run the application locally.

| Component        | Requirement             |
| ---------------- | ----------------------- |
| Operating System | Windows 11              |
| Local Server     | WAMP                    |
| PHP              | 8.3 or higher           |
| Database         | MySQL 8.4               |
| Framework        | Laravel 13              |
| Composer         | Installed               |
| Node.js          | Installed               |
| Web Browser      | Chrome, Edge or Firefox |
| Code Editor      | Visual Studio Code      |

---

# 3. Starting the Application

## 3.1 Start WAMP Server

1. Open WAMP Server.
2. Wait until the WAMP tray icon becomes green.
3. Confirm that Apache and MySQL services are running.
4. Open a web browser.

## 3.2 Open the Project Folder

The project is located at:

`C:\wamp64\www\Inventory Management Project`

Open this folder in Visual Studio Code.

## 3.3 Start Laravel Development Server

Open the VS Code integrated terminal and navigate to the project directory.

If PHP 8.3 is not already first in the terminal PATH, execute:

```powershell
$env:Path = "C:\wamp64\bin\php\php8.3.28;" + $env:Path
```

Check the PHP version:

```powershell
php -v
```

Start the Laravel server:

```powershell
php artisan serve
```

Open the following address in the browser:

`http://127.0.0.1:8000`

The application login page should appear.

---

# 4. Login and Logout

## 4.1 Login

1. Open `http://127.0.0.1:8000`.
2. Enter your registered email address.
3. Enter your password.
4. Click the Login button.
5. The system redirects you to the appropriate dashboard.

**Screenshot 1: Login Page**

![Login Page](screenshots/login-page.png)

## 4.2 Demo Login Credentials

The following accounts are provided for demonstration.

| Role  | Email                | Password    |
| ----- | -------------------- | ----------- |
| Admin | admin@inventory.test | Admin@12345 |
| Staff | staff@inventory.test | Staff@12345 |

These are development demonstration credentials. Change them before using the application with real business data.

## 4.3 Logout

1. Locate the Logout option in the navigation bar.
2. Click Logout.
3. The system ends the current session.
4. The login page appears.

**Screenshot 2: Logout Option**

![Logout Option](screenshots/admin-dashboard.png)

## 4.4 Inactive Account

If an Admin deactivates a Staff account, that account cannot log in.

The system displays an appropriate error message when an inactive account attempts to authenticate.

---

# 5. Admin Dashboard

After successful Admin login, the Admin dashboard appears.

The dashboard displays important business information.

## 5.1 Dashboard Information

The Admin dashboard provides:

- Total number of products.
- Today's completed sales.
- Current stock value.
- Low-stock product list.

## 5.2 Low-Stock Information

The system identifies products whose available stock quantity is less than or equal to their reorder level.

These products are displayed with a low-stock indicator.

**Screenshot 3: Admin Dashboard**

![Admin Dashboard](screenshots/admin-dashboard.png)

---

# 6. Staff Dashboard

After successful Staff login, the Staff dashboard appears.

It displays operational information permitted for Staff users.

## 6.1 Dashboard Information

The Staff dashboard displays:

- Total number of products.
- Low-stock products.

Staff users do not have access to stock valuation or product cost information.

**Screenshot 4: Staff Dashboard**

![Staff Dashboard](screenshots/staff-dashboard.png)

---

# 7. Category Management

Category management is available to Admin users.

Staff users can view categories but cannot create, edit, or delete them.

## 7.1 View Categories

1. Log in as Admin or Staff.
2. Select Categories from the navigation bar.
3. The category listing appears.
4. Use the search field to find a category.

**Screenshot 5: Category Listing**

![Category Listing](screenshots/categories-list.png)

## 7.2 Add a Category

1. Log in as Admin.
2. Open Categories.
3. Click Add Category.
4. Enter the category name.
5. Enter an optional description.
6. Click Save.

The system validates the submitted information and saves the category.

**Screenshot 6: Add Category**

![Add Category](screenshots/category-create.png)

## 7.3 Edit a Category

1. Open the category listing.
2. Locate the required category.
3. Click Edit.
4. Modify the category information.
5. Click Update.

## 7.4 Delete a Category

1. Locate the category.
2. Click Delete.
3. Confirm the deletion if prompted.

A category cannot be deleted when products are associated with it.

---

# 8. Supplier Management

Supplier management is available to Admin users.

Staff users can view supplier information but cannot modify it.

## 8.1 View Suppliers

1. Select Suppliers from the navigation bar.
2. The supplier listing appears.
3. Search using supplier name, phone number, or email address.

**Screenshot 7: Supplier Listing**

![Supplier Listing](screenshots/suppliers-list.png)

## 8.2 Add a Supplier

1. Open Suppliers.
2. Click Add Supplier.
3. Enter the supplier name.
4. Enter the phone number.
5. Enter the email address, if available.
6. Enter the address, if available.
7. Click Save.

**Screenshot 8: Add Supplier**

![Add Supplier](screenshots/supplier-create.png)

## 8.3 Edit a Supplier

1. Find the supplier in the listing.
2. Click Edit.
3. Update the required information.
4. Click Update.

## 8.4 Delete a Supplier

1. Locate the supplier.
2. Click Delete.
3. Confirm the operation if prompted.

A supplier cannot be deleted if purchase transactions are associated with that supplier.

---

# 9. Product Management

Product management is available to Admin users.

Staff users can view products but cannot create, edit, or delete them.

## 9.1 View Products

1. Select Products from the navigation bar.
2. The product listing appears.
3. Search using product name or SKU.
4. Use the category filter to narrow the results.
5. Review stock quantities and stock status.

Admin users can view cost prices. Staff users cannot view cost prices.

**Screenshot 9: Product Listing**

![Product Listing](screenshots/products-list.png)

## 9.2 Add a Product

1. Open Products.
2. Click Add Product.
3. Enter the product name.
4. Select a category.
5. Enter a unique SKU.
6. Enter the cost price.
7. Enter the selling price.
8. Enter the reorder level.
9. Click Save.

New products start with zero stock.

Stock quantities are increased through purchase transactions rather than direct product editing.

**Screenshot 10: Add Product**

![Add Product](screenshots/product-create.png)

## 9.3 Edit a Product

1. Locate the product.
2. Click Edit.
3. Modify the permitted product information.
4. Click Update.

Stock quantity is not directly editable through this form.

## 9.4 Delete a Product

1. Locate the product.
2. Click Delete.
3. Confirm the operation if prompted.

Products associated with purchase, sales, or stock movement history cannot be deleted.

---

# 10. Purchase Management

Purchase management is restricted to Admin users.

Staff users cannot access this module.

## 10.1 View Purchases

1. Log in as Admin.
2. Select Purchases from the navigation bar.
3. Review the purchase listing.
4. Open a purchase to view its details.

**Screenshot 11: Purchase Listing**

![Purchase Listing](screenshots/purchases-list.png)

## 10.2 Create a Purchase

1. Open Purchases.
2. Click Add Purchase.
3. Select a supplier.
4. Select the purchase date.
5. Add one or more products.
6. Enter the quantity for each product.
7. Enter the unit purchase cost.
8. Review the purchase details.
9. Click Save.

The system calculates the purchase total automatically.

After successful saving, the purchased quantities are added to product stock.

**Screenshot 12: Create Purchase**

![Create Purchase](screenshots/purchase-create.png)

## 10.3 View Purchase Details

Open a purchase from the listing to view:

- Purchase reference number.
- Supplier.
- Purchase date.
- Products.
- Quantities.
- Unit costs.
- Subtotals.
- Total amount.
- Purchase status.

**Screenshot 13: Purchase Details**

![Purchase Details](screenshots/purchase-details.png)

## 10.4 Cancel a Purchase

1. Open the purchase details.
2. Click Cancel Purchase.
3. Confirm the operation if prompted.

The system checks whether reversing the purchase would cause negative stock.

If the available stock is insufficient, cancellation is rejected.

A cancelled purchase cannot be cancelled again.

---

# 11. Sales Management

Sales management is available to both Admin and Staff users.

## 11.1 View Sales

1. Select Sales from the navigation bar.
2. The sales listing appears.
3. Review invoice numbers, customers, dates, totals, and statuses.
4. Click View to open a sale.

Admin users can view all sales.

Staff users can view only their own sales.

**Screenshot 14: Sales Listing**

![Sales Listing](screenshots/sales-list.png)

## 11.2 Create a Sale

1. Open Sales.
2. Click Create New Sale.
3. Enter the customer name, if available.
4. Select the sale date.
5. Add one or more products.
6. Enter the quantity for each product.
7. Review the sale details.
8. Click Save.

The system calculates the selling price and total on the server.

Before saving, it checks whether sufficient stock is available.

If the requested quantity exceeds available stock, the sale is rejected.

After a successful sale, product stock quantities are decreased automatically.

**Screenshot 15: Create Sale**

![Create Sale](screenshots/sale-create.png)

## 11.3 View Sale Details

Open a sale to view:

- Invoice number.
- Customer name.
- Sale date.
- User responsible for the sale.
- Product details.
- Quantities.
- Unit prices.
- Subtotals.
- Grand total.
- Transaction status.

**Screenshot 16: Sale Details**

![Sale Details](screenshots/sale-details.png)

---

# 12. Invoice Printing

The application provides a print-friendly invoice view.

## 12.1 Print an Invoice

1. Open Sales.
2. Locate the required completed sale.
3. Click View.
4. Review the invoice details.
5. Click Print Invoice.
6. Select a printer or Save as PDF in the browser's print dialog.
7. Complete the printing or PDF-saving process.

**Screenshot 17: Printable Invoice**

![Printable Invoice](screenshots/invoice-print.png)

## 12.2 Invoice Information

The invoice contains:

- Invoice number.
- Sale date.
- Customer information.
- User information.
- Product names and SKUs.
- Quantities.
- Unit prices.
- Subtotals.
- Grand total.

The invoice displays the transaction's saved prices.

---

# 13. Low-Stock Monitoring

The system identifies products that require replenishment.

A product is considered low in stock when:

`stock_qty <= reorder_level`

Low-stock information is displayed on the dashboards and inventory report.

## 13.1 Review Low-Stock Products

1. Log in to the application.
2. Open the relevant dashboard.
3. Review the low-stock product list.
4. Check the current quantity and reorder level.
5. Admin users can record a purchase to replenish stock.

**Screenshot 18: Low-Stock Products**

![Low-Stock Products](screenshots/low-stock-products.png)

---

# 14. Reports

Reports are restricted to Admin users.

Staff users cannot access the reporting module.

## 14.1 Sales Report

1. Log in as Admin.
2. Select Sales Report.
3. Enter the required start date.
4. Enter the required end date.
5. Review the completed sales.
6. Review the total revenue and order count.
7. Use Print Report if a printed copy is required.

Cancelled sales are excluded from completed sales revenue calculations.

**Screenshot 19: Sales Report**

![Sales Report](screenshots/sales-report.png)

## 14.2 Inventory Report

1. Log in as Admin.
2. Select Inventory Report.
3. Review the product listing.
4. Check current stock quantities.
5. Review the low-stock count.
6. Use Print Report if a printed copy is required.

**Screenshot 20: Inventory Report**

![Inventory Report](screenshots/inventory-report.png)

---

# 15. Staff Account Management

Staff account management is restricted to Admin users.

## 15.1 View Staff Accounts

1. Log in as Admin.
2. Select Staff Management.
3. Review the Staff account listing.

**Screenshot 21: Staff Management**

![Staff Management](screenshots/users-list.png)

## 15.2 Create a Staff Account

1. Open Staff Management.
2. Click Add Staff.
3. Enter the Staff member's name.
4. Enter a unique email address.
5. Enter a password.
6. Confirm the password.
7. Click Save.

The new Staff account can then be used to log in.

**Screenshot 22: Create Staff Account**

![Create Staff Account](screenshots/user-create.png)

## 15.3 Edit a Staff Account

1. Locate the Staff account.
2. Click Edit.
3. Update the name or email address.
4. Enter a new password only if a password change is required.
5. Click Update.

## 15.4 Activate or Deactivate a Staff Account

1. Open Staff Management.
2. Locate the required Staff account.
3. Use the account status action.
4. Confirm the operation if prompted.

Deactivated Staff accounts cannot log in.

---

# 16. Security and Data Integrity

The system applies several controls to protect business information and maintain accurate records.

## 16.1 Authentication

Users must log in before accessing protected application functions.

## 16.2 Role-Based Permissions

Admin and Staff users have different access permissions.

## 16.3 Input Validation

The system validates user input before saving records.

## 16.4 Stock Validation

The system prevents sales that exceed available stock.

## 16.5 Transaction Processing

Purchase and sales operations use database transactions to maintain consistency.

## 16.6 Transaction History

Stock movements are recorded to provide a history of inventory changes.

## 16.7 Account Status

Inactive accounts are prevented from accessing the application.

---

# 17. Troubleshooting

| Problem                           | Possible Cause                       | Recommended Action              |
| --------------------------------- | ------------------------------------ | ------------------------------- |
| Login fails                       | Incorrect credentials                | Verify email and password       |
| Account is inactive               | Admin deactivated the account        | Contact the Admin               |
| Application does not open         | Laravel server is not running        | Execute `php artisan serve`     |
| Database connection error         | MySQL service is stopped             | Start MySQL through WAMP        |
| Product cannot be deleted         | Transaction history exists           | Keep the product record         |
| Category cannot be deleted        | Products are assigned                | Reassign or retain the category |
| Supplier cannot be deleted        | Purchase history exists              | Keep the supplier record        |
| Sale is rejected                  | Insufficient stock                   | Check available stock           |
| Purchase cancellation is rejected | Reversal would create negative stock | Review current inventory        |
| Staff cannot open reports         | Reports are Admin-only               | Log in using an Admin account   |

---

# 18. Important Operational Rules

1. Product stock should be updated through purchase and sales transactions.
2. Purchase and sales totals are calculated by the application.
3. Sales cannot exceed available stock.
4. Cancelled transactions cannot be cancelled again.
5. Purchase cancellation is blocked when it would result in negative stock.
6. Staff users cannot access Admin-only functions.
7. Staff users can view only their own sales.
8. Product and transaction history should be preserved.
9. Database backups should be maintained regularly.
10. Demo credentials should be changed before real-world deployment.

---

# 19. Conclusion

The Inventory and Sales Management System provides a centralized interface for managing products, suppliers, purchases, sales, invoices, and inventory information.

This guide explains the major operations available to Admin and Staff users.

Following the instructions in this guide will help users operate the application correctly and maintain accurate inventory and sales records.

---

# End of User Guide

