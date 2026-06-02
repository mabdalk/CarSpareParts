# 🚀 QUICK START GUIDE - Car Spare Parts System

## 3-Step Setup (5 minutes)

### Step 1: Create Database (1 minute)
```
1. Open MySQL Workbench or phpMyAdmin
2. Open file: C:\xampp\htdocs\CarSpareParts\DDL_QUERIES.sql
3. Copy ALL content
4. Paste into MySQL query window
5. Execute (Ctrl+Enter)
6. Done! ✅
```

### Step 2: Start Server (1 minute)
```
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
4. Wait for both to show green
5. Done! ✅
```

### Step 3: Access Application (1 minute)
```
1. Open browser
2. Go to: http://localhost/CarSpareParts/
3. You should see Dashboard with 4 cards
4. Done! ✅
```

---

## What You Get

✅ **Complete Inventory System**
- Parts management (Add, Edit, Delete, View)
- Supplier management
- Customer management
- Order management with multiple items
- Inventory tracking (Stock In/Out)
- Car management with part assignments
- Search by car name/model
- 3 comprehensive reports

✅ **Professional UI**
- Dark theme navbar
- Responsive tables
- Color-coded status badges
- Styled forms and buttons
- Consistent design throughout

✅ **Database**
- 9 properly structured tables
- Foreign key relationships
- Cascade delete for data integrity
- Performance indexes
- Sample data for testing

---

## File Locations

| File | Purpose |
|------|---------|
| `DDL_QUERIES.sql` | Database setup (run this first!) |
| `DATABASE_SETUP.sql` | Alternative database setup |
| `SETUP_GUIDE.md` | Detailed setup instructions |
| `FIXES_SUMMARY.md` | What was fixed |
| `VERIFICATION_CHECKLIST.md` | Testing checklist |
| `config.php` | Database connection |
| `index.php` | Dashboard |

---

## Navigation

**Main Menu (Top Navbar):**
- Dashboard → Home page with summary
- Parts → Manage spare parts
- Suppliers → Manage suppliers
- Customers → Manage customers
- Orders → Create and view orders
- Inventory → Track stock
- Cars → Manage car models
- Search → Find parts by car
- Reports → View reports

---

## Common Tasks

### Add a New Part
1. Click "Parts" → "+ Add New Part"
2. Fill in: Name, Brand, Category, Price, Quantity
3. Click "Save Part"

### Create an Order
1. Click "Orders" → "+ Create New Order"
2. Select customer
3. Add parts with quantities
4. Click "+ Row" to add more items
5. Click "Place Order"

### Record Stock Received
1. Click "Inventory" → "+ Record Stock In"
2. Select part
3. Enter quantity received
4. Click "Record Stock In"

### Search Parts by Car
1. Click "Search"
2. Enter car name (e.g., "Toyota")
3. Click "Search"
4. View compatible parts

### View Reports
1. Click "Reports"
2. Choose report:
   - Low Stock Report
   - Orders Report
   - Parts Report

---

## Sample Data Included

**Parts (6):**
- Engine Oil, Air Filter, Brake Pads, Battery, Spark Plugs, Radiator

**Customers (3):**
- Ahmed Ali, Fatima Khan, Hassan Raza

**Suppliers (3):**
- Auto Parts Co, Quality Motors, Parts Hub

**Cars (4):**
- Toyota Corolla, Honda Civic, Suzuki City, Toyota Fortuner

---

## Troubleshooting

### CSS Not Loading?
- Clear browser cache (Ctrl+Shift+Delete)
- Verify URL: `http://localhost/CarSpareParts/`
- Check file exists: `C:\xampp\htdocs\CarSpareParts\assets\css\style.css`

### Database Connection Error?
- Verify MySQL is running (green in XAMPP)
- Check credentials in `config.php`
- Run `DDL_QUERIES.sql` again

### Page Not Found?
- Verify folder name is exactly "CarSpareParts" (case-sensitive)
- Check file exists in correct subfolder
- Restart Apache

### No Data Showing?
- Run `DDL_QUERIES.sql` to insert sample data
- Refresh page (F5)
- Check browser console (F12) for errors

---

## Key Features

✨ **Dashboard**
- Real-time counts
- Low stock alerts
- Recent orders

✨ **Parts Management**
- Full CRUD operations
- View suppliers
- View compatible cars
- Stock status badges

✨ **Order Management**
- Multiple items per order
- Auto-update inventory
- Order totals
- Order history

✨ **Inventory Tracking**
- Stock in/out recording
- Transaction history
- Current stock levels
- Low stock alerts

✨ **Search & Reports**
- Search by car name/model
- Low stock report
- Orders summary
- Parts inventory report

---

## Security Features

✅ Prevents SQL injection
✅ Prevents XSS attacks
✅ Confirmation dialogs for delete
✅ Input validation
✅ Error handling

---

## System Requirements

- XAMPP (Apache + PHP + MySQL)
- PHP 7.0+
- MySQL 5.7+
- Modern web browser
- 50MB disk space

---

## Support Files

📄 **Documentation:**
- `car_spare_parts_project_guide.md` - Complete project guide
- `SETUP_GUIDE.md` - Detailed setup instructions
- `FIXES_SUMMARY.md` - All fixes applied
- `VERIFICATION_CHECKLIST.md` - Testing checklist
- `DDL_QUERIES.sql` - Database queries
- `DATABASE_SETUP.sql` - Alternative setup

---

## Next Steps

1. ✅ Run `DDL_QUERIES.sql` to create database
2. ✅ Start XAMPP (Apache + MySQL)
3. ✅ Open `http://localhost/CarSpareParts/`
4. ✅ Test each module
5. ✅ Add your own data
6. ✅ Customize as needed

---

## Success Indicators

✅ Dashboard loads with 4 cards
✅ CSS styling appears (dark navbar, colored buttons)
✅ All navigation links work
✅ Can add/edit/delete parts
✅ Can create orders
✅ Can search parts by car
✅ Reports generate correctly

---

## Performance Tips

- Database has indexes for fast queries
- Sample data is minimal for quick testing
- Add more data as needed
- Monitor performance with large datasets
- Consider archiving old orders

---

## Customization

You can easily customize:
- Colors in `assets/css/style.css`
- Database credentials in `config.php`
- Add new fields to forms
- Add new reports
- Modify validation rules

---

## Contact & Support

For detailed information, see:
- `car_spare_parts_project_guide.md` - Complete documentation
- `SETUP_GUIDE.md` - Setup troubleshooting
- `FIXES_SUMMARY.md` - What was fixed

---

## 🎉 You're Ready!

Your Car Spare Parts Inventory Management System is ready to use!

**Start here:** `http://localhost/CarSpareParts/`

Enjoy! 🚀
