<?php
require_once '../includes/config.php';
$db = getDB();
$page_title = 'রক্তের অনুরোধ ব্যবস্থাপনা';

// Update status
if (isset($_GET['status']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $db->real_escape_string($_GET['status']);
    if (in_array($status, ['Pending','Fulfilled','Cancelled'])) {
        $db->query("UPDATE blood_requests SET status='$status' WHERE id=$id");
        setFlash('success', 'অনুরোধের অবস্থা আপডেট হয়েছে।');
    }
    header('Location: requests.php'); exit();
}

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->query("DELETE FROM blood_requests WHERE id=$id");
    setFlash('success', 'অনুরোধ মুছে ফেলা হয়েছে।');
    header('Location: requests.php'); exit();
}

include 'header.php';

$filter_status = isset($_GET['filter_status']) ? $db->real_escape_string($_GET['filter_status']) : '';
$filter_bg     = isset($_GET['blood_group'])   ? $db->real_escape_string($_GET['blood_group'])   : '';
$where = ['1=1'];
if ($filter_status) $where[] = "status='$filter_status'";
if ($filter_bg)     $where[] = "blood_group='$filter_bg'";
$where_str = implode(' AND ', $where);

$per_page = 12;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;
$total = $db->query("SELECT COUNT(*) as c FROM blood_requests WHERE $where_str")->fetch_assoc()['c'];
$requests = $db->query("SELECT * FROM blood_requests WHERE $where_str ORDER BY urgency='Critical' DESC, urgency='Urgent' DESC, requested_at DESC LIMIT $per_page OFFSET $offset");
$pages = ceil($total / $per_page);
?>

<div class="admin-section" style="margin-bottom:20px;">
    <div class="admin-section-header">
        <h3>রক্তের অনুরোধ তালিকা (মোট: <?php echo $total; ?>)</h3>
    </div>
    <div style="padding:15px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:150px;">
                <label style="font-size:12px;font-weight:600;">গ্রুপ অনুযায়ী</label>
                <select name="blood_group" class="form-control" style="padding:8px 12px;font-size:13px;">
                    <option value="">-- সকল --</option>
                    <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                    <option value="<?php echo $g; ?>" <?php echo $filter_bg==$g?'selected':''; ?>><?php echo $g; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:150px;">
                <label style="font-size:12px;font-weight:600;">অবস্থা</label>
                <select name="filter_status" class="form-control" style="padding:8px 12px;font-size:13px;">
                    <option value="">-- সকল --</option>
                    <option value="Pending" <?php echo $filter_status=='Pending'?'selected':''; ?>>Pending</option>
                    <option value="Fulfilled" <?php echo $filter_status=='Fulfilled'?'selected':''; ?>>Fulfilled</option>
                    <option value="Cancelled" <?php echo $filter_status=='Cancelled'?'selected':''; ?>>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="btn btn-red btn-sm" style="padding:9px 18px;"><i class="fas fa-filter"></i> ফিল্টার</button>
            <a href="requests.php" class="btn btn-sm" style="background:#6c757d;color:white;padding:9px 18px;">রিসেট</a>
        </form>
    </div>
</div>

<div class="admin-section">
    <div class="table-wrapper" style="border-radius:0;box-shadow:none;overflow-x:auto;">
        <table>
            <thead><tr><th>#</th><th>রোগীর নাম</th><th>গ্রুপ</th><th>পরিমাণ</th><th>হাসপাতাল</th><th>যোগাযোগ</th><th>ফোন</th><th>জরুরি</th><th>তারিখ</th><th>অবস্থা</th><th>কার্যক্রম</th></tr></thead>
            <tbody>
            <?php if ($requests->num_rows > 0): $i=$offset+1; while($r = $requests->fetch_assoc()): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td style="font-weight:600;"><?php echo htmlspecialchars($r['patient_name']); ?></td>
                <td><span style="background:var(--red);color:white;padding:3px 10px;border-radius:20px;font-weight:700;font-size:12px;"><?php echo $r['blood_group']; ?></span></td>
                <td><?php echo $r['units_needed']; ?> ব্যাগ</td>
                <td><?php echo htmlspecialchars($r['hospital']); ?></td>
                <td><?php echo htmlspecialchars($r['contact_name']); ?></td>
                <td><a href="tel:<?php echo $r['contact_phone']; ?>" style="color:var(--red);font-weight:600;"><?php echo $r['contact_phone']; ?></a></td>
                <td><span class="urgency-<?php echo $r['urgency']; ?>"><?php echo $r['urgency']; ?></span></td>
                <td style="white-space:nowrap;"><?php echo date('d/m/Y', strtotime($r['requested_at'])); ?></td>
                <td>
                    <?php
                    $sc = $r['status']=='Fulfilled'?'badge-green':($r['status']=='Cancelled'?'badge-red':'');
                    $ss = $r['status']=='Pending'?'background:#fff3cd;color:#856404;':'';
                    ?>
                    <span class="available-badge <?php echo $sc; ?>" style="<?php echo $ss; ?>"><?php echo $r['status']; ?></span>
                </td>
                <td style="white-space:nowrap;">
                    <?php if ($r['status'] !== 'Fulfilled'): ?>
                    <a href="?status=Fulfilled&id=<?php echo $r['id']; ?>" onclick="return confirm('সম্পন্ন হিসেবে চিহ্নিত করবেন?')" class="btn btn-success btn-sm" title="Fulfilled"><i class="fas fa-check"></i></a>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'Pending'): ?>
                    <a href="?status=Cancelled&id=<?php echo $r['id']; ?>" onclick="return confirm('বাতিল করবেন?')" class="btn btn-warning btn-sm" title="Cancel"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                    <a href="?delete=<?php echo $r['id']; ?>" onclick="return confirmDelete('এই অনুরোধটি মুছে ফেলবেন?')" class="btn btn-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="11" style="text-align:center;padding:40px;color:var(--gray);">কোনো অনুরোধ পাওয়া যায়নি।</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pages > 1): ?>
<div class="pagination" style="margin-top:20px;">
    <?php if ($page>1): ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page-1])); ?>">‹</a><?php endif; ?>
    <?php for($i=1;$i<=$pages;$i++): ?>
    <?php if($i==$page): ?><span class="current"><?php echo $i; ?></span>
    <?php else: ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$i])); ?>"><?php echo $i; ?></a><?php endif; ?>
    <?php endfor; ?>
    <?php if ($page<$pages): ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page+1])); ?>">›</a><?php endif; ?>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
