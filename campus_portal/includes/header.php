<?php
require_once __DIR__ . '/config.php';
$flash = getFlash();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' — Campus Portal' : 'Campus Event Portal'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>

<!-- Flash Message -->
<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>" id="flashMsg">
    <i data-feather="<?= $flash['type'] === 'success' ? 'check-circle' : 'alert-circle' ?>"></i>
    <?= sanitize($flash['message']) ?>
    <button onclick="this.parentElement.remove()"><i data-feather="x"></i></button>
</div>
<?php endif; ?>

<!-- Navigation -->
<nav class="navbar">
    <div class="nav-container">
        <a href="<?= BASE_URL ?>" class="nav-brand">
            <div class="brand-icon"><i data-feather="triangle"></i></div>
            <span>CampusConnect</span>
        </a>
        <div class="nav-links">
            <a href="<?= BASE_URL ?>" class="<?= $current_page === 'index' ? 'active' : '' ?>">Home</a>
            <a href="<?= BASE_URL ?>events.php" class="<?= $current_page === 'events' ? 'active' : '' ?>">Events</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>my_events.php" class="<?= $current_page === 'my_events' ? 'active' : '' ?>">My Events</a>
                <?php if (isAdmin()): ?>
                    <a href="<?= BASE_URL ?>admin/" class="btn btn-outline btn-sm">Admin Panel</a>
                <?php endif; ?>
                <div class="nav-user-menu">
                    <button class="nav-user-btn">
                        <div class="user-avatar"><?= strtoupper(substr($_SESSION['full_name'], 0, 1)) ?></div>
                        <span><?= explode(' ', $_SESSION['full_name'])[0] ?></span>
                        <i data-feather="chevron-down"></i>
                    </button>
                    <div class="user-dropdown">
                        <a href="<?= BASE_URL ?>profile.php"><i data-feather="user"></i> Profile</a>
                        <a href="<?= BASE_URL ?>my_events.php"><i data-feather="calendar"></i> My Events</a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= BASE_URL ?>logout.php" class="text-danger"><i data-feather="log-out"></i> Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php" class="btn btn-outline btn-sm">Login</a>
                <a href="<?= BASE_URL ?>register.php" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn"><i data-feather="menu"></i></button>
    </div>
    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="<?= BASE_URL ?>">Home</a>
        <a href="<?= BASE_URL ?>events.php">Events</a>
        <?php if (isLoggedIn()): ?>
            <a href="<?= BASE_URL ?>my_events.php">My Events</a>
            <a href="<?= BASE_URL ?>profile.php">Profile</a>
            <?php if (isAdmin()): ?><a href="<?= BASE_URL ?>admin/">Admin Panel</a><?php endif; ?>
            <a href="<?= BASE_URL ?>logout.php">Logout</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>login.php">Login</a>
            <a href="<?= BASE_URL ?>register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
