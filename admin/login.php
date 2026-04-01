<?php
require_once '../includes/config.php';
$db = getDB();

if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'ইউজারনেম এবং পাসওয়ার্ড দিন।';
    } else {
        $u = $db->real_escape_string($username);
        $result = $db->query("SELECT * FROM admins WHERE username='$u' LIMIT 1");
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'পাসওয়ার্ড ভুল।';
            }
        } else {
            $error = 'ইউজারনেম পাওয়া যায়নি।';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - JTTC Blood Bank</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="logo"><i class="fas fa-tint"></i></div>
        <h2>Admin Panel</h2>
        <p>যশোর টিটিসি ব্লাড ব্যাংক</p>

        <?php if ($error): ?>
        <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:20px;font-size:14px;">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label style="font-weight:600;font-size:13px;text-align:left;display:block;margin-bottom:5px;">ইউজারনেম</label>
                <div style="position:relative;">
                    <i class="fas fa-user" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#999;"></i>
                    <input type="text" name="username" class="form-control" style="padding-left:38px;" placeholder="admin" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label style="font-weight:600;font-size:13px;text-align:left;display:block;margin-bottom:5px;">পাসওয়ার্ড</label>
                <div style="position:relative;">
                    <i class="fas fa-lock" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#999;"></i>
                    <input type="password" name="password" id="password" class="form-control" style="padding-left:38px;" placeholder="••••••••" required>
                    <button type="button" onclick="togglePw()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#999;cursor:pointer;"><i class="fas fa-eye" id="eyeIcon"></i></button>
                </div>
            </div>
            <button type="submit" class="btn btn-red" style="width:100%;justify-content:center;margin-top:10px;font-size:16px;padding:13px;">
                <i class="fas fa-sign-in-alt"></i> লগইন করুন
            </button>
        </form>
        <div style="margin-top:20px;"><a href="../index.php" style="color:#888;font-size:13px;"><i class="fas fa-arrow-left"></i> মূল সাইটে যান</a></div>
        <div style="margin-top:12px;font-size:11px;color:#ccc;">Default: admin / password — পরিবর্তন করুন!</div>
    </div>
</div>
<script>
function togglePw(){
    const p=document.getElementById('password');
    const i=document.getElementById('eyeIcon');
    p.type=p.type==='password'?'text':'password';
    i.classList.toggle('fa-eye');i.classList.toggle('fa-eye-slash');
}
</script>
</body>
</html>
