<?php
$page_title = 'Announcements';
require_once '../includes/config.php';
if (!isAdmin()) redirect('login.php');

$db = getDB();

// Delete
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $db->query("DELETE FROM announcements WHERE id=$del_id");
    setFlash('success', 'Announcement deleted.');
    redirect('admin/announcements.php');
}

// Add
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = sanitize($_POST['title'] ?? '');
    $content = sanitize($_POST['content'] ?? '');
    $user_id = $_SESSION['user_id'];

    if (!$title)   $errors[] = 'Title is required.';
    if (!$content) $errors[] = 'Content is required.';

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO announcements (title, content, posted_by) VALUES (?,?,?)");
        $stmt->bind_param('ssi', $title, $content, $user_id);
        $stmt->execute();
        setFlash('success', 'Announcement posted!');
        redirect('admin/announcements.php');
    }
}

$announcements = $db->query("SELECT a.*, u.full_name FROM announcements a LEFT JOIN users u ON a.posted_by=u.id ORDER BY a.created_at DESC");
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <h2 class="mb-4">Announcements</h2>

        <!-- Add Form -->
        <div class="card mb-4">
            <div class="card-header"><h3 style="font-size:1rem">Post New Announcement</h3></div>
            <div class="card-body">
                <?php if ($errors): ?>
                <div class="flash flash-error" style="position:static;max-width:100%;margin-bottom:16px">
                    <?php foreach ($errors as $e): ?><?= $e ?><br><?php endforeach; ?>
                </div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="Announcement title..." value="<?= sanitize($_POST['title'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Content *</label>
                        <textarea name="content" class="form-control" rows="4" placeholder="Write your announcement..." required><?= sanitize($_POST['content'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-accent"><i data-feather="send"></i> Post Announcement</button>
                </form>
            </div>
        </div>

        <!-- Existing Announcements -->
        <?php if ($announcements->num_rows > 0): ?>
        <div style="display:flex;flex-direction:column;gap:16px">
            <?php while ($ann = $announcements->fetch_assoc()): ?>
            <div class="announcement-card">
                <div class="d-flex justify-between align-center mb-2">
                    <h4><?= sanitize($ann['title']) ?></h4>
                    <a href="?delete=<?= $ann['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this announcement?')">
                        <i data-feather="trash-2"></i>
                    </a>
                </div>
                <p style="color:var(--ink-2)"><?= sanitize($ann['content']) ?></p>
                <div class="meta">
                    Posted by <?= sanitize($ann['full_name'] ?? 'Admin') ?> · <?= date('M d, Y g:i A', strtotime($ann['created_at'])) ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i data-feather="bell"></i>
            <h3>No Announcements</h3>
            <p>Post an announcement above to notify students.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
