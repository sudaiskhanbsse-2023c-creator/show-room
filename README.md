# 🚗 Premium Vehicle Showroom Website

A modern, production-ready vehicle showroom application built with **HTML5, CSS3, Bootstrap 5, JavaScript, PHP, and MySQL**.

## ✨ Features

### 👥 Frontend (Customer-Facing)

- **Modern Responsive Design** with dark luxury theme
- **Glassmorphism** UI elements with smooth animations
- **Hero Section** with compelling call-to-action
- **Vehicle Display** in clean card layout (max 5 vehicles)
- **Advanced Filtering**
  - Search by vehicle name/brand
  - Filter by price range
  - Filter by status (Available/Sold)
- **Vehicle Card Features**
  - High-quality image display
  - Complete specifications (Year, Mileage, Fuel, Transmission)
  - Demand price and sold price display
  - Status badges (Available/Sold)
  - Quick contact buttons (WhatsApp, Call)
  - Detailed descriptions
- **Recently Sold Section** showcasing successfully delivered vehicles
- **Contact Form** for buyer inquiries
- **Responsive Layout** for all devices (Mobile, Tablet, Desktop)
- **Footer** with social media links and contact information

### 🔐 Admin Panel

- **Secure Login System** with password protection
- **Dashboard** with inventory statistics
- **Add Vehicle** with image upload and validation
- **Manage Vehicles**
  - Edit vehicle details
  - Delete vehicles
  - Mark vehicles as sold
  - Upload/change vehicle images
- **Inventory Limit Enforcement** (max 5 active vehicles)
- **Activity Logging** for audit trail

### 📊 Database

- **MySQL Database** with optimized schema
- **Tables:**
  - `vehicles` - Vehicle inventory
  - `admin_users` - Admin authentication (future expansion)
  - `contact_messages` - Customer inquiries
  - `activity_logs` - System audit logs
- **Indexes** on frequently queried columns for performance

## 📁 Project Structure

```
vehicle-showroom/
├── includes/
│   └── config.php              # Database configuration & helpers
├── assets/
│   ├── style.css               # Custom CSS with luxury theme
│   └── script.js               # JavaScript functionality
├── uploads/                    # Vehicle images (auto-created)
├── api/
│   ├── admin-vehicle.php       # Vehicle management API
│   └── contact.php             # Contact form handler
├── admin/
│   └── index.php               # Admin dashboard
├── index.php                   # Home page
├── database.sql                # Database schema
└── README.md                   # This file
```

## 🚀 Installation & Setup

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web Server (Apache with mod_rewrite enabled)
- Modern Web Browser

### Step 1: Download Files

Copy all project files to your web server directory (e.g., `/var/www/html/showroom/`)

### Step 2: Database Setup

1. **Open phpMyAdmin** or MySQL command line

2. **Create Database:**

```sql
CREATE DATABASE IF NOT EXISTS vehicle_showroom;
USE vehicle_showroom;
```

3. **Import Schema:**
   - Copy entire content from `database.sql`
   - Execute in phpMyAdmin or MySQL console
   - This will create all tables and sample data

Alternatively, run from command line:

```bash
mysql -u root -p vehicle_showroom < database.sql
```

### Step 3: Configure Database Connection

Edit `includes/config.php`:

```php
define('DB_HOST', 'localhost');     // Your MySQL host
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASSWORD', '');          // Your MySQL password
define('DB_NAME', 'vehicle_showroom');
```

### Step 4: Configure Admin Password

In `includes/config.php`, change the default password:

```php
define('ADMIN_PASSWORD', 'your_secure_password_here');
```

### Step 5: Configure WhatsApp Number

In `includes/config.php`, update WhatsApp number:

```php
define('WHATSAPP_NUMBER', '923001234567'); // Your WhatsApp business number
```

### Step 6: Set Permissions

Make sure the `uploads/` directory is writable:

```bash
chmod 755 uploads/
```

### Step 7: Access the Application

- **Home Page:** `http://localhost/showroom/`
- **Admin Panel:** `http://localhost/showroom/admin/`
- **Default Admin Password:** `admin123` (change immediately after first login!)

## 📖 Usage Guide

### For Customers

1. **Browse Vehicles**
   - Scroll through vehicle cards on the home page
   - Each card shows comprehensive details

2. **Use Filters**
   - Search by vehicle name or brand
   - Filter by price range
   - Filter by status (available/sold)

3. **Contact Seller**
   - Click "WhatsApp" button for instant messaging
   - Click "Call Now" to dial directly
   - Fill contact form for detailed inquiry

