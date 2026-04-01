<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <meta name="description" content="Jashore TTC Blood Bank - রক্তদান করুন, জীবন বাঁচান। Find blood donors in Jashore.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Serif+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>

<!-- Top Bar -->
<div class="topbar">
    <div class="container">
        <div class="topbar-left">
            <span><i class="fas fa-phone"></i> +880 421-000000</span>
            <span><i class="fas fa-envelope"></i> blood@jttc.edu.bd</span>
        </div>
        <div class="topbar-right">
            <span><i class="fas fa-clock"></i> শনি–বৃহস্পতি: সকাল ৯টা – বিকাল ৫টা</span>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <a href="<?php echo SITE_URL; ?>/index.php" class="navbar-brand">
            <div class="brand-icon"><i class="fas fa-tint"></i></div>
            <div class="brand-text">
                <span class="brand-en">JTTC Blood Bank</span>
                <span class="brand-bn">যশোর টিটিসি ব্লাড ব্যাংক</span>
            </div>
        </a>
        <button class="nav-toggle" id="navToggle"><i class="fas fa-bars"></i></button>
        <ul class="nav-menu" id="navMenu">
            <li><a href="<?php echo SITE_URL; ?>/index.php" class="<?php echo $current_page=='index.php'?'active':''; ?>"><i class="fas fa-home"></i> হোম</a></li>
            <li><a href="<?php echo SITE_URL; ?>/donors.php" class="<?php echo $current_page=='donors.php'?'active':''; ?>"><i class="fas fa-search"></i> রক্তদাতা খুঁজুন</a></li>
            <li><a href="<?php echo SITE_URL; ?>/register.php" class="<?php echo $current_page=='register.php'?'active':''; ?>"><i class="fas fa-user-plus"></i> রক্তদাতা হন</a></li>
            <li><a href="<?php echo SITE_URL; ?>/request.php" class="<?php echo $current_page=='request.php'?'active':''; ?>"><i class="fas fa-hand-holding-heart"></i> রক্ত চাই</a></li>
            <li><a href="<?php echo SITE_URL; ?>/admin/login.php" class="btn-admin"><i class="fas fa-lock"></i> Admin</a></li>
        </ul>
    </div>
</nav>

<!-- Flash Message -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="flash flash-<?php echo $flash['type']; ?>">
    <div class="container">
        <i class="fas fa-<?php echo $flash['type']=='success'?'check-circle':'exclamation-circle'; ?>"></i>
        <?php echo $flash['message']; ?>
        <button class="flash-close" onclick="this.parentElement.parentElement.remove()">×</button>
    </div>
</div>
<?php endif; ?>
