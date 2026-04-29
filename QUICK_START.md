# Premium Vehicle Showroom - Quick Start Guide

## 🚀 30-Minute Setup Guide

### What You Need

- PHP 7.4+
- MySQL 5.7+
- Apache Server (or any PHP-compatible server)
- phpMyAdmin (optional, for database setup)

### Step 1: Copy Files (2 minutes)

1. Extract all files to your web directory
2. Folder structure should be:
   ```
   showroom/
   ├── includes/
   ├── assets/
   ├── api/
   ├── admin/
   ├── uploads/
   ├── index.php
   ├── database.sql
   ├── README.md
   └── .htaccess
   ```

### Step 2: Create Database (5 minutes)

**Option A: Using phpMyAdmin**

1. Go to http://localhost/phpmyadmin/
2. Click "New Database"
3. Name: `vehicle_showroom`
4. Click "Create"
5. Open database
6. Click "Import"
7. Choose `database.sql` file
8. Click "Import"

**Option B: Using Terminal/CMD**

```bash
mysql -u root -p < database.sql
```

When prompted, enter your MySQL password (usually blank for local)

### Step 3: Update Configuration (3 minutes)

Edit `includes/config.php`:

```php
// Line 11-15: Update if your credentials are different
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');          // Your MySQL password
define('DB_NAME', 'vehicle_showroom');

// Line 20: UPDATE THIS - Your WhatsApp number
define('WHATSAPP_NUMBER', '923001234567');

// Line 23: UPDATE THIS - Change admin password
define('ADMIN_PASSWORD', 'your_secure_password');
```

### Step 4: Set Permissions (2 minutes)

**On Linux/Mac:**

```bash
chmod 755 uploads/
chmod 755 admin/
chmod 644 includes/config.php
```

**On Windows:** Right-click folder → Properties → Sharing → Permissions

### Step 5: Test Installation (5 minutes)

1. **Home Page:** http://localhost/showroom/
   - Should see hero section
   - Should see 5 sample vehicles
   - Filters should work

2. **Admin Panel:** http://localhost/showroom/admin/
   - Login with password: `admin123`
   - Should see dashboard
   - Try adding a test vehicle

3. **Check Console:** F12 → Console tab
   - Should see: "🚗 Vehicle Showroom App Initialized"
   - No red errors

### ✅ You're Done!

Your showroom website is now live!

---

## 🎯 What's Next?

### Immediate Tasks

- [ ] Change admin password in config.php
- [ ] Update WhatsApp number
- [ ] Update showroom name in config.php
- [ ] Add your logo

### Content Tasks

- [ ] Add real vehicle images
- [ ] Update vehicle descriptions
- [ ] Add your actual contact details
- [ ] Update footer links

### Optional Enhancements

- [ ] Set up email notifications
- [ ] Add SSL certificate (HTTPS)
- [ ] Configure backups
- [ ] Set up analytics

---

## 🆘 Common Issues

### "Database connection failed"

- MySQL is not running
- Check username/password in config.php
- Verify database exists: `mysql -u root -p -e "SHOW DATABASES;"`

### "uploads folder permission denied"

- Windows: Right-click uploads → Properties → Sharing
- Linux: `chmod 755 uploads/`

### "No vehicles showing"

- Check database was imported correctly
- Verify vehicles table has data: `SELECT * FROM vehicles;`

### "Admin login not working"

- Clear browser cookies
- Check password is correct in config.php
- Verify session.save_path is writable

---

## 📊 Database Sample Data

The system comes with 5 sample vehicles:

1. Honda City 2023 - Available
2. Toyota Corolla 2022 - Available
3. Suzuki Swift 2021 - Sold
4. Hyundai Elantra 2023 - Available
5. Kia Sportage 2022 - Available

**Delete and add your own vehicles through the admin panel!**

---

## 🔐 Security Reminders

✅ **DO THIS NOW:**

1. Change admin password
2. Update config.php credentials
3. Never share config.php
4. Use HTTPS in production
5. Regular database backups

---

## 📞 Need Help?

Check `README.md` for detailed documentation or email support team.

---

**Happy Selling! 🚗**
