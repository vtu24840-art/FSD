<?php
$page_title = 'My Events';
require_once 'includes/config.php';
if (!isLoggedIn()) { setFlash('error', 'Please login first.'); redirect('login.php'); }

$db = getDB();
$user_id = $_SESSION['user_id'];

$my_regs = $db->prepare("
    SELECT r.*, e.title, e.event_date, e.event_time, e.venue, e.status AS event_status,
           c.name AS cat_name
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    LEFT JOIN categories c ON e.category_id = c.id
    WHERE r.user_id = ?
    ORDER BY e.event_date DESC
");
$my_regs->bind_param('i', $user_id);
$my_regs->execute();
$regs = $my_regs->get_result();

require_once 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="<?= BASE_URL ?>">Home</a> <span>/</span> My Events</div>
        <h1>My Registrations</h1>
        <p>All events you've registered for</p>
    </div>
</div>

<section class="section-sm">
    <div class="container">
        <?php if ($regs->num_rows > 0): ?>
        <div class="stats-grid mb-4">
            <?php
            $all = $regs->fetch_all(MYSQLI_ASSOC);
            $upcoming_count  = count(array_filter($all, fn($r) => $r['event_status'] === 'upcoming'));
            $attended_count  = count(array_filter($all, fn($r) => $r['attendance_status'] === 'attended'));
            $total_count     = count($all);
            ?>
            <div class="stat-card">
                <div class="stat-card-icon" style="background:var(--blue-light)"><i data-feather="calendar" style="color:var(--blue)"></i></div>
                <div class="stat-card-num"><?= $total_count ?></div>
                <div class="stat-card-label">Total Registrations</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon" style="background:var(--green-light)"><i data-feather="clock" style="color:var(--green)"></i></div>
                <div class="stat-card-num"><?= $upcoming_count ?></div>
                <div class="stat-card-label">Upcoming Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon" style="background:var(--accent-light)"><i data-feather="check-circle" style="color:var(--accent)"></i></div>
                <div class="stat-card-num"><?= $attended_count ?></div>
                <div class="stat-card-label">Events Attended</div>
            </div>
        </div>

        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date & Time</th>
                            <th>Venue</th>
                            <th>Ticket Code</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all as $reg): ?>
                        <tr>
                            <td>
                                <div style="font-weight:600"><?= sanitize($reg['title']) ?></div>
                                <?php if ($reg['cat_name']): ?><span class="badge badge-blue" style="margin-top:4px"><?= sanitize($reg['cat_name']) ?></span><?php endif; ?>
                            </td>
                            <td>
                                <div><?= date('M d, Y', strtotime($reg['event_date'])) ?></div>
                                <div style="font-size:0.8rem;color:var(--ink-3)"><?= date('g:i A', strtotime($reg['event_time'])) ?></div>
                            </td>
                            <td style="font-size:0.875rem"><?= sanitize($reg['venue']) ?></td>
                            <td><span class="ticket-code" style="font-family:monospace;background:var(--ivory);padding:4px 8px;border-radius:var(--radius);font-size:0.8rem;font-weight:700;color:var(--accent)"><?= $reg['ticket_code'] ?></span></td>
                            <td>
                                <?php
                                $stat = $reg['attendance_status'];
                                $badge = $stat === 'attended' ? 'badge-green' : ($stat === 'absent' ? 'badge-red' : 'badge-amber');
                                ?>
                                <span class="badge <?= $badge ?>"><?= ucfirst($stat) ?></span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="event_detail.php?id=<?= $reg['event_id'] ?>" class="btn btn-outline btn-sm">View</a>
                                    <?php if ($reg['event_status'] === 'upcoming'): ?>
                                    <form method="POST" action="event_detail.php?id=<?= $reg['event_id'] ?>" style="display:inline">
                                        <input type="hidden" name="action" value="cancel">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Cancel registration?')">Cancel</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i data-feather="calendar"></i>
            <h3>No Registrations Yet</h3>
            <p>You haven't registered for any events. Explore upcoming events and join!</p>
            <a href="events.php" class="btn btn-accent mt-3"><i data-feather="search"></i> Browse Events</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
