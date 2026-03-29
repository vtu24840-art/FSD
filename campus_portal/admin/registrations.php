<?php
$page_title = 'Manage Registrations';
require_once '../includes/config.php';
if (!isAdmin()) redirect('login.php');

$db = getDB();

// Update attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reg_id'])) {
    $reg_id = intval($_POST['reg_id']);
    $attendance = sanitize($_POST['attendance']);
    $stmt = $db->prepare("UPDATE registrations SET attendance_status=? WHERE id=?");
    $stmt->bind_param('si', $attendance, $reg_id);
    $stmt->execute();
    setFlash('success', 'Attendance updated.');
    redirect('admin/registrations.php' . ($_GET['event_id'] ? '?event_id='.$_GET['event_id'] : ''));
}

// Filter by event
$event_id = intval($_GET['event_id'] ?? 0);
$search   = sanitize($_GET['search'] ?? '');

$where = ["1=1"];
$params = []; $types = '';
if ($event_id) { $where[] = "r.event_id = ?"; $params[] = $event_id; $types .= 'i'; }
if ($search)   { $where[] = "(u.full_name LIKE ? OR u.student_id LIKE ? OR r.ticket_code LIKE ?)"; $s="%$search%"; $params[]=$s;$params[]=$s;$params[]=$s; $types.='sss'; }

$where_sql = implode(' AND ', $where);
$sql = "SELECT r.*, u.full_name, u.student_id, u.email, u.department, e.title AS event_title, e.event_date
        FROM registrations r
        JOIN users u ON r.user_id = u.id
        JOIN events e ON r.event_id = e.id
        WHERE $where_sql
        ORDER BY r.registration_date DESC";

$stmt = $db->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$regs = $stmt->get_result();

$events_list = $db->query("SELECT id, title FROM events ORDER BY event_date DESC");
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="d-flex justify-between align-center mb-4 flex-wrap gap-2">
            <h2>Registrations</h2>
            <div style="font-size:0.875rem;color:var(--ink-3)"><?= $regs->num_rows ?> total records</div>
        </div>

        <!-- Filter -->
        <form method="GET" class="filter-bar mb-4">
            <div class="search-wrapper">
                <i data-feather="search"></i>
                <input type="text" name="search" class="form-control" placeholder="Search student or ticket..." value="<?= $search ?>">
            </div>
            <select name="event_id" class="form-control" style="max-width:260px">
                <option value="">All Events</option>
                <?php while ($ev = $events_list->fetch_assoc()): ?>
                <option value="<?= $ev['id'] ?>" <?= $event_id == $ev['id'] ? 'selected' : '' ?>><?= sanitize(substr($ev['title'], 0, 40)) ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary"><i data-feather="filter"></i> Filter</button>
            <?php if ($search || $event_id): ?><a href="registrations.php" class="btn btn-outline">Clear</a><?php endif; ?>
        </form>

        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Student ID</th>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Ticket Code</th>
                            <th>Attendance</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($regs->num_rows > 0):
                        $all_regs = $regs->fetch_all(MYSQLI_ASSOC);
                        foreach ($all_regs as $reg): ?>
                        <tr>
                            <td>
                                <div style="font-weight:600"><?= sanitize($reg['full_name']) ?></div>
                                <div style="font-size:0.75rem;color:var(--ink-3)"><?= sanitize($reg['email']) ?></div>
                            </td>
                            <td style="font-size:0.85rem"><?= sanitize($reg['student_id']) ?></td>
                            <td>
                                <div style="font-size:0.85rem;font-weight:500"><?= sanitize(substr($reg['event_title'], 0, 30)) ?>...</div>
                                <div style="font-size:0.75rem;color:var(--ink-3)"><?= date('M d, Y', strtotime($reg['event_date'])) ?></div>
                            </td>
                            <td style="font-size:0.8rem;color:var(--ink-3)"><?= date('M d, Y', strtotime($reg['registration_date'])) ?></td>
                            <td>
                                <span style="font-family:monospace;font-size:0.82rem;background:var(--ivory);padding:3px 8px;border-radius:var(--radius);font-weight:700;color:var(--accent)">
                                    <?= $reg['ticket_code'] ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $a = $reg['attendance_status'];
                                $b = $a==='attended' ? 'badge-green' : ($a==='absent' ? 'badge-red' : 'badge-amber');
                                ?>
                                <span class="badge <?= $b ?>"><?= ucfirst($a) ?></span>
                            </td>
                            <td>
                                <form method="POST" style="display:flex;gap:6px;align-items:center">
                                    <input type="hidden" name="reg_id" value="<?= $reg['id'] ?>">
                                    <select name="attendance" class="form-control" style="padding:5px 8px;font-size:0.8rem;width:120px">
                                        <option value="registered" <?= $a==='registered'?'selected':'' ?>>Registered</option>
                                        <option value="attended"   <?= $a==='attended'  ?'selected':'' ?>>Attended</option>
                                        <option value="absent"     <?= $a==='absent'    ?'selected':'' ?>>Absent</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm"><i data-feather="check"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach;
                    else: ?>
                        <tr><td colspan="7" class="text-center" style="padding:40px;color:var(--ink-3)">No registrations found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
