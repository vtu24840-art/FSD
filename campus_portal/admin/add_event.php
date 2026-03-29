<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect('login.php');

$db = getDB();
$edit_id = intval($_GET['id'] ?? 0);
$ev = null;

if ($edit_id) {
    $stmt = $db->prepare("SELECT * FROM events WHERE id=?");
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $ev = $stmt->get_result()->fetch_assoc();
    if (!$ev) redirect('admin/events.php');
}

$page_title = $ev ? 'Edit Event' : 'Add Event';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = sanitize($_POST['title'] ?? '');
    $desc     = sanitize($_POST['description'] ?? '');
    $cat_id   = intval($_POST['category_id'] ?? 0);
    $venue    = sanitize($_POST['venue'] ?? '');
    $date     = sanitize($_POST['event_date'] ?? '');
    $time     = sanitize($_POST['event_time'] ?? '');
    $end_time = sanitize($_POST['end_time'] ?? '');
    $capacity = intval($_POST['max_capacity'] ?? 100);
    $organizer= sanitize($_POST['organizer'] ?? '');
    $featured = isset($_POST['is_featured']) ? 1 : 0;
    $status   = sanitize($_POST['status'] ?? 'upcoming');
    $image_name = $ev['image'] ?? null;

    if (!$title) $errors[] = 'Title is required.';
    if (!$date)  $errors[] = 'Date is required.';
    if (!$time)  $errors[] = 'Start time is required.';

    // Image upload
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
            $errors[] = 'Invalid image type.';
        } else {
            $image_name = uniqid('ev_') . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image_name);
        }
    }

    if (empty($errors)) {
        if ($edit_id) {
            $stmt = $db->prepare("UPDATE events SET title=?,description=?,category_id=?,venue=?,event_date=?,event_time=?,end_time=?,max_capacity=?,organizer=?,is_featured=?,status=?,image=? WHERE id=?");
            $stmt->bind_param('ssissssisisssi', $title,$desc,$cat_id,$venue,$date,$time,$end_time,$capacity,$organizer,$featured,$status,$image_name,$edit_id);
        } else {
            $stmt = $db->prepare("INSERT INTO events (title,description,category_id,venue,event_date,event_time,end_time,max_capacity,organizer,is_featured,status,image) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param('ssissssiiiss', $title,$desc,$cat_id,$venue,$date,$time,$end_time,$capacity,$organizer,$featured,$status,$image_name);
        }
        $stmt->execute();
        setFlash('success', $edit_id ? 'Event updated!' : 'Event created!');
        redirect('admin/events.php');
    }
}

$categories = $db->query("SELECT * FROM categories ORDER BY name");
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="d-flex align-center gap-2 mb-4">
            <a href="events.php" class="btn btn-outline btn-sm"><i data-feather="arrow-left"></i></a>
            <h2><?= $ev ? 'Edit Event' : 'Add New Event' ?></h2>
        </div>

        <?php if ($errors): ?>
        <div class="flash flash-error" style="position:static;max-width:100%;margin-bottom:24px;flex-direction:column;align-items:flex-start;gap:4px">
            <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Event Title *</label>
                        <input type="text" name="title" class="form-control" value="<?= sanitize($ev['title'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="5"><?= sanitize($ev['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">No Category</option>
                                <?php while ($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($ev['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                                    <?= sanitize($cat['name']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Organizer</label>
                            <input type="text" name="organizer" class="form-control" value="<?= sanitize($ev['organizer'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Venue *</label>
                        <input type="text" name="venue" class="form-control" value="<?= sanitize($ev['venue'] ?? '') ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Event Date *</label>
                            <input type="date" name="event_date" class="form-control" value="<?= $ev['event_date'] ?? '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Start Time *</label>
                            <input type="time" name="event_time" class="form-control" value="<?= $ev['event_time'] ?? '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="<?= $ev['end_time'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Max Capacity</label>
                            <input type="number" name="max_capacity" class="form-control" value="<?= $ev['max_capacity'] ?? 100 ?>" min="1">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <?php foreach (['upcoming','ongoing','completed','cancelled'] as $s): ?>
                                <option value="<?= $s ?>" <?= ($ev['status'] ?? 'upcoming') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Event Image</label>
                        <?php if ($ev['image'] ?? null): ?>
                            <div class="mb-2"><img src="../uploads/<?= sanitize($ev['image']) ?>" style="height:80px;border-radius:var(--radius);object-fit:cover"> <span style="font-size:0.8rem;color:var(--ink-3)">Current image</span></div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-hint">JPG, PNG or WebP. Leave blank to keep current.</div>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
                            <input type="checkbox" name="is_featured" <?= ($ev['is_featured'] ?? 0) ? 'checked' : '' ?> style="width:16px;height:16px">
                            <span class="form-label" style="margin:0">Mark as Featured Event</span>
                        </label>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent btn-lg"><i data-feather="save"></i> <?= $ev ? 'Save Changes' : 'Create Event' ?></button>
                        <a href="events.php" class="btn btn-outline btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
