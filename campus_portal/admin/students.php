<?php
$page_title = 'Manage Students';
require_once '../includes/config.php';
if (!isAdmin()) redirect('login.php');

$db = getDB();

// Delete student
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $db->query("DELETE FROM users WHERE id=$del_id AND role='student'");
    setFlash('success', 'Student removed.');
    redirect('admin/students.php');
}

$search = sanitize($_GET['search'] ?? '');
$dept   = sanitize($_GET['dept'] ?? '');

$where = ["role='student'"];
$params = []; $types = '';
if ($search) { $where[] = "(full_name LIKE ? OR email LIKE ? OR student_id LIKE ?)"; $s="%$search%"; $params[]=$s;$params[]=$s;$params[]=$s; $types.='sss'; }
if ($dept)   { $where[] = "department=?"; $params[]=$dept; $types.='s'; }

$where_sql = implode(' AND ', $where);
$stmt = $db->prepare("SELECT u.*, (SELECT COUNT(*) FROM registrations r WHERE r.user_id=u.id) AS reg_count FROM users u WHERE $where_sql ORDER BY created_at DESC");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$students = $stmt->get_result();

$departments = $db->query("SELECT DISTINCT department FROM users WHERE role='student' AND department != '' ORDER BY department");
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="d-flex justify-between align-center mb-4 flex-wrap gap-2">
            <h2>Students</h2>
            <div style="font-size:0.875rem;color:var(--ink-3)"><?= $students->num_rows ?> students</div>
        </div>

        <form method="GET" class="filter-bar mb-4">
            <div class="search-wrapper">
                <i data-feather="search"></i>
                <input type="text" name="search" class="form-control" placeholder="Name, email, or ID..." value="<?= $search ?>">
            </div>
            <select name="dept" class="form-control" style="max-width:200px">
                <option value="">All Departments</option>
                <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= sanitize($d['department']) ?>" <?= $dept===$d['department']?'selected':'' ?>><?= sanitize($d['department']) ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary"><i data-feather="filter"></i> Filter</button>
            <?php if ($search||$dept): ?><a href="students.php" class="btn btn-outline">Clear</a><?php endif; ?>
        </form>

        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Name</th><th>Student ID</th><th>Email</th><th>Department</th><th>Year</th><th>Registrations</th><th>Joined</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php
                    $all = $students->fetch_all(MYSQLI_ASSOC);
                    if (count($all) > 0):
                        foreach ($all as $s): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:34px;height:34px;border-radius:50%;background:var(--ink);color:var(--ivory);display:flex;align-items:center;justify-content:center;font-size:0.85rem;font-weight:700;flex-shrink:0">
                                        <?= strtoupper(substr($s['full_name'],0,1)) ?>
                                    </div>
                                    <div style="font-weight:600"><?= sanitize($s['full_name']) ?></div>
                                </div>
                            </td>
                            <td style="font-family:monospace;font-size:0.85rem"><?= sanitize($s['student_id']) ?></td>
                            <td style="font-size:0.85rem"><?= sanitize($s['email']) ?></td>
                            <td style="font-size:0.85rem"><?= sanitize($s['department'] ?: '—') ?></td>
                            <td><?= $s['year_of_study'] ? 'Year '.$s['year_of_study'] : '—' ?></td>
                            <td>
                                <a href="registrations.php?search=<?= urlencode($s['student_id']) ?>" style="color:var(--accent);font-weight:600">
                                    <?= $s['reg_count'] ?> event<?= $s['reg_count']!=1?'s':'' ?>
                                </a>
                            </td>
                            <td style="font-size:0.8rem;color:var(--ink-3)"><?= date('M d, Y', strtotime($s['created_at'])) ?></td>
                            <td>
                                <a href="?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Remove this student? Their registrations will also be deleted.')">
                                    <i data-feather="trash-2"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach;
                    else: ?>
                        <tr><td colspan="8" class="text-center" style="padding:40px;color:var(--ink-3)">No students found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
