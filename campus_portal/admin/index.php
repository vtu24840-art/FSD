<?php
$page_title = 'Admin Dashboard';
require_once '../includes/config.php';
if (!isAdmin()) { setFlash('error', 'Access denied.'); redirect('login.php'); }

$db = getDB();
$stats = $db->query("SELECT
    (SELECT COUNT(*) FROM events) AS total_events,
    (SELECT COUNT(*) FROM events WHERE status='upcoming') AS upcoming_events,
    (SELECT COUNT(*) FROM users WHERE role='student') AS total_students,
    (SELECT COUNT(*) FROM registrations) AS total_registrations
")->fetch_assoc();

$recent_events = $db->query("SELECT e.*, c.name AS cat_name FROM events e LEFT JOIN categories c ON e.category_id = c.id ORDER BY e.created_at DESC LIMIT 5");
$recent_regs   = $db->query("SELECT r.*, u.full_name, u.student_id, e.title AS event_title FROM registrations r JOIN users u ON r.user_id = u.id JOIN events e ON r.event_id = e.id ORDER BY r.registration_date DESC LIMIT 8");
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="d-flex justify-between align-center mb-4 flex-wrap gap-2">
            <div>
                <h2 style="margin-bottom:4px">Dashboard</h2>
                <p class="text-muted">Welcome back, <?= sanitize($_SESSION['full_name']) ?></p>
            </div>
            <a href="add_event.php" class="btn btn-accent"><i data-feather="plus"></i> New Event</a>
        </div>

        <!-- Stats -->
        <div class="stats-grid mb-4">
            <div class="stat-card">
                <div class="stat-card-icon" style="background:var(--blue-light)"><i data-feather="calendar" style="color:var(--blue)"></i></div>
                <div class="stat-card-num"><?= $stats['total_events'] ?></div>
                <div class="stat-card-label">Total Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon" style="background:var(--green-light)"><i data-feather="clock" style="color:var(--green)"></i></div>
                <div class="stat-card-num"><?= $stats['upcoming_events'] ?></div>
                <div class="stat-card-label">Upcoming Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon" style="background:var(--purple-light)"><i data-feather="users" style="color:var(--purple)"></i></div>
                <div class="stat-card-num"><?= $stats['total_students'] ?></div>
                <div class="stat-card-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon" style="background:var(--accent-light)"><i data-feather="check-circle" style="color:var(--accent)"></i></div>
                <div class="stat-card-num"><?= $stats['total_registrations'] ?></div>
                <div class="stat-card-label">Total Registrations</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
            <!-- Recent Events -->
            <div class="card">
                <div class="card-header d-flex justify-between align-center">
                    <h3 style="font-size:1rem">Recent Events</h3>
                    <a href="events.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>Title</th><th>Date</th><th>Reg.</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php while ($ev = $recent_events->fetch_assoc()): ?>
                        <tr>
                            <td><a href="edit_event.php?id=<?= $ev['id'] ?>" style="font-weight:500;color:var(--ink)"><?= sanitize(substr($ev['title'], 0, 30)) ?>...</a></td>
                            <td style="font-size:0.8rem"><?= date('M d', strtotime($ev['event_date'])) ?></td>
                            <td><?= $ev['registered_count'] ?>/<?= $ev['max_capacity'] ?></td>
                            <td><span class="badge <?= $ev['status']==='upcoming'?'badge-green':($ev['status']==='completed'?'badge-ink':'badge-amber') ?>"><?= $ev['status'] ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Registrations -->
            <div class="card">
                <div class="card-header d-flex justify-between align-center">
                    <h3 style="font-size:1rem">Recent Registrations</h3>
                    <a href="registrations.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>Student</th><th>Event</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php while ($reg = $recent_regs->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div style="font-weight:500"><?= sanitize($reg['full_name']) ?></div>
                                <div style="font-size:0.75rem;color:var(--ink-3)"><?= sanitize($reg['student_id']) ?></div>
                            </td>
                            <td style="font-size:0.8rem"><?= sanitize(substr($reg['event_title'], 0, 25)) ?>...</td>
                            <td style="font-size:0.75rem;color:var(--ink-3)"><?= date('M d', strtotime($reg['registration_date'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>.admin-layout { display:flex; } @media(max-width:900px){.admin-sidebar{display:none!important}}</style>
<?php require_once '../includes/footer.php'; ?>
