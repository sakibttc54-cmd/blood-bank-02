<?php
require_once 'includes/config.php';
$db = getDB();
$page_title = 'হোম';

// Blood stock
$stock = [];
$res = $db->query("SELECT blood_group, units_available FROM blood_stock ORDER BY blood_group");
while ($r = $res->fetch_assoc()) $stock[$r['blood_group']] = $r['units_available'];

// Stats
$total_donors = $db->query("SELECT COUNT(*) as c FROM donors")->fetch_assoc()['c'];
$available_donors = $db->query("SELECT COUNT(*) as c FROM donors WHERE available=1")->fetch_assoc()['c'];
$total_requests = $db->query("SELECT COUNT(*) as c FROM blood_requests")->fetch_assoc()['c'];
$fulfilled = $db->query("SELECT COUNT(*) as c FROM blood_requests WHERE status='Fulfilled'")->fetch_assoc()['c'];

// Recent donors
$recent_donors = $db->query("SELECT * FROM donors WHERE available=1 ORDER BY registered_at DESC LIMIT 6");

// Recent urgent requests
$urgent_requests = $db->query("SELECT * FROM blood_requests WHERE status='Pending' AND urgency IN ('Urgent','Critical') ORDER BY requested_at DESC LIMIT 3");
?>
<?php include 'includes/header.php'; ?>

<!-- Hero -->
<section class="hero">
    <div class="container hero-content">
        <div class="hero-grid">
            <div>
                <div class="hero-badge"><i class="fas fa-heart"></i> রক্তদান করুন, জীবন বাঁচান</div>
                <h1>যশোর টিটিসি<br><span>ব্লাড ব্যাংক</span></h1>
                <p class="hero-sub">আপনার রক্ত কারো জীবন বাঁচাতে পারে। আজই রক্তদাতা হিসেবে নিবন্ধন করুন অথবা রক্তের প্রয়োজনে আবেদন করুন।</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn btn-white"><i class="fas fa-user-plus"></i> রক্তদাতা হন</a>
                    <a href="request.php" class="btn btn-outline-white"><i class="fas fa-hand-holding-heart"></i> রক্ত চাই</a>
                </div>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="num" data-target="<?php echo $total_donors; ?>">০</span>
                    <span class="lbl">মোট রক্তদাতা</span>
                </div>
                <div class="hero-stat">
                    <span class="num" data-target="<?php echo $available_donors; ?>">০</span>
                    <span class="lbl">সক্রিয় দাতা</span>
                </div>
                <div class="hero-stat">
                    <span class="num" data-target="<?php echo $fulfilled; ?>">০</span>
                    <span class="lbl">জীবন বাঁচানো</span>
                </div>
                <div class="hero-stat">
                    <span class="num">৮</span>
                    <span class="lbl">রক্তের গ্রুপ</span>
                </div>
                <div class="hero-stat">
                    <span class="num" data-target="<?php echo $total_requests; ?>">০</span>
                    <span class="lbl">মোট অনুরোধ</span>
                </div>
                <div class="hero-stat">
                    <span class="num">২৪/৭</span>
                    <span class="lbl">সেবা</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Search -->
