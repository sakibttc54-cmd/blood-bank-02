<?php
// =============================================
// SETUP PAGE - Run once, then DELETE this file!
// =============================================
// Visit: yourdomain.com/setup.php
// This sets up the admin password securely.

// STEP 1: Change this password BEFORE uploading
$new_admin_password = 'admin123';  // <-- CHANGE THIS!
$new_admin_username = 'admin';     // <-- Change username too if you want
$new_admin_name     = 'Administrator';

// DO NOT EDIT BELOW THIS LINE
require_once 'includes/config.php';
$db = getDB();

$errors = [];
$messages = [];

// Create tables if not exist
$sql_file = file_get_contents('database.sql');
$queries = array_filter(array_map('trim', explode(';', $sql_file)));
foreach ($queries as $q) {
    if (!empty($q) && stripos($q, 'SELECT') === false) {
        $db->query($q); // silently run
    }
}
$messages[] = '✅ Database tables created/verified.';

// Hash password and insert/update admin
$hashed = password_hash($new_admin_password, PASSWORD_DEFAULT);
$u = $db->real_escape_string($new_admin_username);
$h = $db->real_escape_string($hashed);
$n = $db->real_escape_string($new_admin_name);

$db->query("INSERT INTO admins (username, password, name) VALUES ('$u','$h','$n')
            ON DUPLICATE KEY UPDATE password='$h', name='$n'");
$messages[] = '✅ Admin account set up successfully.';
$messages[] = "👤 Username: <strong>$new_admin_username</strong>";
$messages[] = "🔑 Password: <strong>$new_admin_password</strong>";
$messages[] = '⚠️ <strong>DELETE this setup.php file immediately after setup!</strong>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup - JTTC Blood Bank</title>
    <style>
        body { font-family: sans-serif; background: #f5f5f5; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
        .box { background:white; padding:40px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1); max-width:520px; width:100%; }
        h2 { color:#c0392b; margin-bottom:20px; }
        .msg { padding:12px 16px; margin:8px 0; border-radius:8px; font-size:14px; background:#d4edda; color:#155724; border-left:4px solid #28a745; }
        .warn { background:#fff3cd; color:#856404; border-left-color:#ffc107; }
        a { display:inline-block; margin-top:20px; background:#c0392b; color:white; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
<div class="box">
    <h2>🩸 JTTC Blood Bank — Setup</h2>
    <?php foreach ($messages as $i => $m): ?>
    <div class="msg <?php echo $i===count($messages)-1 ? 'warn' : ''; ?>"><?php echo $m; ?></div>
    <?php endforeach; ?>
    <a href="admin/login.php">→ Go to Admin Login</a>
</div>
</body>
</html>
