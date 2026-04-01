<?php
require_once 'includes/config.php';
$db = getDB();
$page_title = 'রক্তের অনুরোধ';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name   = trim($_POST['patient_name'] ?? '');
    $blood_group    = trim($_POST['blood_group'] ?? '');
    $units_needed   = intval($_POST['units_needed'] ?? 1);
    $hospital       = trim($_POST['hospital'] ?? '');
    $contact_name   = trim($_POST['contact_name'] ?? '');
    $contact_phone  = trim($_POST['contact_phone'] ?? '');
    $urgency        = trim($_POST['urgency'] ?? 'Normal');
    $message        = trim($_POST['message'] ?? '');

    $valid_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
    $valid_urgency = ['Normal','Urgent','Critical'];

    if (empty($patient_name))                   $errors[] = 'রোগীর নাম আবশ্যক।';
    if (!in_array($blood_group, $valid_groups))  $errors[] = 'সঠিক রক্তের গ্রুপ নির্বাচন করুন।';
    if ($units_needed < 1 || $units_needed > 20) $errors[] = 'রক্তের পরিমাণ ১ থেকে ২০ ব্যাগের মধ্যে হতে হবে।';
    if (empty($hospital))                        $errors[] = 'হাসপাতালের নাম আবশ্যক।';
    if (empty($contact_name))                    $errors[] = 'যোগাযোগকারীর নাম আবশ্যক।';
    if (empty($contact_phone))                   $errors[] = 'যোগাযোগের নম্বর আবশ্যক।';
    if (!in_array($urgency, $valid_urgency))     $urgency = 'Normal';

    if (empty($errors)) {
        $pn  = $db->real_escape_string($patient_name);
        $bg  = $db->real_escape_string($blood_group);
        $hos = $db->real_escape_string($hospital);
        $cn  = $db->real_escape_string($contact_name);
        $cp  = $db->real_escape_string($contact_phone);
        $urg = $db->real_escape_string($urgency);
        $msg = $db->real_escape_string($message);

        $sql = "INSERT INTO blood_requests (patient_name,blood_group,units_needed,hospital,contact_name,contact_phone,urgency,message)
                VALUES ('$pn','$bg',$units_needed,'$hos','$cn','$cp','$urg','$msg')";
        if ($db->query($sql)) {
            setFlash('success', '✅ আপনার রক্তের অনুরোধ সফলভাবে পাঠানো হয়েছে। আমরা যত দ্রুত সম্ভব যোগাযোগ করব।');
            header('Location: index.php');
            exit();
        } else {
            $errors[] = 'অনুরোধ সম্পন্ন হয়নি। আবার চেষ্টা করুন।';
        }
    }
}

