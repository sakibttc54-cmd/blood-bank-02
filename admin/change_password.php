<?php
require_once '../includes/config.php';
$db = getDB();
$page_title = 'পাসওয়ার্ড পরিবর্তন';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = trim($_POST['current_password'] ?? '');
    $new     = trim($_POST['new_password'] ?? '');
    $confirm = trim($_POST['confirm_password'] ?? '');

    $admin_id = $_SESSION['admin_id'];
    $res = $db->query("SELECT password FROM admins WHERE id=$admin_id");
    $admin = $res->fetch_assoc();

    if (!password_verify($current, $admin['password'])) {
        setFlash('error', 'বর্তমান পাসওয়ার্ড ভুল।');
    } elseif (strlen($new) < 6) {
        setFlash('error', 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।');
    } elseif ($new !== $confirm) {
        setFlash('error', 'নিশ্চিতকরণ পাসওয়ার্ড মিলছে না।');
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $db->query("UPDATE admins SET password='$hashed' WHERE id=$admin_id");
        setFlash('success', '✅ পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।');
    }
    header('Location: change_password.php'); exit();
}

include 'header.php';
?>

<div style="max-width:480px;">
<div class="admin-section">
    <div class="admin-section-header"><h3><i class="fas fa-key" style="color:var(--red)"></i> পাসওয়ার্ড পরিবর্তন</h3></div>
    <div style="padding:25px;">
        <div class="info-box"><i class="fas fa-shield-alt"></i> নিরাপত্তার জন্য শক্তিশালী পাসওয়ার্ড ব্যবহার করুন।</div>
        <form method="POST">
            <div class="form-group" style="margin-bottom:18px;">
                <label style="font-weight:600;margin-bottom:6px;display:block;">বর্তমান পাসওয়ার্ড *</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom:18px;">
                <label style="font-weight:600;margin-bottom:6px;display:block;">নতুন পাসওয়ার্ড *</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
                <span class="form-help">কমপক্ষে ৬ অক্ষর</span>
            </div>
            <div class="form-group" style="margin-bottom:25px;">
                <label style="font-weight:600;margin-bottom:6px;display:block;">পাসওয়ার্ড নিশ্চিত করুন *</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-red" style="width:100%;justify-content:center;"><i class="fas fa-save"></i> পাসওয়ার্ড পরিবর্তন করুন</button>
        </form>
    </div>
</div>
</div>

<?php include 'footer.php'; ?>
