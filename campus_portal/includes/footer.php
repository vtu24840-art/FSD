
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <div class="brand-icon"><i data-feather="triangle"></i></div>
            <span>CampusConnect</span>
            <p>Connecting students through events, experiences, and opportunities.</p>
        </div>
        <div class="footer-links">
            <div class="footer-col">
                <h4>Quick Links</h4>
                <a href="<?= BASE_URL ?>">Home</a>
                <a href="<?= BASE_URL ?>events.php">All Events</a>
                <a href="<?= BASE_URL ?>register.php">Create Account</a>
            </div>
            <div class="footer-col">
                <h4>Categories</h4>
                <a href="<?= BASE_URL ?>events.php?cat=1">Academic</a>
                <a href="<?= BASE_URL ?>events.php?cat=2">Cultural</a>
                <a href="<?= BASE_URL ?>events.php?cat=3">Sports</a>
                <a href="<?= BASE_URL ?>events.php?cat=4">Technical</a>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <p><i data-feather="mail" style="width:14px;height:14px"></i> events@campus.edu</p>
                <p><i data-feather="phone" style="width:14px;height:14px"></i> +1 (555) 000-0000</p>
                <p><i data-feather="map-pin" style="width:14px;height:14px"></i> Student Activity Center</p>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> CampusConnect. Academic Event Portal.</p>
    </div>
</footer>

<script>
feather.replace();

// Mobile menu
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileMenu = document.getElementById('mobileMenu');
if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('open');
    });
}

// User dropdown
const userBtn = document.querySelector('.nav-user-btn');
if (userBtn) {
    userBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userBtn.parentElement.classList.toggle('open');
    });
    document.addEventListener('click', () => {
        document.querySelectorAll('.nav-user-menu').forEach(m => m.classList.remove('open'));
    });
}

// Auto-dismiss flash
const flash = document.getElementById('flashMsg');
if (flash) setTimeout(() => flash.style.opacity = '0', 4000);
</script>
</body>
</html>
