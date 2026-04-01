</div><!-- /admin-content -->
</div><!-- /admin-main -->
<script src="../assets/js/main.js"></script>
<script>
const toggleBtn = document.getElementById('sidebarToggle');
const sidebar   = document.getElementById('adminSidebar');
if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', (e) => {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });
}
</script>
</body>
</html>
