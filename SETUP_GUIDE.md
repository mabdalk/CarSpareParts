# Car Spare Parts System - Setup & Troubleshooting Guide

## Quick Start

### 1. Database Setup
1. Open **MySQL Workbench** or **phpMyAdmin**
2. Copy all SQL from `DATABASE_SETUP.sql` file
3. Execute the entire script to create database and tables with sample data

### 2. Verify Installation
1. Start XAMPP (Apache + MySQL)
2. Navigate to: `http://localhost/CarSpareParts/`
3. You should see the Dashboard with 4 summary cards

---

## Fixed Issues

### ✅ CSS Not Loading
**Problem:** Styles were not appearing
**Solution:** Fixed hardcoded paths in `includes/header.php` and `includes/footer.php`
- Changed from: `/car_spare_parts/assets/css/style.css`
- Changed to: `<?= $base_url ?>/assets/css/style.css`
- Added `$base_url = '/CarSpareParts'` variable at top of header.php

### ✅ Navigation Links Not Working
**Problem:** Links were using incorrect absolute paths
**Solution:** Updated all navigation links to use `$base_url` variable

### ✅ Missing Module Files
**Problem:** Several CRUD pages were incomplete
**Solution:** Created all missing files:
- `parts/edit.php`, `parts/delete.php`, `parts/view.php`
- `suppliers/` - all CRUD files
- `customers/` - all CRUD files
- `orders/view.php`, `orders/delete.php`
- `inventory/stock_in.php`, `inventory/stock_out.php`
- `cars/` - all CRUD files including `assign_parts.php`
- `search/index.php`
- `reports/` - all report files

### ✅ Database Schema Issues
**Problem:** Missing tables and relationships
**Solution:** Created complete `DATABASE_SETUP.sql` with:
- All 8 tables with proper relationships
- Foreign key constraints with CASCADE delete
- Indexes for performance
- Sample data for testing

---

## Database Tables Overview

| Table | Purpose |
|-------|---------|
| `customers` | Store customer information |
| `suppliers` | Store supplier information |
| `parts` | Store spare parts catalog |
| `orders` | Store order headers |
| `order_details` | Store individual items in orders |
| `inventory` | Track stock in/out transactions |
| `cars` | Store car models |
| `car_parts` | Link cars to compatible parts (M:M) |
| `part_details` | Link parts to suppliers |

---

## File Structure

```
CarSpareParts/
├── config.php                    ← Database connection
├── index.php                     ← Dashboard
├── DATABASE_SETUP.sql            ← Database creation script
├── assets/
│   ├── css/style.css            ← All styling
│   └── js/main.js               ← JavaScript utilities
├── includes/
│   ├── header.php               ← HTML header + navbar
│   └── footer.php               ← HTML footer
├── parts/                        ← Parts CRUD
├── suppliers/                    ← Suppliers CRUD
├── customers/                    ← Customers CRUD
├── orders/                       ← Orders management
├── inventory/                    ← Stock tracking
├── cars/                         ← Cars management
├── search/                       ← Search functionality
└── reports/                      ← Reports
```

---

## Testing Checklist

- [ ] Dashboard loads with 4 cards showing counts
- [ ] Parts: Add, Edit, Delete, View working
- [ ] Suppliers: Add, Edit, Delete working
- [ ] Customers: Add, Edit, Delete working
- [ ] Orders: Create with multiple items, View, Delete working
- [ ] Inventory: Stock In/Out recording correctly
- [ ] Cars: Add, Edit, Delete, Assign Parts working
- [ ] Search: Finding parts by car name/model
- [ ] Reports: Low Stock, Orders, Parts reports displaying

---

## Common Issues & Solutions

### Issue: "Connection failed" error
**Solution:** 
- Check MySQL is running
- Verify credentials in `config.php`
- Ensure database exists: `CREATE DATABASE car_spare_parts;`

### Issue: CSS still not loading
**Solution:**
- Clear browser cache (Ctrl+Shift+Delete)
- Check file path: `http://localhost/CarSpareParts/assets/css/style.css`
- Verify `style.css` file exists

### Issue: Navigation links showing 404
**Solution:**
- Verify folder structure matches exactly
- Check `$base_url` in header.php is `/CarSpareParts`
- Ensure all PHP files are in correct subdirectories

### Issue: Database errors on form submission
**Solution:**
- Run `DATABASE_SETUP.sql` completely
- Check all tables exist: `SHOW TABLES;`
- Verify foreign key relationships

---

## Security Notes

✅ **Already Implemented:**
- `htmlspecialchars()` for XSS prevention
- `mysqli_real_escape_string()` for SQL injection prevention
- Integer casting for numeric IDs
- Confirmation dialogs before delete

⚠️ **Future Improvements:**
- Use PDO with prepared statements
- Add user authentication
- Implement input validation
- Add CSRF tokens

---

## Key Features

✅ **Dashboard** - Summary cards with counts and recent orders
✅ **Parts Management** - Full CRUD with brand, category, pricing
✅ **Supplier Management** - Track suppliers and their parts
✅ **Customer Management** - Store customer information
✅ **Order Management** - Create orders with multiple items
✅ **Inventory Tracking** - Record stock in/out transactions
✅ **Car Management** - Manage car models and assign compatible parts
✅ **Search** - Find parts by car name/model/company
✅ **Reports** - Low stock, orders summary, parts inventory

---

## Database Relationships

```
Customers (1) ──→ (M) Orders
Orders (1) ──→ (M) Order_Details
Parts (1) ──→ (M) Order_Details
Parts (1) ──→ (M) Inventory
Suppliers (1) ──→ (M) Part_Details ←─ (M) Parts
Cars (M) ──→ (M) Parts (via car_parts)
```

---

## Contact & Support

For issues or questions, refer to the project guide: `car_spare_parts_project_guide.md`
