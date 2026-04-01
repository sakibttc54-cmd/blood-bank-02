<?php
require_once '../includes/config.php';
$db = getDB();
$page_title = 'রক্তের মজুদ আপডেট';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valid_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
    $updated = 0;
    foreach ($valid_groups as $bg) {
        $key = 'units_' . str_replace(['+','-'], ['p','m'], $bg);
        if (isset($_POST[$key])) {
            $units = max(0, intval($_POST[$key]));
            $g = $db->real_escape_string($bg);
            $db->query("INSERT INTO blood_stock (blood_group, units_available) VALUES ('$g', $units)
                        ON DUPLICATE KEY UPDATE units_available=$units");
            $updated++;
        }
    }
    setFlash('success', 'রক্তের মজুদ সফলভাবে আপডেট হয়েছে।');
    header('Location: blood_stock.php'); exit();
}

include 'header.php';

$stock = [];
$res = $db->query("SELECT blood_group, units_available, updated_at FROM blood_stock");
while ($r = $res->fetch_assoc()) $stock[$r['blood_group']] = $r;
?>

<div style="max-width:700px;">
<div class="admin-section">
    <div class="admin-section-header">
        <h3><i class="fas fa-tint" style="color:var(--red)"></i> রক্তের মজুদ পরিবর্তন করুন</h3>
    </div>
    <div style="padding:25px;">
        <div class="info-box"><i class="fas fa-info-circle"></i> প্রতিটি রক্তের গ্রুপের বর্তমান মজুদ পরিমাণ আপডেট করুন (ব্যাগের সংখ্যা)।</div>

        <form method="POST">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <?php
            $groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
            foreach ($groups as $bg):
                $key = 'units_' . str_replace(['+','-'], ['p','m'], $bg);
                $units = $stock[$bg]['units_available'] ?? 0;
                $updated_at = isset($stock[$bg]['updated_at']) ? date('d/m/Y H:i', strtotime($stock[$bg]['updated_at'])) : '—';
                $color = $units == 0 ? '#c0392b' : ($units <= 2 ? '#e67e22' : '#27ae60');
            ?>
            <div style="border:2px solid <?php echo $color; ?>;border-radius:10px;padding:18px;background:<?php echo $units==0?'#fdf0f0':($units<=2?'#fffbf0':'#f0fdf4'); ?>">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <span style="font-size:1.4rem;font-weight:700;color:var(--red);"><?php echo $bg; ?></span>
                    <span style="font-size:11px;color:var(--gray);">আপডেট: <?php echo $updated_at; ?></span>
                </div>
                <div class="form-group" style="margin:0;">
                    <input type="number" name="<?php echo $key; ?>" class="form-control" value="<?php echo $units; ?>" min="0" max="999" style="font-size:1.1rem;font-weight:600;text-align:center;">
                    <div style="text-align:center;font-size:12px;color:var(--gray);margin-top:5px;">ব্যাগ উপলব্ধ</div>
                </div>
            </div>
            <?php endforeach; ?>
            </div>

            <div style="text-align:center;margin-top:25px;">
                <button type="submit" class="btn btn-red" style="min-width:220px;justify-content:center;">
                    <i class="fas fa-save"></i> মজুদ সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>
</div>

<?php include 'footer.php'; ?>
