# 🩸 Jashore TTC Blood Bank Website
### যশোর টিটিসি ব্লাড ব্যাংক

A full-featured blood bank website built with PHP + MySQL — ready to host on InfinityFree.

---

## 📁 File Structure

```
blood-bank/
├── index.php              ← Homepage with blood availability
├── donors.php             ← Search donors by blood group
├── register.php           ← Donor registration form
├── request.php            ← Blood request form
├── setup.php              ← ONE-TIME setup (delete after use!)
├── database.sql           ← Full database schema
├── .htaccess              ← Security & settings
├── includes/
│   ├── config.php         ← ⚠️ DATABASE CREDENTIALS GO HERE
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── login.php          ← Admin login
│   ├── dashboard.php      ← Admin dashboard
│   ├── donors.php         ← Manage donors
│   ├── requests.php       ← Manage blood requests
│   ├── blood_stock.php    ← Update blood stock
│   ├── change_password.php
│   └── logout.php
└── assets/
    ├── css/style.css
    └── js/main.js
```

---

## 🚀 How to Upload to InfinityFree (Step by Step)

### Step 1: Create InfinityFree Account
1. Go to **infinityfree.com** → Sign up free
2. Create a new hosting account
3. Note your **domain name** (e.g. `jttcblood.42web.io`)

### Step 2: Create MySQL Database
1. Go to InfinityFree **Control Panel**
2. Click **MySQL Databases**
3. Create a new database — note down:
   - **DB Host** (usually `sql###.infinityfree.com`)
   - **DB Username** (auto-generated, like `if0_37261829`)
   - **DB Password** (set your own)
   - **DB Name** (same as username usually)

### Step 3: Edit Config File
Open `includes/config.php` and replace:

```php
define('DB_HOST', 'sql123.infinityfree.com');  // your DB host
define('DB_USER', 'if0_37261829');              // your DB username
define('DB_PASS', 'yourpassword');              // your DB password
define('DB_NAME', 'if0_37261829_bloodbank');    // your DB name
```

### Step 4: Upload Files
1. Go to InfinityFree **Control Panel** → **File Manager** → **htdocs** folder
2. Upload ALL files inside the `blood-bank/` folder (not the folder itself)
3. Make sure the structure is: `htdocs/index.php`, `htdocs/admin/`, etc.

**Alternative:** Use FileZilla FTP:
- Host: `ftpupload.net`
- Username & Password: from InfinityFree FTP credentials
- Upload to `/htdocs/`

### Step 5: Run Setup
1. Visit: `http://yourdomain.com/setup.php`
2. It will create all database tables automatically
3. Note the admin credentials shown
4. **⚠️ DELETE `setup.php` immediately after!**

### Step 6: Login to Admin
- URL: `http://yourdomain.com/admin/login.php`
- Username: `admin`
- Password: `admin123` (change immediately!)

---

## 🔐 Default Admin Credentials
```
Username: admin
Password: admin123  ← CHANGE THIS IMMEDIATELY!
```
Go to: Admin Panel → পাসওয়ার্ড পরিবর্তন

---

## ✨ Features
- 🏠 **Homepage** — Blood availability chart, stats, urgent requests
- 🔍 **Search Donors** — Filter by blood group, area, gender
- 📝 **Donor Registration** — Full form with validation
- 🩸 **Blood Request** — Submit urgent blood requests
- 🛡️ **Admin Dashboard** — Full management panel
  - Manage all donors (view, toggle active, delete)
  - Manage blood requests (mark fulfilled/cancelled)
  - Update blood stock units
  - Change admin password
- 📱 Fully **mobile responsive**
- 🇧🇩 **Bengali + English** bilingual

---

## ⚠️ Important Notes for InfinityFree
- InfinityFree uses **PHP 8.x** — this site is compatible
- Free hosting has **no SSL by default** — use CloudFlare for HTTPS
- Database name format: `if0_XXXXXX_yourdbname`
- Session functions work fine on InfinityFree
- `.htaccess` is supported

---

## 🆘 Troubleshooting
| Problem | Solution |
|---|---|
| "Database Connection Failed" | Check `includes/config.php` credentials |
| Blank white page | Enable PHP error display or check file permissions |
| Admin login not working | Run `setup.php` again to reset password |
| Uploads not working | Set folder permissions to 755 |

---

Built for **Jashore TTC** | রক্তদান করুন, জীবন বাঁচান 🩸
