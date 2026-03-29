<?php
$page_title = 'Manage Events';
require_once '../includes/config.php';
if (!isAdmin()) redirect('login.php');

$db = getDB();

// Delete
if ($_GET['delete'] ?? false) {
    $del_id = intval($_GET['delete']);
    $db->query("DELETE FROM events WHERE id = $del_id");
    setFlash('success', 'Event deleted.');
    redirect('admin/events.php');
}

$events = $db->query("SELECT e.*, c.name AS cat_name FROM events e LEFT JOIN categories c ON e.category_id = c.id ORDER BY e.event_date DESC");
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="d-flex justify-between align-center mb-4">
            <h2>Manage Events</h2>
            <a href="add_event.php" class="btn btn-accent"><i data-feather="plus"></i> Add Event</a>
        </div>

        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th><th>Title</th><th>Category</th><th>Date</th>
                            <th>Venue</th><th>Registered</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($ev = $events->fetch_assoc()): ?>
                    <tr>
                        <td style="color:var(--ink-3);font-size:0.8rem"><?= $ev['id'] ?></td>
                        <td>
                            <div style="font-weight:600"><?= sanitize($ev['title']) ?></div>
                            <?php if ($ev['is_featured']): ?><span class="badge badge-accent">Featured</span><?php endif; ?>
                        </td>
                        <td><?= $ev['cat_name'] ? '<span class="badge badge-blue">'.sanitize($ev['cat_name']).'</span>' : '—' ?></td>
                        <td style="font-size:0.85rem"><?= date('M d, Y', strtotime($ev['event_date'])) ?></td>
                        <td style="font-size:0.85rem"><?= sanitize($ev['venue']) ?></td>
                        <td>
                            <strong><?= $ev['registered_count'] ?></strong>/<?= $ev['max_capacity'] ?>
                            <div class="capacity-bar mt-1" style="width:80px"><div class="capacity-fill" style="width:<?= $ev['max_capacity']>0?round($ev['registered_count']/$ev['max_capacity']*100):0 ?>%"></div></div>
                        </td>
                        <td>
                            <span class="badge <?= $ev['status']==='upcoming'?'badge-green':($ev['status']==='completed'?'badge-ink':($ev['status']==='ongoing'?'badge-blue':'badge-red')) ?>">
                                <?= ucfirst($ev['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="../event_detail.php?id=<?= $ev['id'] ?>" class="btn btn-outline btn-sm" title="View">
                                    <i data-feather="eye"></i>
                                </a>
                                <a href="edit_event.php?id=<?= $ev['id'] ?>" class="btn btn-primary btn-sm">
                                    <i data-feather="edit-2"></i>
                                </a>
                                <a href="?delete=<?= $ev['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this event? All registrations will be removed.')" title="Delete">
                                    <i data-feather="trash-2"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
