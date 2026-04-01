<?php
// =============================================
// Database Configuration - Jashore TTC Blood Bank
// =============================================
// Update these values with your InfinityFree credentials

define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_username');   // Your InfinityFree DB username
define('DB_PASS', 'your_db_password');   // Your InfinityFree DB password
define('DB_NAME', 'your_db_name');       // Your InfinityFree DB name

define('SITE_NAME', 'Jashore TTC Blood Bank');
define('SITE_NAME_BN', 'যশোর টিটিসি ব্লাড ব্যাংক');
define('SITE_URL', '');  // Leave blank if in root folder
define('ADMIN_EMAIL', 'admin@example.com');

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('<div style="font-family:sans-serif;padding:30px;color:#c0392b;background:#fdf0ed;border-left:5px solid #c0392b;margin:20px;">
                <h3>⚠️ Database Connection Failed</h3>
                <p>Please update <strong>includes/config.php</strong> with your InfinityFree database credentials.</p>
                <p>Error: ' . $conn->connect_error . '</p>
            </div>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

// Sanitize input
function sanitize($data) {
    $db = getDB();
    return htmlspecialchars(strip_tags(trim($db->real_escape_string($data))));
}

function escape($data) {
    $db = getDB();
    return $db->real_escape_string(trim($data));
}

// Check admin login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit();
    }
}

// Flash messages
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Blood group color mapping
function bloodGroupColor($bg) {
    $colors = [
        'A+' => '#e74c3c', 'A-' => '#c0392b',
        'B+' => '#e67e22', 'B-' => '#d35400',
        'AB+' => '#8e44ad', 'AB-' => '#6c3483',
        'O+' => '#27ae60', 'O-' => '#1e8449'
    ];
    return $colors[$bg] ?? '#c0392b';
}
