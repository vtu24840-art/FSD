<?php
require_once 'includes/config.php';
$db = getDB();

$id = intval($_GET['id'] ?? 0);
if (!$id) { redirect('events.php'); }

$stmt = $db->prepare("SELECT e.*, c.name AS cat_name, c.color AS cat_color FROM events e LEFT JOIN categories c ON e.category_id = c.id WHERE e.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$ev = $stmt->get_result()->fetch_assoc();
if (!$ev) { redirect('events.php'); }

$page_title = $ev['title'];

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $action = $_POST['action'] ?? '';
    $user_id = $_SESSION['user_id'];

    if ($action === 'register') {
        // Check already registered
        $chk = $db->prepare("SELECT id FROM registrations WHERE user_id=? AND event_id=?");
        $chk->bind_param('ii', $user_id, $id);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            setFlash('error', 'You are already registered for this event.');
        } elseif ($ev['registered_count'] >= $ev['max_capacity']) {
            setFlash('error', 'Sorry, this event is fully booked.');
        } else {
            $ticket = generateTicketCode();
            $ins = $db->prepare("INSERT INTO registrations (user_id, event_id, ticket_code) VALUES (?,?,?)");
            $ins->bind_param('iis', $user_id, $id, $ticket);
            if ($ins->execute()) {
                $db->query("UPDATE events SET registered_count = registered_count + 1 WHERE id = $id");
                setFlash('success', "Registered! Your ticket code: $ticket");
            } else {
                setFlash('error', 'Registration failed. Try again.');
            }
        }
    } elseif ($action === 'cancel') {
        $del = $db->prepare("DELETE FROM registrations WHERE user_id=? AND event_id=?");
        $del->bind_param('ii', $user_id, $id);
        if ($del->execute() && $del->affected_rows > 0) {
            $db->query("UPDATE events SET registered_count = GREATEST(0, registered_count - 1) WHERE id = $id");
            setFlash('success', 'Registration cancelled successfully.');
        }
    }
    redirect("event_detail.php?id=$id");
}

// Re-fetch after possible update
$stmt->execute();
$ev = $stmt->get_result()->fetch_assoc();

$is_registered = false;
$my_ticket = null;
if (isLoggedIn()) {
    $chk = $db->prepare("SELECT ticket_code FROM registrations WHERE user_id=? AND event_id=?");
    $chk->bind_param('ii', $_SESSION['user_id'], $id);
    $chk->execute();
    $reg = $chk->get_result()->fetch_assoc();
    if ($reg) { $is_registered = true; $my_ticket = $reg['ticket_code']; }
}

$pct  = $ev['max_capacity'] > 0 ? round($ev['registered_count']/$ev['max_capacity']*100) : 0;
$full = $ev['registered_count'] >= $ev['max_capacity'];

require_once 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a> <span>/</span>
            <a href="<?= BASE_URL ?>events.php">Events</a> <span>/</span>
            <?= sanitize($ev['title']) ?>
        </div>
    </div>
</div>

