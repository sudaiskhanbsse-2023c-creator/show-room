# 🧪 Vehicle Showroom - Testing Guide

Complete checklist to verify all features work correctly.

## 📋 Pre-Testing Checklist

- [ ] Database created and populated
- [ ] config.php updated with correct credentials
- [ ] uploads/ folder has write permissions
- [ ] PHP errors are displayed (set error_reporting(E_ALL) temporarily)
- [ ] MySQL is running
- [ ] Web server is running

## ✅ Frontend Testing

### Navigation & Layout

- [ ] **Home page loads** at http://localhost/showroom/
- [ ] **Navbar is sticky** and visible while scrolling
- [ ] **Mobile menu works** on screens < 768px
- [ ] **All nav links work** (Vehicles, Contact, Admin)
- [ ] **Footer displays** social media icons

### Hero Section

- [ ] **Hero section visible** with background
- [ ] **Title text renders** correctly with gradient
- [ ] **"View Vehicles" button scrolls to vehicles**
- [ ] **"Contact Us" button scrolls to contact section**
- [ ] **Buttons hover effect works**

### Vehicle Display

- [ ] **All 5 sample vehicles display** in grid
- [ ] **Vehicle cards show all details:**
  - [ ] Image loads
  - [ ] Vehicle name displays
  - [ ] Brand shows with accent color
  - [ ] Year, Mileage, Fuel, Transmission display
  - [ ] Demand price shows in accent color
  - [ ] Status badge shows (AVAILABLE/SOLD)
  - [ ] Description displays
- [ ] **Cards have hover effects** (lift and border change)
- [ ] **Card actions work:**
  - [ ] WhatsApp button links correctly
  - [ ] Call Now button dials
- [ ] **Sold vehicles are slightly dimmed**
- [ ] **Sold vehicles show sold price**

### Filters & Search

- [ ] **Search by name works** (type "Honda")
- [ ] **Search by brand works** (type "Toyota")
- [ ] **Price range filter works** (min: 2000000, max: 4000000)
- [ ] **Status filter works** (Available/Sold/All)
- [ ] **All filters together work**
- [ ] **Reset button clears all filters**
- [ ] **No results message shows** when filtering returns nothing
- [ ] **Stats badges update** correctly

### Recently Sold Section

- [ ] **Section displays** for sold vehicles
- [ ] **Shows sold vehicles correctly**
- [ ] **Sold prices display** for each vehicle
- [ ] **Cards are slightly dimmed**

### Contact Form

- [ ] **Form displays** with all fields
- [ ] **Required field validation works** (try submit empty)
- [ ] **Email validation works** (try invalid email)
- [ ] **Form submission works** (check console for success message)
- [ ] **Success message displays** after submission
- [ ] **Form resets** after successful submission

### Responsive Design

- [ ] **Desktop (1200px+):**
  - [ ] 4 columns of vehicles
  - [ ] Layout looks polished
- [ ] **Tablet (768px - 1199px):**
  - [ ] 2-3 columns of vehicles
  - [ ] Text sizes readable
  - [ ] Mobile menu works
- [ ] **Mobile (<768px):**
  - [ ] 1 column of vehicles
  - [ ] Touch-friendly buttons
  - [ ] No horizontal scroll
  - [ ] Images load properly

### Accessibility

- [ ] **Keyboard navigation works** (Tab through buttons)
- [ ] **Color contrast is adequate** for readability
- [ ] **Images have alt text**
- [ ] **Form labels are clear**

## 🔐 Admin Panel Testing

### Login

- [ ] **Admin page accessible** at /admin/
- [ ] **Login form displays**
- [ ] **Wrong password shows error**
- [ ] **Correct password (admin123) logs in**
- [ ] **Dashboard displays** after login

### Dashboard

- [ ] **Stats cards show:**
  - [ ] Total vehicles count
  - [ ] Available vehicles count
  - [ ] Sold vehicles count
- [ ] **Stat cards have hover effect**
- [ ] **Recent vehicles display** in grid
- [ ] **Inventory limit message shows**

### Add Vehicle

- [ ] **Add vehicle form displays**
- [ ] **All form fields present:**
  - [ ] Vehicle Name
  - [ ] Brand
  - [ ] Model Year
  - [ ] Mileage
  - [ ] Fuel Type (dropdown)
  - [ ] Transmission (dropdown)
  - [ ] Demand Price
  - [ ] Image upload
  - [ ] Description
- [ ] **Image preview works** while uploading
- [ ] **Form validation works** (try submit without fields)
- [ ] **Successfully add vehicle** with all details
- [ ] **Image uploads to uploads/ folder**
- [ ] **New vehicle appears on home page**
- [ ] **Vehicle count increases**

### Manage Vehicles

- [ ] **All vehicles display** in table format
- [ ] **Table shows:**
  - [ ] Vehicle image thumbnail
  - [ ] Vehicle name and brand
  - [ ] Year
  - [ ] Demand price
  - [ ] Status badge
- [ ] **Edit button accessible** (future feature)
- [ ] **Mark as Sold button works:**
  - [ ] Prompts for sold price
  - [ ] Updates status to SOLD
  - [ ] Shows sold price on home page