<div class="quick-search">
    <div class="container">
        <form method="GET" action="donors.php">
            <div class="search-box">
                <div class="form-group">
                    <label>রক্তের গ্রুপ</label>
                    <select name="blood_group" class="form-control">
                        <option value="">-- গ্রুপ বেছে নিন --</option>
                        <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                        <option value="<?php echo $bg; ?>"><?php echo $bg; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>জেলা / এলাকা</label>
                    <input type="text" name="location" class="form-control" placeholder="যেমন: যশোর সদর">
                </div>
                <div class="form-group">
                    <label>লিঙ্গ</label>
                    <select name="gender" class="form-control">
                        <option value="">-- সকলে --</option>
                        <option value="Male">পুরুষ</option>
                        <option value="Female">মহিলা</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-red" style="width:100%;justify-content:center;">
                        <i class="fas fa-search"></i> রক্তদাতা খুঁজুন
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Blood Availability -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>🩸 রক্তের প্রাপ্যতা</h2>
            <div class="divider"></div>
            <p>বর্তমানে আমাদের কাছে উপলব্ধ রক্তের পরিমাণ</p>
        </div>
        <div class="blood-grid">
            <?php
            $blood_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
            foreach($blood_groups as $bg):
                $units = $stock[$bg] ?? 0;
                $avail_class = $units == 0 ? 'avail-no' : ($units <= 2 ? 'avail-low' : 'avail-yes');
                $avail_text = $units == 0 ? 'অনুপলব্ধ' : ($units <= 2 ? 'স্বল্প পরিমাণ' : 'পাওয়া যাচ্ছে');
            ?>
            <a href="donors.php?blood_group=<?php echo urlencode($bg); ?>" class="blood-card">
                <span class="blood-type"><?php echo $bg; ?></span>
                <div class="blood-units"><?php echo $units; ?> ব্যাগ উপলব্ধ</div>
                <span class="blood-avail <?php echo $avail_class; ?>"><?php echo $avail_text; ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Urgent Requests -->
