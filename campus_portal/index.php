<?php
$page_title = 'Home';
require_once 'includes/header.php';
$db = getDB();

// Featured events
$featured = $db->query("SELECT e.*, c.name AS cat_name, c.color AS cat_color FROM events e LEFT JOIN categories c ON e.category_id = c.id WHERE e.status = 'upcoming' AND e.is_featured = 1 ORDER BY e.event_date ASC LIMIT 3");

// Upcoming events
$upcoming = $db->query("SELECT e.*, c.name AS cat_name FROM events e LEFT JOIN categories c ON e.category_id = c.id WHERE e.status = 'upcoming' ORDER BY e.event_date ASC LIMIT 6");

// Stats
$stats = $db->query("SELECT
    (SELECT COUNT(*) FROM events WHERE status='upcoming') AS upcoming_events,
    (SELECT COUNT(*) FROM users WHERE role='student') AS total_students,
    (SELECT COUNT(*) FROM registrations) AS total_registrations,
    (SELECT COUNT(*) FROM categories) AS categories
")->fetch_assoc();

// Announcements
$announcements = $db->query("SELECT a.*, u.full_name FROM announcements a LEFT JOIN users u ON a.posted_by = u.id ORDER BY a.created_at DESC LIMIT 3");
?>

<!-- Hero -->
<section class="hero">
    <div class="hero-inner">
        <div class="hero-label fade-up">🎓 Academic Year 2024–2025</div>
        <h1 class="fade-up-2">Discover & Join<br><em>Campus Events</em></h1>
        <p class="hero-sub fade-up-3">Your one-stop portal to explore, register, and participate in all academic, cultural, sports, and technical events.</p>
        <div class="hero-actions fade-up-4">
            <a href="events.php" class="btn btn-accent btn-lg"><i data-feather="calendar"></i> Browse Events</a>
            <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-outline btn-lg" style="border-color:rgba(255,255,255,0.3);color:var(--ivory)"><i data-feather="user-plus"></i> Get Started</a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div>
                <div class="hero-stat-num"><?= $stats['upcoming_events'] ?>+</div>
                <div class="hero-stat-label">Upcoming Events</div>
            </div>
            <div>
                <div class="hero-stat-num"><?= $stats['total_students'] ?>+</div>
                <div class="hero-stat-label">Students Enrolled</div>
            </div>
            <div>
                <div class="hero-stat-num"><?= $stats['total_registrations'] ?>+</div>
                <div class="hero-stat-label">Registrations</div>
            </div>
            <div>
                <div class="hero-stat-num"><?= $stats['categories'] ?></div>
                <div class="hero-stat-label">Event Categories</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Events -->
<?php if ($featured->num_rows > 0): ?>
<section class="section" style="background: var(--ivory-2);">
    <div class="container">
        <div class="section-label">
            <h2>Featured Events</h2>
            <div class="section-label-line"></div>
            <a href="events.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="events-grid">
            <?php while ($ev = $featured->fetch_assoc()): ?>
            <div class="event-card fade-up">
                <div class="event-card-img">
                    <?php if ($ev['image']): ?>
                        <img src="uploads/<?= sanitize($ev['image']) ?>" alt="">
                    <?php else: ?>
                        <div class="event-img-placeholder"><i data-feather="calendar" style="width:48px;height:48px"></i></div>
                    <?php endif; ?>
                    <span class="event-card-badge"><?= sanitize($ev['cat_name'] ?? 'General') ?></span>
                    <span class="event-card-featured">★ Featured</span>
                </div>
                <div class="event-card-body">
                    <div class="event-card-meta">
                        <i data-feather="calendar"></i> <?= date('D, M d Y', strtotime($ev['event_date'])) ?>
                        &nbsp;·&nbsp;
                        <i data-feather="clock"></i> <?= date('g:i A', strtotime($ev['event_time'])) ?>
                    </div>
                    <h3 class="event-card-title"><a href="event_detail.php?id=<?= $ev['id'] ?>"><?= sanitize($ev['title']) ?></a></h3>
                    <p class="event-card-desc"><?= sanitize($ev['description']) ?></p>
                    <div class="d-flex align-center gap-1 text-muted" style="font-size:0.8rem">
                        <i data-feather="map-pin"></i> <?= sanitize($ev['venue']) ?>
                    </div>
                    <?php $pct = $ev['max_capacity'] > 0 ? round($ev['registered_count']/$ev['max_capacity']*100) : 0; ?>
                    <div class="mt-2">
                        <div class="d-flex justify-between" style="font-size:0.78rem; color:var(--ink-3)">
                            <span><?= $ev['registered_count'] ?>/<?= $ev['max_capacity'] ?> registered</span>
                            <span><?= $pct ?>% full</span>
                        </div>
                        <div class="capacity-bar"><div class="capacity-fill" style="width:<?= $pct ?>%"></div></div>
                    </div>
                </div>
                <div class="event-card-footer">
                    <span class="badge badge-<?= $pct >= 90 ? 'red' : ($pct >= 70 ? 'amber' : 'green') ?>">
                        <?= $pct >= 90 ? 'Almost Full' : ($pct >= 70 ? 'Filling Up' : 'Open') ?>
                    </span>
                    <a href="event_detail.php?id=<?= $ev['id'] ?>" class="btn btn-accent btn-sm">Register</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Upcoming Events -->
<section class="section">
    <div class="container">
        <div class="section-label">
            <h2>Upcoming Events</h2>
            <div class="section-label-line"></div>
            <a href="events.php" class="btn btn-outline btn-sm">All Events</a>
        </div>
        <div class="events-grid">
            <?php while ($ev = $upcoming->fetch_assoc()): ?>
            <div class="event-card">
                <div class="event-card-img">
                    <?php if ($ev['image']): ?>
                        <img src="uploads/<?= sanitize($ev['image']) ?>" alt="">
                    <?php else: ?>
                        <div class="event-img-placeholder"><i data-feather="calendar" style="width:40px;height:40px"></i></div>
                    <?php endif; ?>
                    <span class="event-card-badge"><?= sanitize($ev['cat_name'] ?? 'General') ?></span>
                </div>
                <div class="event-card-body">
                    <div class="event-card-meta">
                        <i data-feather="calendar"></i> <?= date('M d, Y', strtotime($ev['event_date'])) ?>
                        &nbsp;·&nbsp;
                        <i data-feather="clock"></i> <?= date('g:i A', strtotime($ev['event_time'])) ?>
                    </div>
                    <h3 class="event-card-title"><a href="event_detail.php?id=<?= $ev['id'] ?>"><?= sanitize($ev['title']) ?></a></h3>
                    <p class="event-card-desc"><?= sanitize($ev['description']) ?></p>
                </div>
                <div class="event-card-footer">
                    <div class="d-flex align-center gap-1 text-muted" style="font-size:0.8rem">
                        <i data-feather="map-pin"></i> <?= sanitize($ev['venue']) ?>
                    </div>
                    <a href="event_detail.php?id=<?= $ev['id'] ?>" class="btn btn-primary btn-sm">View</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Announcements -->
<?php if ($announcements->num_rows > 0): ?>
<section class="section" style="background: var(--ink);">
    <div class="container">
        <div class="section-label" style="border-color: rgba(255,255,255,0.2)">
            <h2 style="color:var(--ivory)">Announcements</h2>
            <div class="section-label-line" style="background:rgba(255,255,255,0.15)"></div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px">
            <?php while ($ann = $announcements->fetch_assoc()): ?>
            <div class="announcement-card" style="background:rgba(255,255,255,0.05);border-color:rgba(255,255,255,0.1);border-left-color:var(--accent-2)">
                <h4 style="color:var(--ivory)"><?= sanitize($ann['title']) ?></h4>
                <p style="color:rgba(248,244,239,0.6);font-size:0.875rem"><?= sanitize($ann['content']) ?></p>
                <div class="meta" style="color:rgba(248,244,239,0.4)">
                    By <?= sanitize($ann['full_name'] ?? 'Admin') ?> · <?= date('M d, Y', strtotime($ann['created_at'])) ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<?php if (!isLoggedIn()): ?>
<section class="section" style="background:var(--accent-light)">
    <div class="container text-center">
        <h2 style="margin-bottom:12px">Ready to join the community?</h2>
        <p style="margin-bottom:28px;font-size:1.05rem">Create your student account and start registering for events today.</p>
        <a href="register.php" class="btn btn-accent btn-lg"><i data-feather="user-plus"></i> Create Free Account</a>
    </div>
</section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
