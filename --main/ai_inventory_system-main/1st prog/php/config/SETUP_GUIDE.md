# Product Management Stored Procedures - Setup Guide

## How to Create the Stored Procedures

### Option 1: Using phpMyAdmin
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select the `inventory` database
3. Click the "SQL" tab
4. Copy and paste the content from `stored_procedures.sql`
5. Click "Execute"

### Option 2: Using Command Line
```bash
mysql -u root inventory < stored_procedures.sql
```

### Option 3: Using MySQL Console
1. Open MySQL command prompt
2. Run: `USE inventory;`
3. Copy and paste the entire content from `stored_procedures.sql`

## What Was Changed

### Files Updated:
1. **add_product.php** - Now uses `SpAddProduct` stored procedure
2. **adjust_stock.php** - Now uses `SpUpdateProductStock` and `SpDeleteProduct` stored procedures
3. **product_management.php** - Already calls `SpSelectProducts` stored procedure

### New File Created:
- **stored_procedures.sql** - Contains all 4 stored procedures

### Stored Procedures Created:
- `SpSelectProducts(p_store_id)` - Select products with optional store filter
- `SpAddProduct(p_store_id, p_product_name, p_product_quantity, @p_product_id)` - Add new product
- `SpUpdateProductStock(p_product_id, p_action, p_quantity, @p_success, @p_error_message)` - Update stock
- `SpDeleteProduct(p_product_id, @p_success)` - Delete product

## Testing
After creating the procedures, test by:
1. Adding a new product
2. Adjusting stock (increase/decrease)
3. Deleting a product
