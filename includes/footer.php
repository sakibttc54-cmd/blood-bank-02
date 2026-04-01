<!-- Footer -->
<footer class="footer">
    <div class="footer-top">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <i class="fas fa-tint"></i>
                    <div>
                        <strong>JTTC Blood Bank</strong><br>
                        <span>যশোর টিটিসি ব্লাড ব্যাংক</span>
                    </div>
                </div>
                <p>রক্তদান মহৎ কাজ। আপনার একটি ব্যাগ রক্ত একটি জীবন বাঁচাতে পারে। আসুন একসাথে রক্তদানের মাধ্যমে মানুষের পাশে দাঁড়াই।</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>দ্রুত লিঙ্ক</h4>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/index.php"><i class="fas fa-chevron-right"></i> হোম</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/donors.php"><i class="fas fa-chevron-right"></i> রক্তদাতা খুঁজুন</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/register.php"><i class="fas fa-chevron-right"></i> রক্তদাতা হিসেবে নিবন্ধন</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/request.php"><i class="fas fa-chevron-right"></i> রক্তের অনুরোধ</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>রক্তের গ্রুপসমূহ</h4>
                <div class="footer-blood-groups">
                    <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                    <a href="<?php echo SITE_URL; ?>/donors.php?blood_group=<?php echo urlencode($bg); ?>" class="bg-badge"><?php echo $bg; ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="footer-col">
                <h4>যোগাযোগ</h4>
                <ul class="contact-list">
                    <li><i class="fas fa-map-marker-alt"></i> যশোর টিটিসি, যশোর, বাংলাদেশ</li>
                    <li><i class="fas fa-phone"></i> +880 421-000000</li>
                    <li><i class="fas fa-envelope"></i> blood@jttc.edu.bd</li>
                    <li><i class="fas fa-clock"></i> শনি–বৃহস্পতি: ৯টা–৫টা</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>© <?php echo date('Y'); ?> <?php echo SITE_NAME_BN; ?> | Developed for Jashore TTC</p>
            <p>রক্তদান করুন, জীবন বাঁচান 🩸</p>
        </div>
    </div>
</footer>

<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