- [ ] **Delete button works:**
  - [ ] Shows confirmation dialog
  - [ ] Removes vehicle from inventory
  - [ ] Removes image file
  - [ ] Vehicle count decreases

### Inventory Limit

- [ ] **Can add up to 5 vehicles**
- [ ] **Cannot add 6th vehicle** (form disables, warning shows)
- [ ] **Can add after deleting one**

### Session Management

- [ ] **Logout button works**
- [ ] **Redirects to home page**
- [ ] **Cannot access admin without login** (redirected to login)
- [ ] **Session persists** on page refresh
- [ ] **Session expires** after inactivity (if configured)

## 📊 Database Testing

### Vehicle Table

```sql
SELECT * FROM vehicles;
```

- [ ] **5 sample vehicles exist**
- [ ] **All fields populated correctly**
- [ ] **Timestamps present**

### After Adding Vehicle

```sql
SELECT COUNT(*) FROM vehicles;
```

- [ ] **Count increases by 1**
- [ ] **New vehicle has all correct data**

### After Marking Sold

```sql
SELECT * FROM vehicles WHERE status = 'sold';
```

- [ ] **Status changed to 'sold'**
- [ ] **Sold price populated**

### Contact Messages

```sql
SELECT * FROM contact_messages;
```

- [ ] **Contact form submissions recorded**
- [ ] **All fields saved correctly**

## 🔍 Advanced Testing

### Performance

- [ ] **Page loads in < 3 seconds**
- [ ] **Images load smoothly**
- [ ] **No console errors** (F12 → Console)
- [ ] **No 404 errors** for resources

### Security

- [ ] **SQL injection protected** (no errors when entering SQL)
- [ ] **XSS protected** (no alerts when entering <script>)
- [ ] **File upload validated** (try uploading .exe, .php)
- [ ] **Admin panel password protected**
- [ ] **Sensitive files not accessible** (try accessing includes/config.php directly)

### Cross-Browser

- [ ] **Chrome/Edge** - All features work
- [ ] **Firefox** - All features work
- [ ] **Safari** (if available) - All features work
- [ ] **Mobile browsers** - Responsive design works

### Error Handling

- [ ] **Database offline** - Shows friendly error
- [ ] **Missing image** - Shows placeholder
- [ ] **Invalid input** - Shows validation error
- [ ] **File upload failure** - Shows error message
- [ ] **No vehicles** - Shows "No vehicles available"

## 🚀 Performance Testing

### Load Time

- [ ] **Home page** < 2 seconds
- [ ] **Admin panel** < 2 seconds
- [ ] **Image-heavy page** < 3 seconds

### Resource Usage

- [ ] **Check Network tab** (F12 → Network)
  - [ ] CSS file loads once
  - [ ] JS file loads once
  - [ ] Images are not oversized
  - [ ] No duplicate requests

## 📋 Feature Verification Checklist

### Core Features

- [ ] Vehicles display correctly
- [ ] Filters work independently and together
- [ ] Search works
- [ ] Status badges show correctly
- [ ] Sold vehicles display sold price
- [ ] Contact form works
- [ ] WhatsApp integration works
- [ ] Phone contact works

### Admin Features

- [ ] Add vehicles up to limit
- [ ] Delete vehicles
- [ ] Mark as sold with price
- [ ] Image upload and storage
- [ ] Dashboard statistics accurate
- [ ] Logout works

### Technical Features

- [ ] Database connection secure
- [ ] Input validation works
- [ ] File upload validation works
- [ ] Error handling works
- [ ] Responsive design works
- [ ] Animations smooth

## 🐛 Bug Report Template

If you find an issue:

```
TITLE: [Brief description of bug]

STEPS TO REPRODUCE:
1. [First step]
2. [Second step]
3. [etc]

EXPECTED RESULT:
[What should happen]

ACTUAL RESULT:
[What actually happens]

BROWSER/DEVICE:
[Chrome, Firefox, etc + version]

SCREENSHOT:
[If applicable]
```

## ✨ Testing Completion

- [ ] All frontend features tested
- [ ] All admin features tested
- [ ] Database operations verified
- [ ] Responsive design confirmed
- [ ] Security tested
- [ ] Performance acceptable
- [ ] No console errors
- [ ] All edge cases handled

---

## 🎯 Final Verification

After completing all tests:

1. **Restart Services**
   - Restart PHP server
   - Restart MySQL
   - Clear browser cache

2. **Final Home Page Check**
   - [ ] All 5 vehicles show
   - [ ] Filters work
   - [ ] Page loads fast
   - [ ] No errors

3. **Final Admin Check**
   - [ ] Login works
   - [ ] Can add vehicle
   - [ ] Can delete vehicle
   - [ ] Can mark sold

4. **Database Backup**
   - [ ] Back up database before going live
   - [ ] Save backup in safe location

5. **Go Live**
   - [ ] Ready for production deployment
   - [ ] All critical features working
   - [ ] Performance acceptable

---

**Testing Status:** ⬜ Not Started | 🟨 In Progress | ✅ Completed

---

_Last Updated: 2024_
