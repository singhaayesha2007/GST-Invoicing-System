
# GST Invoicing System

A simple and complete GST Invoicing System built with PHP + MySQL (LAMP Stack).
Made for SMEs to create GST-compliant invoices, manage customers and export invoices as PDF.

## Features

### 1. Customer Master
- Add new customers with Name, Phone, GSTIN, State
- View all customers on Home Page

### 2. Create Invoice
- Select customer from list
- Add Item Name, Quantity, Price, GST %
- Supports GST Tax Slabs: 0%, 5%, 12%, 18%, 28%

### 3. Tax Calculation
Formula used:
Item Total = Quantity _ Price
GST Amount = Item Total _ GST% / 100
Grand Total = Item Total + GST Amount

## How to Run
1. Install XAMPP and start Apache & MySQL
2. Copy folder to `C:\xampp\htdocs\gst_invoice`
3. Open phpMyAdmin and create database `gst_invoice`
4. Create tables:
   - customers (id, name, phone, gstin, state)
   - invoices (id, customer_id, invoice_no, invoice_date, grand_total)
   - invoice_items (id, invoice_id, item_name, qty, price)
5. Open in browser: `localhost/gst_invoice`

## Project Files
- `index.php` - Home Page (Customers + Invoices list)
- `add_customer.php` - Add Customer
- `create_invoice.php` - Create Invoice
- `invoice_pdf.php` - View / Print Invoice
- `db.php` - Database Connection

## What I Learned
- Billing flows - Customer -> Invoice -> PDF
- Tax calculations with GST slabs
- Server-side PDF generation using Print to PDF
- PHP + MySQL CRUD operations

## Screenshots
- Home Page with Customers & Invoices
- Create Invoice Page
- Invoice PDF Page
