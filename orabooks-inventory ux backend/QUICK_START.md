# Quick Start Guide - Inventory Frontend Menu

## 🚀 Quick Setup (3 Steps)

### Step 1: Activate Plugin
Go to **Plugins → Installed Plugins** and activate "OraBook.s Inventory"

### Step 2: Access Frontend
Visit: `http://yoursite.com/inventory/`

### Step 3: Done!
You now have a complete inventory management system on your frontend!

---

## 📋 All Available Pages

### Main Dashboard
- **URL:** `/inventory/`
- **Shortcode:** `[orabooks_inventory_dashboard]`

### Settings (3 pages)
- `/inventory/store-profile/` - Configure store settings
- `/inventory/warehouse/` - Manage warehouses
- `/inventory/db-backup/` - Database backup

### Items (8 pages)
- `/inventory/items/` - View all items
- `/inventory/items/add-item/` - Add new item
- `/inventory/items/add-service/` - Add service
- `/inventory/items/categories/` - Manage categories
- `/inventory/items/brands/` - Manage brands
- `/inventory/items/units/` - Manage units
- `/inventory/items/variants/` - Manage variants
- `/inventory/items/print-label/` - Print labels

### Contact (4 pages)
- `/inventory/customers/` - View customers
- `/inventory/customers/add/` - Add customer
- `/inventory/suppliers/` - View suppliers
- `/inventory/suppliers/add/` - Add supplier

### Sales (2 pages)
- `/inventory/sales/add-sale/` - Create sale
- `/inventory/sales/pos-sale/` - POS interface

### Purchase (1 page)
- `/inventory/purchase/add-purchase/` - Create purchase

### Stock (4 pages)
- `/inventory/stock/adjustment-list/` - View adjustments
- `/inventory/stock/add-adjustment/` - Add adjustment
- `/inventory/stock/transfer-list/` - View transfers
- `/inventory/stock/add-transfer/` - Add transfer

### Reports (2 pages)
- `/inventory/reports/sales-report/` - Sales analytics
- `/inventory/reports/purchase-report/` - Purchase analytics

### Users (3 pages)
- `/inventory/users/` - Manage users
- `/inventory/users/add/` - Add user
- `/inventory/users/roles/` - Manage roles

---

## 🎨 Dashboard Features

✅ **8 Color-Coded Sections**
- Settings (Yellow/Orange)
- Items (Blue)
- Contact (Purple)
- Sales (Green)
- Purchase (Red/Pink)
- Stock (Pink)
- Reports (Yellow)
- Users (Gray)

✅ **Modern Design**
- Gradient headers
- Smooth animations
- Hover effects
- Responsive layout
- Mobile-friendly

✅ **Security**
- Login required
- Auto-redirect to login
- WordPress authentication

---

## 🔧 Common Tasks

### Add to Main Menu
1. **Appearance → Menus**
2. Select "Inventory" page
3. Add to menu
4. Save

### Use in Widget
```php
<a href="<?php echo site_url('/inventory/'); ?>">Inventory</a>
```

### Use in Template
```php
<?php echo do_shortcode('[orabooks_inventory_dashboard]'); ?>
```

---

## 📱 Mobile Access

All pages are fully responsive and work perfectly on:
- 📱 Smartphones
- 📱 Tablets
- 💻 Desktops
- 🖥️ Large screens

---

## 🆘 Quick Troubleshooting

**Pages not showing?**
→ Deactivate and reactivate plugin

**404 errors?**
→ Go to **Settings → Permalinks** and click "Save Changes"

**Styling issues?**
→ Clear browser cache

**Login required?**
→ This is by design for security

---

## 📞 Need Help?

Check the full documentation:
`FRONTEND_MENU_DOCUMENTATION.md`

---

**Enjoy your new Inventory Management System! 🎉**
