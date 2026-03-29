<aside class="admin-sidebar">
    <div class="admin-sidebar-title">CampusConnect Admin</div>
    <?php $ap = basename($_SERVER['PHP_SELF'], '.php'); ?>
    <nav class="admin-nav">
        <a href="<?= BASE_URL ?>admin/" class="<?= $ap==='index'?'active':'' ?>">
            <i data-feather="grid"></i> Dashboard
        </a>
        <a href="<?= BASE_URL ?>admin/events.php" class="<?= $ap==='events'||$ap==='add_event'||$ap==='edit_event'?'active':'' ?>">
            <i data-feather="calendar"></i> Events
        </a>
        <a href="<?= BASE_URL ?>admin/registrations.php" class="<?= $ap==='registrations'?'active':'' ?>">
            <i data-feather="check-square"></i> Registrations
        </a>
        <a href="<?= BASE_URL ?>admin/students.php" class="<?= $ap==='students'?'active':'' ?>">
            <i data-feather="users"></i> Students
        </a>
        <a href="<?= BASE_URL ?>admin/announcements.php" class="<?= $ap==='announcements'?'active':'' ?>">
            <i data-feather="bell"></i> Announcements
        </a>
        <div style="border-top:1px solid rgba(255,255,255,0.08);margin:12px 0"></div>
        <a href="<?= BASE_URL ?>"><i data-feather="home"></i> View Portal</a>
        <a href="<?= BASE_URL ?>logout.php"><i data-feather="log-out"></i> Logout</a>
    </nav>
</aside>