4. **View Sold Vehicles**
   - "Recently Sold" section shows previous sales
   - Displays both demand and sold prices

### For Admin

1. **Login to Dashboard**
   - Visit `/admin/`
   - Enter admin password
   - Access admin dashboard

2. **Add New Vehicle**
   - Click "Add Vehicle" tab
   - Fill in all vehicle details
   - Upload high-quality image (5MB max)
   - Click "Add Vehicle"
   - Vehicle appears in inventory

3. **Manage Vehicles**
   - View all vehicles in "Manage Vehicles" tab
   - Edit vehicle details (future enhancement)
   - Mark vehicle as sold with sold price
   - Delete vehicle to free up inventory slot

4. **Monitor Dashboard**
   - View total, available, and sold counts
   - See recent vehicle additions
   - Check inventory status

## 🎨 Customization

### Change Showroom Name

Edit `includes/config.php`:

```php
define('APP_NAME', 'Your Showroom Name');
```

### Update Social Media Links

Edit `index.php` footer section:

```php
<a href="https://facebook.com/your-page" target="_blank">
```

### Modify Color Scheme

Edit `assets/style.css` root variables:

```css
:root {
  --primary: #1a1a1a;
  --secondary: #2d2d2d;
  --accent: #ffc107;
  --accent-alt: #ff6b6b;
}
```

### Change Logo/Branding

Replace text logo with image in navbar (index.php):

```php
<img src="logo.png" alt="Logo" height="40">
```

## 🔒 Security Features

- **SQL Injection Prevention** using prepared statements
- **XSS Protection** using htmlspecialchars and input sanitization
- **File Upload Validation** - MIME type checking
- **File Size Limits** - 5MB maximum per image
- **Session-based Authentication** for admin panel
- **Input Validation** on all user inputs

## 📱 Responsive Design Breakpoints

- **Desktop:** 1200px and above
- **Tablet:** 768px - 1199px
- **Mobile:** Below 768px

All components are fully responsive and tested on various devices.

## 🚦 Features to Add (Future Enhancements)

- [ ] Email notifications for contact form submissions
- [ ] Vehicle comparison feature
- [ ] Test drive booking system
- [ ] Customer reviews/ratings
- [ ] Advanced admin user management
- [ ] Multiple language support
- [ ] Image gallery for each vehicle
- [ ] Vehicle inspection reports
- [ ] Online payment integration
- [ ] Customer leads management
- [ ] Analytics dashboard
- [ ] Search history tracking

## 🐛 Troubleshooting

### Database Connection Error

- Check MySQL is running
- Verify credentials in `config.php`
- Ensure database is created

### Images Not Uploading

- Check `uploads/` folder permissions
- Verify file size is under 5MB
- Ensure supported format (JPG, PNG, GIF)

### Vehicles Not Appearing

- Check database.sql was imported correctly
- Verify vehicles are marked as 'available'
- Clear browser cache

### Admin Login Issues

- Check password in `config.php`
- Ensure sessions are enabled in PHP
- Clear browser cookies and try again

## 📞 Support & Contact

For issues or questions:

- Email: info@showroom.com
- WhatsApp: +92 300 123 4567
- Check the FAQ section on the website

## 📄 License

This project is provided as-is for personal and commercial use.

## ✅ Checklist Before Launch

- [ ] Configure database connection
- [ ] Change admin password
- [ ] Update showroom name and details
- [ ] Add WhatsApp business number
- [ ] Upload logo and branding
- [ ] Add actual vehicle images
- [ ] Test all filters and search
- [ ] Test admin panel CRUD operations
- [ ] Test contact form
- [ ] Test responsive design on mobile
- [ ] Update social media links
- [ ] Test all buttons and navigation
- [ ] Check image loading
- [ ] Verify SSL certificate (if using HTTPS)
- [ ] Set up email notifications (optional)
- [ ] Back up database regularly

## 🎓 Code Quality

- **Clean Code:** Well-structured and commented
- **Production Ready:** Follows best practices
- **Scalable:** Easy to extend with new features
- **Maintainable:** Clear file organization
- **Documented:** Comprehensive comments throughout
- **DRY Principle:** No code repetition
- **Error Handling:** Proper exception handling

## 🎉 Enjoy Your Showroom Website!

Built with ❤️ for automotive businesses.

---

**Version:** 1.0  
**Last Updated:** 2024  
**Author:** Vehicle Showroom Team
