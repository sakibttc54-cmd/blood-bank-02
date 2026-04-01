<?php
require_once '../includes/config.php';
$db = getDB();
$page_title = 'রক্তদাতা ব্যবস্থাপনা';

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->query("DELETE FROM donors WHERE id=$id");
    setFlash('success', 'দাতার তথ্য মুছে ফেলা হয়েছে।');
    header('Location: donors.php'); exit();
}

// Toggle availability
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $db->query("UPDATE donors SET available = 1 - available WHERE id=$id");
    setFlash('success', 'দাতার অবস্থা পরিবর্তন করা হয়েছে।');
    header('Location: donors.php'); exit();
}

include 'header.php';

// Filters & pagination
$bg  = isset($_GET['blood_group']) ? $db->real_escape_string($_GET['blood_group']) : '';
$s   = isset($_GET['search']) ? $db->real_escape_string($_GET['search']) : '';
$where = ['1=1'];
if ($bg) $where[] = "blood_group='$bg'";
if ($s)  $where[] = "(name LIKE '%$s%' OR phone LIKE '%$s%' OR address LIKE '%$s%')";
$where_str = implode(' AND ', $where);

$per_page = 15;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;
$total = $db->query("SELECT COUNT(*) as c FROM donors WHERE $where_str")->fetch_assoc()['c'];
$donors = $db->query("SELECT * FROM donors WHERE $where_str ORDER BY registered_at DESC LIMIT $per_page OFFSET $offset");
$pages = ceil($total / $per_page);
?>

<!-- Filter -->
<div class="admin-section" style="margin-bottom:20px;">
    <div class="admin-section-header"><h3>রক্তদাতা তালিকা (মোট: <?php echo $total; ?> জন)</h3>
        <a href="../register.php" target="_blank" class="btn btn-red btn-sm"><i class="fas fa-plus"></i> নতুন দাতা</a>
    </div>
    <div style="padding:15px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:150px;">
                <label style="font-size:12px;font-weight:600;">রক্তের গ্রুপ</label>
                <select name="blood_group" class="form-control" style="padding:8px 12px;font-size:13px;">
                    <option value="">-- সকল --</option>
                    <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                    <option value="<?php echo $g; ?>" <?php echo $bg==$g?'selected':''; ?>><?php echo $g; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0;flex:2;min-width:200px;">
                <label style="font-size:12px;font-weight:600;">অনুসন্ধান</label>
                <input type="text" name="search" class="form-control" style="padding:8px 12px;font-size:13px;" placeholder="নাম, ফোন বা ঠিকানা" value="<?php echo htmlspecialchars($s); ?>">
            </div>
            <button type="submit" class="btn btn-red btn-sm" style="padding:9px 18px;"><i class="fas fa-search"></i> খুঁজুন</button>
            <a href="donors.php" class="btn btn-sm" style="background:#6c757d;color:white;padding:9px 18px;">রিসেট</a>
        </form>
    </div>
</div>

<div class="admin-section">
    <div class="table-wrapper" style="border-radius:0;box-shadow:none;overflow-x:auto;">
        <table>
            <thead><tr><th>#</th><th>নাম</th><th>গ্রুপ</th><th>ফোন</th><th>বয়স/লিঙ্গ</th><th>ঠিকানা</th><th>শেষ দান</th><th>অবস্থা</th><th>কার্যক্রম</th></tr></thead>
            <tbody>
            <?php if ($donors->num_rows > 0): ?>
            <?php $i = $offset+1; while($d = $donors->fetch_assoc()): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td style="font-weight:600;"><?php echo htmlspecialchars($d['name']); ?></td>
                <td><span style="background:var(--red);color:white;padding:3px 10px;border-radius:20px;font-weight:700;font-size:12px;"><?php echo $d['blood_group']; ?></span></td>
                <td><a href="tel:<?php echo $d['phone']; ?>" style="color:var(--red);font-weight:600;"><?php echo $d['phone']; ?></a></td>
                <td><?php echo $d['age']; ?> / <?php echo $d['gender']=='Male'?'পুরুষ':'মহিলা'; ?></td>
                <td><?php echo htmlspecialchars($d['address']); ?></td>
                <td><?php echo $d['last_donation'] ? date('d/m/Y', strtotime($d['last_donation'])) : '—'; ?></td>
                <td>
                    <a href="?toggle=<?php echo $d['id']; ?>" onclick="return confirm('অবস্থা পরিবর্তন করবেন?')" class="available-badge <?php echo $d['available']?'badge-green':'badge-red'; ?>" style="cursor:pointer;text-decoration:none;">
                        <?php echo $d['available']?'সক্রিয়':'অনুপলব্ধ'; ?>
                    </a>
                </td>
                <td>
                    <a href="?delete=<?php echo $d['id']; ?>" onclick="return confirmDelete('এই দাতাকে মুছে ফেলবেন?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--gray);">কোনো দাতা পাওয়া যায়নি।</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<?php if ($pages > 1): ?>
<div class="pagination" style="margin-top:20px;">
    <?php if ($page > 1): ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page-1])); ?>">‹</a><?php endif; ?>
    <?php for($i=1;$i<=$pages;$i++): ?>
    <?php if($i==$page): ?><span class="current"><?php echo $i; ?></span>
    <?php else: ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$i])); ?>"><?php echo $i; ?></a><?php endif; ?>
    <?php endfor; ?>
    <?php if ($page < $pages): ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page+1])); ?>">›</a><?php endif; ?>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