// Pending requests list
$pending = $db->query("SELECT * FROM blood_requests WHERE status='Pending' ORDER BY urgency='Critical' DESC, urgency='Urgent' DESC, requested_at DESC LIMIT 5");
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero" style="background:linear-gradient(135deg,#7b1a0e,#c0392b)">
    <div class="container">
        <h1><i class="fas fa-hand-holding-heart"></i> রক্তের অনুরোধ করুন</h1>
        <p>জরুরি রক্তের প্রয়োজনে এখানে অনুরোধ করুন</p>
        <div class="breadcrumb"><a href="index.php">হোম</a><span>›</span><span>রক্ত চাই</span></div>
    </div>
</div>

<section class="section section-alt">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 380px;gap:30px;align-items:start;">

            <div class="form-card" style="max-width:none;margin:0;">
                <h2><i class="fas fa-tint" style="color:var(--red)"></i> রক্তের জন্য আবেদন ফর্ম</h2>
                <p class="subtitle">আপনার তথ্য সঠিকভাবে পূরণ করুন, আমরা দ্রুত সাহায্য করব।</p>

                <?php if (!empty($errors)): ?>
                <div class="flash flash-error" style="position:static;padding:12px 15px;margin-bottom:20px;border-radius:8px;">
                    <ul style="margin:0;padding-left:18px;">
                        <?php foreach($errors as $e): ?><li><?php echo $e; ?></li><?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>রোগীর নাম *</label>
                            <input type="text" name="patient_name" class="form-control" placeholder="রোগীর পুরো নাম" value="<?php echo htmlspecialchars($_POST['patient_name']??''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>প্রয়োজনীয় রক্তের গ্রুপ *</label>
                            <select name="blood_group" class="form-control" required>
                                <option value="">-- গ্রুপ নির্বাচন করুন --</option>
                                <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                                <option value="<?php echo $bg; ?>" <?php echo (($_POST['blood_group']??'')==$bg)?'selected':''; ?>><?php echo $bg; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>রক্তের পরিমাণ (ব্যাগ) *</label>
                            <input type="number" name="units_needed" class="form-control" min="1" max="20" placeholder="১" value="<?php echo htmlspecialchars($_POST['units_needed']??'1'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>জরুরি অবস্থা *</label>
                            <select name="urgency" class="form-control">
                                <option value="Normal" <?php echo (($_POST['urgency']??'Normal')=='Normal')?'selected':''; ?>>সাধারণ (Normal)</option>
                                <option value="Urgent" <?php echo (($_POST['urgency']??'')=='Urgent')?'selected':''; ?>>জরুরি (Urgent)</option>
                                <option value="Critical" <?php echo (($_POST['urgency']??'')=='Critical')?'selected':''; ?>>অতি জরুরি (Critical)</option>
                            </select>
                        </div>
                        <div class="form-group form-group-full">
                            <label>হাসপাতালের নাম ও ঠিকানা *</label>
                            <input type="text" name="hospital" class="form-control" placeholder="হাসপাতালের নাম ও ঠিকানা" value="<?php echo htmlspecialchars($_POST['hospital']??''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>যোগাযোগকারীর নাম *</label>
                            <input type="text" name="contact_name" class="form-control" placeholder="আপনার নাম" value="<?php echo htmlspecialchars($_POST['contact_name']??''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>যোগাযোগের নম্বর *</label>
                            <input type="tel" name="contact_phone" class="form-control" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($_POST['contact_phone']??''); ?>" required>
                        </div>
                        <div class="form-group form-group-full">
                            <label>অতিরিক্ত তথ্য (ঐচ্ছিক)</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="রোগীর অবস্থা বা অন্য কোনো তথ্য..."><?php echo htmlspecialchars($_POST['message']??''); ?></textarea>
                        </div>
                    </div>
                    <div class="form-submit">
                        <button type="submit" class="btn btn-red" style="min-width:220px;justify-content:center;">
                            <i class="fas fa-paper-plane"></i> অনুরোধ পাঠান
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sidebar: pending requests -->
            <div>
                <div style="background:white;border-radius:12px;box-shadow:var(--shadow);overflow:hidden;">
                    <div style="background:var(--red);color:white;padding:16px 20px;font-weight:700;font-size:15px;">
                        <i class="fas fa-clock"></i> সাম্প্রতিক অনুরোধসমূহ
                    </div>
                    <div style="padding:15px;">
                        <?php if ($pending->num_rows > 0): ?>
                        <?php while($r = $pending->fetch_assoc()): ?>
                        <div style="padding:14px;border:1px solid var(--border);border-radius:8px;margin-bottom:10px;border-left:4px solid <?php echo $r['urgency']=='Critical'?'#c0392b':($r['urgency']=='Urgent'?'#e67e22':'#27ae60'); ?>">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                                <div>
                                    <div style="font-weight:600;font-size:14px;"><?php echo htmlspecialchars($r['patient_name']); ?></div>
                                    <div style="font-size:12px;color:var(--gray);margin:3px 0;"><i class="fas fa-hospital"></i> <?php echo htmlspecialchars($r['hospital']); ?></div>
                                </div>
                                <span style="background:var(--red);color:white;padding:4px 10px;border-radius:20px;font-weight:700;font-size:14px;white-space:nowrap;"><?php echo $r['blood_group']; ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                                <span class="urgency-<?php echo $r['urgency']; ?>"><?php echo $r['urgency']=='Critical'?'অতি জরুরি':($r['urgency']=='Urgent'?'জরুরি':'সাধারণ'); ?></span>
                                <a href="tel:<?php echo $r['contact_phone']; ?>" style="font-size:12px;color:var(--red);font-weight:600;"><i class="fas fa-phone"></i> কল করুন</a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <div style="text-align:center;padding:20px;color:var(--gray);font-size:14px;">কোনো সক্রিয় অনুরোধ নেই</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="background:var(--red-bg);border:1px solid #f5c6c6;border-radius:12px;padding:20px;margin-top:20px;">
                    <h4 style="color:var(--red);margin-bottom:10px;"><i class="fas fa-phone-volume"></i> জরুরি যোগাযোগ</h4>
                    <p style="font-size:14px;margin-bottom:12px;">অতি জরুরি রক্তের প্রয়োজনে সরাসরি কল করুন:</p>
                    <a href="tel:+880421000000" style="display:flex;align-items:center;gap:10px;background:var(--red);color:white;padding:12px 18px;border-radius:8px;font-weight:700;font-size:16px;">
                        <i class="fas fa-phone"></i> +880 421-000000
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<style>
@media(max-width:900px){
    .section .container > div { grid-template-columns: 1fr !important; }
}
</style>
