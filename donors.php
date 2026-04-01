<?php
require_once 'includes/config.php';
$db = getDB();
$page_title = 'রক্তদাতা খুঁজুন';

// Filters
$blood_group = isset($_GET['blood_group']) ? escape($_GET['blood_group']) : '';
$location    = isset($_GET['location']) ? escape($_GET['location']) : '';
$gender      = isset($_GET['gender']) ? escape($_GET['gender']) : '';
$available   = isset($_GET['available']) ? escape($_GET['available']) : '1';

// Pagination
$per_page = 9;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

// Build WHERE
$where = ['1=1'];
if ($blood_group) $where[] = "blood_group = '$blood_group'";
if ($location)    $where[] = "(address LIKE '%$location%' OR district LIKE '%$location%')";
if ($gender)      $where[] = "gender = '$gender'";
if ($available === '1') $where[] = "available = 1";
$where_str = implode(' AND ', $where);

$total = $db->query("SELECT COUNT(*) as c FROM donors WHERE $where_str")->fetch_assoc()['c'];
$donors = $db->query("SELECT * FROM donors WHERE $where_str ORDER BY available DESC, registered_at DESC LIMIT $per_page OFFSET $offset");
$pages = ceil($total / $per_page);

$valid_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1><i class="fas fa-search"></i> রক্তদাতা খুঁজুন</h1>
        <p>আপনার প্রয়োজনীয় রক্তের গ্রুপ অনুযায়ী দাতা খুঁজুন</p>
        <div class="breadcrumb"><a href="index.php">হোম</a><span>›</span><span>রক্তদাতা</span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <!-- Filter -->
        <div class="search-filter">
            <form method="GET">
                <div class="filter-grid">
                    <div class="form-group">
                        <label>রক্তের গ্রুপ</label>
                        <select name="blood_group" class="form-control">
                            <option value="">-- সকল গ্রুপ --</option>
                            <?php foreach($valid_groups as $bg): ?>
                            <option value="<?php echo $bg; ?>" <?php echo $blood_group==$bg?'selected':''; ?>><?php echo $bg; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>এলাকা / জেলা</label>
                        <input type="text" name="location" class="form-control" placeholder="যেমন: যশোর সদর" value="<?php echo htmlspecialchars($location); ?>">
                    </div>
                    <div class="form-group">
                        <label>লিঙ্গ</label>
                        <select name="gender" class="form-control">
                            <option value="">-- সকলে --</option>
                            <option value="Male" <?php echo $gender=='Male'?'selected':''; ?>>পুরুষ (Male)</option>
                            <option value="Female" <?php echo $gender=='Female'?'selected':''; ?>>মহিলা (Female)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>প্রাপ্যতা</label>
                        <select name="available" class="form-control">
                            <option value="1" <?php echo $available=='1'?'selected':''; ?>>সক্রিয় দাতা</option>
                            <option value="" <?php echo $available==''?'selected':''; ?>>সকল দাতা</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-red" style="width:100%;justify-content:center;"><i class="fas fa-search"></i> খুঁজুন</button>
                    </div>
                </div>
            </form>
        </div>

        <p style="margin-bottom:20px;color:var(--gray);font-size:14px;">
            <i class="fas fa-info-circle"></i> মোট <strong><?php echo $total; ?> জন</strong> দাতা পাওয়া গেছে
            <?php if($blood_group): ?> — রক্তের গ্রুপ: <strong><?php echo $blood_group; ?></strong><?php endif; ?>
        </p>

        <?php if ($donors->num_rows > 0): ?>
        <div class="donors-grid">
            <?php while($d = $donors->fetch_assoc()): ?>
            <div class="donor-card">
                <div class="donor-header">
                    <div class="donor-avatar" style="background:linear-gradient(135deg,<?php echo bloodGroupColor($d['blood_group']); ?>,<?php echo bloodGroupColor($d['blood_group']).'bb'; ?>)">
                        <?php echo $d['blood_group']; ?>
                    </div>
                    <div>
                        <div class="donor-name"><?php echo htmlspecialchars($d['name']); ?></div>
                        <div class="donor-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($d['address']); ?></div>
                    </div>
                </div>
                <div class="donor-info">
                    <div class="info-item"><div class="lbl">রক্তের গ্রুপ</div><div class="val" style="color:var(--red);font-size:1.1rem;font-weight:700;"><?php echo $d['blood_group']; ?></div></div>
                    <div class="info-item"><div class="lbl">বয়স</div><div class="val"><?php echo $d['age']; ?> বছর</div></div>
                    <div class="info-item"><div class="lbl">লিঙ্গ</div><div class="val"><?php echo $d['gender']=='Male'?'পুরুষ':($d['gender']=='Female'?'মহিলা':'অন্যান্য'); ?></div></div>
                    <div class="info-item"><div class="lbl">শেষ দান</div><div class="val"><?php echo $d['last_donation'] ? date('d/m/Y', strtotime($d['last_donation'])) : 'তথ্য নেই'; ?></div></div>
                </div>
                <?php if ($d['email']): ?>
                <div style="font-size:13px;color:var(--gray);margin-bottom:12px;"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($d['email']); ?></div>
                <?php endif; ?>
                <div class="donor-footer">
                    <span class="available-badge <?php echo $d['available']?'badge-green':'badge-red'; ?>">
                        <i class="fas fa-circle" style="font-size:8px"></i>
                        <?php echo $d['available']?'সক্রিয়':'অনুপলব্ধ'; ?>
                    </span>
                    <?php if($d['available']): ?>
                    <a href="tel:<?php echo $d['phone']; ?>" class="btn-call"><i class="fas fa-phone"></i> <?php echo $d['phone']; ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$page-1])); ?>">‹ আগে</a>
            <?php endif; ?>
            <?php for($i=1; $i<=$pages; $i++): ?>
            <?php if($i==$page): ?>
            <span class="current"><?php echo $i; ?></span>
            <?php else: ?>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$i])); ?>"><?php echo $i; ?></a>
            <?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $pages): ?>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$page+1])); ?>">পরে ›</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="no-results">
            <i class="fas fa-user-slash"></i>
            <h3>কোনো রক্তদাতা পাওয়া যায়নি</h3>
            <p>অনুসন্ধানের মানদণ্ড পরিবর্তন করে চেষ্টা করুন অথবা রক্তের জন্য অনুরোধ করুন।</p>
            <a href="request.php" class="btn btn-red" style="margin-top:15px"><i class="fas fa-hand-holding-heart"></i> রক্তের অনুরোধ করুন</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
