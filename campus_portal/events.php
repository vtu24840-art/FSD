<?php
$page_title = 'Events';
require_once 'includes/header.php';
$db = getDB();

// Filters
$search   = sanitize($_GET['search'] ?? '');
$cat_id   = intval($_GET['cat'] ?? 0);
$status   = sanitize($_GET['status'] ?? 'upcoming');
$page     = max(1, intval($_GET['page'] ?? 1));
$per_page = 9;
$offset   = ($page - 1) * $per_page;

// Build query
$where = ["1=1"];
$params = [];
$types  = '';

if ($search) {
    $where[] = "(e.title LIKE ? OR e.description LIKE ? OR e.venue LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s; $params[] = $s;
    $types .= 'sss';
}
if ($cat_id) {
    $where[] = "e.category_id = ?";
    $params[] = $cat_id;
    $types .= 'i';
}
if ($status !== '') {
    $where[] = "e.status = ?";
    $params[] = $status;
    $types .= 's';
}

$where_sql = implode(' AND ', $where);

// Count
$count_sql = "SELECT COUNT(*) FROM events e WHERE $where_sql";
$stmt = $db->prepare($count_sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = $stmt->get_result()->fetch_row()[0];
$pages = ceil($total / $per_page);

// Fetch events
$sql = "SELECT e.*, c.name AS cat_name, c.color AS cat_color 
        FROM events e 
        LEFT JOIN categories c ON e.category_id = c.id 
        WHERE $where_sql 
        ORDER BY e.event_date ASC 
        LIMIT ? OFFSET ?";
$stmt = $db->prepare($sql);

$all_params = $params;
$all_params[] = $per_page;
$all_params[] = $offset;

$all_types = $types . 'ii';

$stmt->bind_param($all_types, ...$all_params);
$stmt->execute();
$events = $stmt->get_result();

// Categories
$categories = $db->query("SELECT * FROM categories ORDER BY name");
?>

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a> <span>/</span> Events
        </div>
        <h1>Campus Events</h1>
        <p>Explore and register for upcoming academic, cultural, sports and technical events</p>
    </div>
</div>

<section class="section-sm">
<div class="container">

<!-- Filter Bar -->
<form method="GET" class="filter-bar">
    <div class="search-wrapper">
        <input type="text" name="search" class="form-control"
               placeholder="Search events..."
               value="<?= $search ?>">
    </div>

    <select name="cat" class="form-control">
        <option value="">All Categories</option>
        <?php $categories->data_seek(0); while ($cat = $categories->fetch_assoc()): ?>
        <option value="<?= $cat['id'] ?>" <?= $cat_id == $cat['id'] ? 'selected' : '' ?>>
            <?= sanitize($cat['name']) ?>
        </option>
        <?php endwhile; ?>
    </select>

    <select name="status" class="form-control">
        <option value="upcoming" <?= $status=='upcoming'?'selected':'' ?>>Upcoming</option>
        <option value="ongoing"  <?= $status=='ongoing'?'selected':'' ?>>Ongoing</option>
        <option value="completed"<?= $status=='completed'?'selected':'' ?>>Completed</option>
        <option value="" <?= $status==''?'selected':'' ?>>All</option>
    </select>

    <button type="submit" class="btn btn-primary">Filter</button>

    <?php if ($search || $cat_id || $status !== 'upcoming'): ?>
        <a href="events.php" class="btn btn-outline">Clear</a>
    <?php endif; ?>
</form>

<!-- Results -->
<p>
    Showing <?= $total ?> event<?= $total != 1 ? 's' : '' ?>
    <?= $search ? ' for <strong>' . sanitize($search) . '</strong>' : '' ?>
</p>

<?php if ($events->num_rows > 0): ?>

<div class="events-grid">
<?php while ($ev = $events->fetch_assoc()): ?>
<div class="event-card">

    <h3><?= sanitize($ev['title']) ?></h3>
    <p><?= sanitize($ev['description']) ?></p>
    <p><b>Date:</b> <?= $ev['event_date'] ?></p>
    <p><b>Venue:</b> <?= sanitize($ev['venue']) ?></p>

    <a href="event_detail.php?id=<?= $ev['id'] ?>">View</a>

</div>
<?php endwhile; ?>
</div>

<?php else: ?>
<p>No events found</p>
<?php endif; ?>

</div>
</section>

<?php require_once 'includes/footer.php'; ?>