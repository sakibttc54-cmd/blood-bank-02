<?php
require_once 'includes/config.php';
$db = getDB();
$page_title = 'রক্তদাতা নিবন্ধন';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $blood_group = trim($_POST['blood_group'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $district    = trim($_POST['district'] ?? 'Jashore');
    $age         = intval($_POST['age'] ?? 0);
    $gender      = trim($_POST['gender'] ?? '');
    $last_don    = trim($_POST['last_donation'] ?? '');
    $available   = 1;

    $valid_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

    if (empty($name))                      $errors[] = 'নাম আবশ্যক।';
    if (!in_array($blood_group,$valid_groups)) $errors[] = 'সঠিক রক্তের গ্রুপ নির্বাচন করুন।';
    if (empty($phone))                     $errors[] = 'ফোন নম্বর আবশ্যক।';
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $phone)) $errors[] = 'সঠিক ফোন নম্বর দিন।';
    if (empty($address))                   $errors[] = 'ঠিকানা আবশ্যক।';
    if ($age < 18 || $age > 65)            $errors[] = 'বয়স ১৮ থেকে ৬৫ বছরের মধ্যে হতে হবে।';
    if (!in_array($gender,['Male','Female','Other'])) $errors[] = 'লিঙ্গ নির্বাচন করুন।';

    // Duplicate phone check
    $ph = $db->real_escape_string($phone);
    $dup = $db->query("SELECT id FROM donors WHERE phone='$ph'");
    if ($dup->num_rows > 0) $errors[] = 'এই ফোন নম্বরটি ইতিমধ্যে নিবন্ধিত।';

    if (empty($errors)) {
        $n  = $db->real_escape_string($name);
        $bg = $db->real_escape_string($blood_group);
        $em = $db->real_escape_string($email);
        $ad = $db->real_escape_string($address);
        $di = $db->real_escape_string($district);
        $ge = $db->real_escape_string($gender);
        $ld = !empty($last_don) ? "'$last_don'" : 'NULL';

        $sql = "INSERT INTO donors (name,blood_group,phone,email,address,district,age,gender,last_donation,available)
                VALUES ('$n','$bg','$ph','$em','$ad','$di',$age,'$ge',$ld,$available)";
        if ($db->query($sql)) {
            setFlash('success', '✅ আপনার নিবন্ধন সফল হয়েছে! আপনাকে ধন্যবাদ রক্তদানে আগ্রহী হওয়ার জন্য।');
            header('Location: donors.php');
            exit();
        } else {
            $errors[] = 'নিবন্ধন সম্পন্ন হয়নি। আবার চেষ্টা করুন।';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1><i class="fas fa-user-plus"></i> রক্তদাতা হিসেবে নিবন্ধন করুন</h1>
        <p>আপনার তথ্য প্রদান করুন এবং একজন জীবন রক্ষাকারী হয়ে উঠুন</p>
        <div class="breadcrumb"><a href="index.php">হোম</a><span>›</span><span>নিবন্ধন</span></div>
    </div>
</div>

<section class="section section-alt">
    <div class="container">
        <div class="form-card">
            <h2><i class="fas fa-heart" style="color:var(--red)"></i> রক্তদাতা ফর্ম</h2>
            <p class="subtitle">সকল তারকা (*) চিহ্নিত তথ্য পূরণ করা বাধ্যতামূলক।</p>

            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                রক্তদানের জন্য বয়স ১৮-৬৫ বছর, ওজন কমপক্ষে ৪৫ কেজি এবং সুস্বাস্থ্যে থাকা প্রয়োজন। শেষ রক্তদানের ৩ মাস পর আবার দান করা যাবে।
            </div>

            <?php if (!empty($errors)): ?>
            <div class="flash flash-error" style="position:static;padding:12px 15px;margin-bottom:20px;border-radius:8px;">
                <ul style="margin:0;padding-left:18px;">
                    <?php foreach($errors as $e): ?><li><?php echo $e; ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-grid">
                    <div class="form-group form-group-full">
                        <label>পূর্ণ নাম *</label>
                        <input type="text" name="name" class="form-control" placeholder="আপনার পূর্ণ নাম লিখুন" value="<?php echo htmlspecialchars($_POST['name']??''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>রক্তের গ্রুপ *</label>
                        <select name="blood_group" class="form-control" required>
                            <option value="">-- নির্বাচন করুন --</option>
                            <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                            <option value="<?php echo $bg; ?>" <?php echo (($_POST['blood_group']??'')==$bg)?'selected':''; ?>><?php echo $bg; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>লিঙ্গ *</label>
                        <select name="gender" class="form-control" required>
                            <option value="">-- নির্বাচন করুন --</option>
                            <option value="Male" <?php echo (($_POST['gender']??'')=='Male')?'selected':''; ?>>পুরুষ (Male)</option>
                            <option value="Female" <?php echo (($_POST['gender']??'')=='Female')?'selected':''; ?>>মহিলা (Female)</option>
                            <option value="Other" <?php echo (($_POST['gender']??'')=='Other')?'selected':''; ?>>অন্যান্য</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>মোবাইল নম্বর *</label>
                        <input type="tel" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($_POST['phone']??''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>ইমেইল (ঐচ্ছিক)</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?php echo htmlspecialchars($_POST['email']??''); ?>">
                    </div>
                    <div class="form-group">
                        <label>বয়স *</label>
                        <input type="number" name="age" class="form-control" placeholder="বছর" min="18" max="65" value="<?php echo htmlspecialchars($_POST['age']??''); ?>" required>
                        <span class="form-help">১৮ থেকে ৬৫ বছর</span>
                    </div>
                    <div class="form-group">
                        <label>শেষ রক্তদানের তারিখ</label>
                        <input type="date" name="last_donation" class="form-control" value="<?php echo htmlspecialchars($_POST['last_donation']??''); ?>">
                        <span class="form-help">যদি আগে দান করে থাকেন</span>
                    </div>
                    <div class="form-group form-group-full">
                        <label>ঠিকানা *</label>
                        <input type="text" name="address" class="form-control" placeholder="গ্রাম/মহল্লা, উপজেলা, জেলা" value="<?php echo htmlspecialchars($_POST['address']??''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>জেলা</label>
                        <input type="text" name="district" class="form-control" placeholder="জেলা" value="<?php echo htmlspecialchars($_POST['district']??'Jashore'); ?>">
                    </div>
                </div>

                <div style="background:var(--red-bg);border-radius:8px;padding:15px;margin:20px 0;font-size:13px;">
                    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
                        <input type="checkbox" required style="margin-top:3px;flex-shrink:0;">
                        <span>আমি স্বেচ্ছায় রক্তদানে সম্মত এবং আমার দেওয়া তথ্য সঠিক। আমি বুঝি যে আমার ফোন নম্বর রক্তের প্রয়োজনে অন্যদের সাথে শেয়ার করা হবে।</span>
                    </label>
                </div>

                <div class="form-submit">
                    <button type="submit" class="btn btn-red" style="min-width:200px;justify-content:center;">
                        <i class="fas fa-heart"></i> নিবন্ধন সম্পন্ন করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