<?php $urgent_requests_arr = []; while($r = $urgent_requests->fetch_assoc()) $urgent_requests_arr[] = $r; ?>
<?php if (!empty($urgent_requests_arr)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2>🚨 জরুরি রক্তের প্রয়োজন</h2>
            <div class="divider"></div>
            <p>এই মুহূর্তে জরুরি রক্তের প্রয়োজন আছে এমন কেসগুলো</p>
        </div>
        <div class="donors-grid">
            <?php foreach($urgent_requests_arr as $r): ?>
            <div class="donor-card" style="border-left-color:<?php echo $r['urgency']=='Critical'?'#c0392b':'#e67e22'; ?>">
                <div class="donor-header">
                    <div class="donor-avatar" style="background:linear-gradient(135deg,<?php echo $r['urgency']=='Critical'?'#c0392b,#96281b':'#e67e22,#d35400'; ?>)">
                        <?php echo $r['blood_group']; ?>
                    </div>
                    <div>
                        <div class="donor-name"><?php echo htmlspecialchars($r['patient_name']); ?></div>
                        <div class="donor-location"><i class="fas fa-hospital"></i> <?php echo htmlspecialchars($r['hospital']); ?></div>
                    </div>
                </div>
                <div class="donor-info">
                    <div class="info-item"><div class="lbl">রক্তের গ্রুপ</div><div class="val"><?php echo $r['blood_group']; ?></div></div>
                    <div class="info-item"><div class="lbl">প্রয়োজন</div><div class="val"><?php echo $r['units_needed']; ?> ব্যাগ</div></div>
                </div>
                <div class="donor-footer">
                    <span class="urgency-<?php echo $r['urgency']; ?>"><?php echo $r['urgency']=='Critical'?'অতি জরুরি':($r['urgency']=='Urgent'?'জরুরি':'সাধারণ'); ?></span>
                    <a href="tel:<?php echo $r['contact_phone']; ?>" class="btn-call"><i class="fas fa-phone"></i> <?php echo $r['contact_phone']; ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:25px;">
            <a href="request.php" class="btn btn-red"><i class="fas fa-plus"></i> রক্তের অনুরোধ করুন</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Recent Donors -->
<section class="section <?php echo empty($urgent_requests_arr)?'section-alt':''; ?>">
    <div class="container">
        <div class="section-header">
            <h2>সক্রিয় রক্তদাতাগণ</h2>
            <div class="divider"></div>
            <p>আমাদের সাম্প্রতিক নিবন্ধিত রক্তদাতাগণ</p>
        </div>
        <?php if ($recent_donors->num_rows > 0): ?>
        <div class="donors-grid">
            <?php while($d = $recent_donors->fetch_assoc()): ?>
            <div class="donor-card">
                <div class="donor-header">
                    <div class="donor-avatar"><?php echo $d['blood_group']; ?></div>
                    <div>
                        <div class="donor-name"><?php echo htmlspecialchars($d['name']); ?></div>
                        <div class="donor-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($d['address']); ?></div>
                    </div>
                </div>
                <div class="donor-info">
                    <div class="info-item"><div class="lbl">রক্তের গ্রুপ</div><div class="val" style="color:var(--red);font-size:1.1rem;"><?php echo $d['blood_group']; ?></div></div>
                    <div class="info-item"><div class="lbl">বয়স</div><div class="val"><?php echo $d['age']; ?> বছর</div></div>
                    <div class="info-item"><div class="lbl">লিঙ্গ</div><div class="val"><?php echo $d['gender']=='Male'?'পুরুষ':($d['gender']=='Female'?'মহিলা':'অন্যান্য'); ?></div></div>
                    <div class="info-item"><div class="lbl">শেষ দান</div><div class="val"><?php echo $d['last_donation'] ? date('d/m/Y', strtotime($d['last_donation'])) : 'নেই'; ?></div></div>
                </div>
                <div class="donor-footer">
                    <span class="available-badge badge-green"><i class="fas fa-circle" style="font-size:8px"></i> সক্রিয়</span>
                    <a href="tel:<?php echo $d['phone']; ?>" class="btn-call"><i class="fas fa-phone"></i> যোগাযোগ</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="text-align:center;margin-top:30px;">
            <a href="donors.php" class="btn btn-outline-red"><i class="fas fa-users"></i> সকল রক্তদাতা দেখুন</a>
        </div>
        <?php else: ?>
        <div class="no-results"><i class="fas fa-user-slash"></i><h3>এখনো কোনো রক্তদাতা নিবন্ধিত হননি</h3><p>প্রথম রক্তদাতা হন!</p><a href="register.php" class="btn btn-red" style="margin-top:15px">নিবন্ধন করুন</a></div>
        <?php endif; ?>
    </div>
</section>

<!-- How it works -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2>কিভাবে কাজ করে?</h2>
            <div class="divider"></div>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-icon"><i class="fas fa-user-plus"></i><span class="step-num">১</span></div>
                <h4>নিবন্ধন করুন</h4>
                <p>বিনামূল্যে রক্তদাতা হিসেবে নিবন্ধন করুন</p>
            </div>
            <div class="step-card">
                <div class="step-icon"><i class="fas fa-search"></i><span class="step-num">২</span></div>
                <h4>খুঁজুন</h4>
                <p>রক্তের গ্রুপ ও এলাকা দিয়ে দাতা খুঁজুন</p>
            </div>
            <div class="step-card">
                <div class="step-icon"><i class="fas fa-phone-alt"></i><span class="step-num">৩</span></div>
                <h4>যোগাযোগ করুন</h4>
                <p>সরাসরি রক্তদাতার সাথে যোগাযোগ করুন</p>
            </div>
            <div class="step-card">
                <div class="step-icon"><i class="fas fa-heart"></i><span class="step-num">৪</span></div>
                <h4>জীবন বাঁচান</h4>
                <p>রক্তদানের মাধ্যমে একটি জীবন বাঁচান</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item"><i class="fas fa-users"></i><span class="num" data-target="<?php echo $total_donors; ?>">০</span><span class="lbl">মোট নিবন্ধিত দাতা</span></div>
            <div class="stat-item"><i class="fas fa-tint"></i><span class="num" data-target="<?php echo $fulfilled; ?>">০</span><span class="lbl">সফলভাবে সম্পন্ন</span></div>
            <div class="stat-item"><i class="fas fa-hand-holding-heart"></i><span class="num" data-target="<?php echo $total_requests; ?>">০</span><span class="lbl">রক্তের অনুরোধ</span></div>
            <div class="stat-item"><i class="fas fa-map-marker-alt"></i><span class="num">১</span><span class="lbl">সেবা কেন্দ্র</span></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
