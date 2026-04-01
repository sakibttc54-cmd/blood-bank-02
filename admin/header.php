<?php requireAdmin(); ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin | JTTC Blood Bank</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    .sidebar-toggle {
        display:none; position:fixed; top:15px; left:15px; z-index:200;
        background:var(--red); color:white; border:none; border-radius:8px;
        width:40px; height:40px; font-size:16px; cursor:pointer;
    }
    @media(max-width:768px){
        .sidebar-toggle { display:flex; align-items:center; justify-content:center; }
        .admin-sidebar { transform: translateX(-100%); transition: transform 0.3s; display:block !important; }
        .admin-sidebar.open { transform: translateX(0); }
        .admin-main { margin-left:0 !important; }
        .admin-topbar h1 { padding-left:50px; }
    }
    </style>
</head>
<body>
<button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
<div class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <i class="fas fa-tint" style="font-size:22px;"></i>
        <div><div style="font-size:14px;font-weight:700;">JTTC Blood Bank</div><div style="font-size:11px;opacity:.7;">Admin Panel</div></div>
    </div>
    <nav>
        <?php $cp = basename($_SERVER['PHP_SELF']); ?>
        <a href="dashboard.php" class="<?php echo $cp=='dashboard.php'?'active':''; ?>"><i class="fas fa-tachometer-alt"></i> ড্যাশবোর্ড</a>
        <a href="donors.php" class="<?php echo $cp=='donors.php'?'active':''; ?>"><i class="fas fa-users"></i> রক্তদাতা</a>
        <a href="requests.php" class="<?php echo $cp=='requests.php'?'active':''; ?>"><i class="fas fa-hand-holding-heart"></i> রক্তের অনুরোধ</a>
        <a href="blood_stock.php" class="<?php echo $cp=='blood_stock.php'?'active':''; ?>"><i class="fas fa-tint"></i> রক্তের মজুদ</a>
        <a href="change_password.php" class="<?php echo $cp=='change_password.php'?'active':''; ?>"><i class="fas fa-key"></i> পাসওয়ার্ড পরিবর্তন</a>
        <div class="sidebar-logout">
            <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> মূল সাইট দেখুন</a>
            <a href="logout.php" style="color:#e74c3c !important;"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
        </div>
    </nav>
</div>
<div class="admin-main">
<div class="admin-topbar">
    <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
    <div style="display:flex;align-items:center;gap:15px;font-size:14px;color:var(--gray);">
        <span><i class="fas fa-user-shield" style="color:var(--red)"></i> <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
        <a href="logout.php" style="color:var(--red);font-weight:600;"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
    </div>
</div>
<div class="admin-content">
<?php $flash = getFlash(); if ($flash): ?>
<div class="flash flash-<?php echo $flash['type']; ?>" style="border-radius:8px;margin-bottom:20px;padding:12px 18px;position:static;">
    <div style="display:flex;align-items:center;gap:10px;">
        <i class="fas fa-<?php echo $flash['type']=='success'?'check-circle':'exclamation-circle'; ?>"></i>
        <?php echo $flash['message']; ?>
    </div>
</div>
<?php endif; ?>