<section class="section-sm">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 360px;gap:32px;align-items:start">
            <!-- Main -->
            <div>
                <!-- Image -->
                <div style="border-radius:var(--radius-lg);overflow:hidden;margin-bottom:28px;background:var(--ink);height:320px;display:flex;align-items:center;justify-content:center;">
                    <?php if ($ev['image']): ?>
                        <img src="uploads/<?= sanitize($ev['image']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
                    <?php else: ?>
                        <div style="text-align:center;color:rgba(255,255,255,0.2)"><i data-feather="calendar" style="width:80px;height:80px"></i></div>
                    <?php endif; ?>
                </div>

                <!-- Title & Badges -->
                <div class="d-flex align-center gap-1 flex-wrap mb-2">
                    <?php if ($ev['cat_name']): ?><span class="badge badge-blue"><?= sanitize($ev['cat_name']) ?></span><?php endif; ?>
                    <span class="badge <?= $ev['status'] === 'upcoming' ? 'badge-green' : ($ev['status'] === 'completed' ? 'badge-ink' : 'badge-amber') ?>">
                        <?= ucfirst($ev['status']) ?>
                    </span>
                    <?php if ($ev['is_featured']): ?><span class="badge badge-accent">★ Featured</span><?php endif; ?>
                </div>

                <h1 style="font-size:2rem;margin-bottom:16px"><?= sanitize($ev['title']) ?></h1>

                <!-- Meta grid -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:28px">
                    <div class="card" style="border-left:3px solid var(--accent)">
                        <div class="card-body" style="padding:16px">
                            <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-3);margin-bottom:4px">Date & Time</div>
                            <div style="font-weight:600"><?= date('l, F d Y', strtotime($ev['event_date'])) ?></div>
                            <div style="font-size:0.875rem;color:var(--ink-3)"><?= date('g:i A', strtotime($ev['event_time'])) ?><?php if ($ev['end_time']): ?> — <?= date('g:i A', strtotime($ev['end_time'])) ?><?php endif; ?></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body" style="padding:16px">
                            <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-3);margin-bottom:4px">Venue</div>
                            <div style="font-weight:600"><?= sanitize($ev['venue']) ?></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body" style="padding:16px">
                            <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-3);margin-bottom:4px">Organizer</div>
                            <div style="font-weight:600"><?= sanitize($ev['organizer'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body" style="padding:16px">
                            <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-3);margin-bottom:4px">Capacity</div>
                            <div style="font-weight:600"><?= $ev['registered_count'] ?> / <?= $ev['max_capacity'] ?></div>
                            <div class="capacity-bar mt-1"><div class="capacity-fill" style="width:<?= $pct ?>%"></div></div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <h3 class="mb-2">About this Event</h3>
                <div style="color:var(--ink-2);line-height:1.8;white-space:pre-line"><?= sanitize($ev['description']) ?></div>
            </div>

            <!-- Sidebar -->
            <div style="position:sticky;top:80px">
                <!-- Registration Card -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 style="font-size:1.1rem">Registration</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($is_registered): ?>
                            <div style="background:var(--green-light);border-radius:var(--radius);padding:14px;margin-bottom:16px;text-align:center">
                                <div style="color:var(--green);font-weight:700;margin-bottom:4px">✓ You're Registered!</div>
                                <div style="font-size:0.8rem;color:var(--green)">Ticket: <strong><?= $my_ticket ?></strong></div>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="action" value="cancel">
                                <button type="submit" class="btn btn-danger w-full" onclick="return confirm('Cancel your registration?')">
                                    <i data-feather="x-circle"></i> Cancel Registration
                                </button>
                            </form>
                        <?php elseif (!isLoggedIn()): ?>
                            <p class="text-muted mb-3" style="font-size:0.875rem">Please login to register for this event.</p>
                            <a href="login.php?redirect=event_detail.php?id=<?= $id ?>" class="btn btn-primary w-full"><i data-feather="log-in"></i> Login to Register</a>
                            <div class="text-center mt-2" style="font-size:0.8rem;color:var(--ink-3)">Don't have an account? <a href="register.php" style="color:var(--accent)">Sign up</a></div>
                        <?php elseif ($full): ?>
                            <div style="background:var(--red-light);border-radius:var(--radius);padding:14px;text-align:center;color:var(--red);font-weight:600">
                                Event is Fully Booked
                            </div>
                        <?php elseif ($ev['status'] !== 'upcoming'): ?>
                            <div style="background:var(--ivory-2);border-radius:var(--radius);padding:14px;text-align:center;color:var(--ink-3)">
                                Registration is closed
                            </div>
                        <?php else: ?>
                            <div class="d-flex justify-between mb-2" style="font-size:0.85rem">
                                <span class="text-muted">Available spots</span>
                                <strong><?= $ev['max_capacity'] - $ev['registered_count'] ?></strong>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="action" value="register">
                                <button type="submit" class="btn btn-accent w-full btn-lg"><i data-feather="check-circle"></i> Register Now</button>
                            </form>
                            <p class="text-muted text-center mt-2" style="font-size:0.75rem">Free registration · No payment required</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Event Summary -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-center gap-1 mb-2">
                            <i data-feather="users" style="width:16px;height:16px;color:var(--ink-3)"></i>
                            <span style="font-size:0.85rem"><?= $ev['registered_count'] ?> people registered</span>
                        </div>
                        <div class="capacity-bar" style="height:6px;margin-bottom:12px">
                            <div class="capacity-fill" style="width:<?= $pct ?>%"></div>
                        </div>
                        <a href="events.php" class="btn btn-outline w-full btn-sm"><i data-feather="arrow-left"></i> Back to Events</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width: 900px) {
    .container > div[style*="grid-template-columns:1fr 360px"] {
        grid-template-columns: 1fr !important;
    }
}
</style>
<?php require_once 'includes/footer.php'; ?>
