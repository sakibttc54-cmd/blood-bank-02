<?php
require_once '../includes/config.php';
$db = getDB();
$page_title = 'ড্যাশবোর্ড';
include 'header.php';

$total_donors    = $db->query("SELECT COUNT(*) as c FROM donors")->fetch_assoc()['c'];
$active_donors   = $db->query("SELECT COUNT(*) as c FROM donors WHERE available=1")->fetch_assoc()['c'];
$total_requests  = $db->query("SELECT COUNT(*) as c FROM blood_requests")->fetch_assoc()['c'];
$pending_req     = $db->query("SELECT COUNT(*) as c FROM blood_requests WHERE status='Pending'")->fetch_assoc()['c'];
$fulfilled_req   = $db->query("SELECT COUNT(*) as c FROM blood_requests WHERE status='Fulfilled'")->fetch_assoc()['c'];

// Recent donors
$recent_donors = $db->query("SELECT * FROM donors ORDER BY registered_at DESC LIMIT 5");
// Recent requests
$recent_requests = $db->query("SELECT * FROM blood_requests ORDER BY requested_at DESC LIMIT 5");
// Blood stock
$stock = $db->query("SELECT * FROM blood_stock ORDER BY blood_group");
?>

<!-- Stats Cards -->
<div class="admin-cards">
    <div class="admin-card">
        <div class="admin-card-icon icon-red"><i class="fas fa-users"></i></div>
        <div><div class="admin-card-num"><?php echo $total_donors; ?></div><div class="admin-card-lbl">মোট রক্তদাতা</div></div>
    </div>
    <div class="admin-card">
        <div class="admin-card-icon icon-green"><i class="fas fa-user-check"></i></div>
        <div><div class="admin-card-num"><?php echo $active_donors; ?></div><div class="admin-card-lbl">সক্রিয় দাতা</div></div>
    </div>
    <div class="admin-card">
        <div class="admin-card-icon icon-orange"><i class="fas fa-hand-holding-heart"></i></div>
        <div><div class="admin-card-num"><?php echo $pending_req; ?></div><div class="admin-card-lbl">অপেক্ষমাণ অনুরোধ</div></div>
    </div>
    <div class="admin-card">
        <div class="admin-card-icon icon-blue"><i class="fas fa-check-double"></i></div>
        <div><div class="admin-card-num"><?php echo $fulfilled_req; ?></div><div class="admin-card-lbl">সম্পন্ন অনুরোধ</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:25px;">

<!-- Blood Stock -->
<div class="admin-section">
    <div class="admin-section-header">
        <h3><i class="fas fa-tint" style="color:var(--red)"></i> রক্তের মজুদ</h3>
        <a href="blood_stock.php" class="btn btn-red btn-sm">আপডেট করুন</a>
    </div>
    <div style="padding:15px;display:grid;grid-template-columns:repeat(4,1fr);gap:10px;">
        <?php while($s = $stock->fetch_assoc()): ?>
        <div style="text-align:center;background:<?php echo $s['units_available']==0?'#fdf0f0':($s['units_available']<=2?'#fffbf0':'#f0fdf4'); ?>;border-radius:8px;padding:12px 8px;border:1px solid <?php echo $s['units_available']==0?'#f5c6c6':($s['units_available']<=2?'#fde8a0':'#b7e4c7'); ?>">
            <div style="font-size:1.2rem;font-weight:700;color:var(--red);"><?php echo $s['blood_group']; ?></div>
            <div style="font-size:1.4rem;font-weight:700;"><?php echo $s['units_available']; ?></div>
            <div style="font-size:11px;color:var(--gray);">ব্যাগ</div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-section">
    <div class="admin-section-header"><h3>দ্রুত কার্যক্রম</h3></div>
    <div style="padding:20px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <a href="../register.php" target="_blank" class="btn btn-red btn-sm" style="justify-content:center;"><i class="fas fa-user-plus"></i> নতুন দাতা যোগ</a>
        <a href="donors.php" class="btn btn-info btn-sm" style="justify-content:center;"><i class="fas fa-users"></i> সকল দাতা</a>
        <a href="requests.php" class="btn btn-warning btn-sm" style="justify-content:center;"><i class="fas fa-list"></i> সকল অনুরোধ</a>
        <a href="blood_stock.php" class="btn btn-success btn-sm" style="justify-content:center;"><i class="fas fa-tint"></i> স্টক আপডেট</a>
        <a href="../index.php" target="_blank" class="btn btn-sm" style="background:#6c757d;color:white;justify-content:center;"><i class="fas fa-external-link-alt"></i> সাইট দেখুন</a>
        <a href="change_password.php" class="btn btn-sm" style="background:#343a40;color:white;justify-content:center;"><i class="fas fa-key"></i> পাসওয়ার্ড</a>
    </div>
</div>
</div>

<!-- Recent Donors -->
<div class="admin-section" style="margin-top:25px;">
    <div class="admin-section-header">
        <h3>সাম্প্রতিক নিবন্ধিত দাতা</h3>
        <a href="donors.php" class="btn btn-red btn-sm">সকল দেখুন</a>
    </div>
    <div class="table-wrapper" style="border-radius:0;box-shadow:none;">
        <table>
            <thead><tr><th>নাম</th><th>রক্তের গ্রুপ</th><th>ফোন</th><th>ঠিকানা</th><th>অবস্থা</th><th>নিবন্ধনের তারিখ</th></tr></thead>
            <tbody>
            <?php while($d = $recent_donors->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($d['name']); ?></td>
                <td><span style="background:var(--red);color:white;padding:3px 10px;border-radius:20px;font-weight:700;font-size:12px;"><?php echo $d['blood_group']; ?></span></td>
                <td><?php echo $d['phone']; ?></td>
                <td><?php echo htmlspecialchars($d['address']); ?></td>
                <td><span class="available-badge <?php echo $d['available']?'badge-green':'badge-red'; ?>"><?php echo $d['available']?'সক্রিয়':'অনুপলব্ধ'; ?></span></td>
                <td><?php echo date('d/m/Y', strtotime($d['registered_at'])); ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Requests -->
<div class="admin-section" style="margin-top:25px;">
    <div class="admin-section-header">
        <h3>সাম্প্রতিক রক্তের অনুরোধ</h3>
        <a href="requests.php" class="btn btn-red btn-sm">সকল দেখুন</a>
    </div>
    <div class="table-wrapper" style="border-radius:0;box-shadow:none;">
        <table>
            <thead><tr><th>রোগীর নাম</th><th>গ্রুপ</th><th>হাসপাতাল</th><th>যোগাযোগ</th><th>জরুরি</th><th>অবস্থা</th></tr></thead>
            <tbody>
            <?php while($r = $recent_requests->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['patient_name']); ?></td>
                <td><span style="background:var(--red);color:white;padding:3px 10px;border-radius:20px;font-weight:700;font-size:12px;"><?php echo $r['blood_group']; ?></span></td>
                <td><?php echo htmlspecialchars($r['hospital']); ?></td>
                <td><?php echo $r['contact_phone']; ?></td>
                <td><span class="urgency-<?php echo $r['urgency']; ?>"><?php echo $r['urgency']; ?></span></td>
                <td><span class="available-badge <?php echo $r['status']=='Fulfilled'?'badge-green':($r['status']=='Cancelled'?'badge-red':''); ?>" style="<?php echo $r['status']=='Pending'?'background:#fff3cd;color:#856404;':'' ?>"><?php echo $r['status']; ?></span></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
