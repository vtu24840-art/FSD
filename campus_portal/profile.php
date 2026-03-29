<?php
$page_title = 'My Profile';
require_once 'includes/config.php';
if (!isLoggedIn()) { redirect('login.php'); }

$db = getDB();
$user_id = $_SESSION['user_id'];
$user = $db->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name  = sanitize($_POST['full_name'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $year       = intval($_POST['year'] ?? 1);
    $phone      = sanitize($_POST['phone'] ?? '');
    $new_pass   = $_POST['new_pass'] ?? '';
    $confirm    = $_POST['confirm'] ?? '';

    $updates = "full_name=?, department=?, year_of_study=?, phone=?";
    $params  = [$full_name, $department, $year, $phone];
    $types   = 'ssis';

    if ($new_pass) {
        if ($new_pass !== $confirm) { setFlash('error', 'Passwords do not match.'); redirect('profile.php'); }
        if (strlen($new_pass) < 6)  { setFlash('error', 'Password too short.'); redirect('profile.php'); }
        $updates .= ", password=?";
        $params[]  = password_hash($new_pass, PASSWORD_DEFAULT);
        $types    .= 's';
    }

    $params[] = $user_id; $types .= 'i';
    $stmt = $db->prepare("UPDATE users SET $updates WHERE id=?");
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $_SESSION['full_name'] = $full_name;
    setFlash('success', 'Profile updated!');
    redirect('profile.php');
}

$departments = ['Computer Science','Electronics','Mechanical','Civil','Biotechnology','Business Administration','Arts & Humanities','Physics','Chemistry','Mathematics'];
require_once 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="<?= BASE_URL ?>">Home</a> <span>/</span> Profile</div>
        <h1>My Profile</h1>
    </div>
</div>

<section class="section-sm">
    <div class="container" style="max-width:700px">
        <!-- Profile header -->
        <div class="card mb-4">
            <div class="card-body" style="display:flex;align-items:center;gap:24px">
                <div style="width:72px;height:72px;border-radius:50%;background:var(--ink);color:var(--ivory);display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:2rem;flex-shrink:0">
                    <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                </div>
                <div>
                    <h2 style="margin-bottom:4px"><?= sanitize($user['full_name']) ?></h2>
                    <p style="margin-bottom:6px"><?= sanitize($user['email']) ?></p>
                    <div class="d-flex gap-1 flex-wrap">
                        <span class="badge badge-ink"><?= sanitize($user['student_id']) ?></span>
                        <?php if ($user['department']): ?><span class="badge badge-blue"><?= sanitize($user['department']) ?></span><?php endif; ?>
                        <span class="badge badge-green"><?= $user['role'] === 'admin' ? 'Admin' : 'Student' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="card">
            <div class="card-header"><h3>Edit Profile</h3></div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?= sanitize($user['full_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Student ID</label>
                            <input type="text" class="form-control" value="<?= sanitize($user['student_id']) ?>" disabled>
                            <div class="form-hint">Student ID cannot be changed</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <select name="department" class="form-control">
                                <option value="">Select</option>
                                <?php foreach ($departments as $d): ?>
                                <option value="<?= $d ?>" <?= $user['department'] === $d ? 'selected' : '' ?>><?= $d ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Year of Study</label>
                            <select name="year" class="form-control">
                                <?php for ($y = 1; $y <= 5; $y++): ?>
                                <option value="<?= $y ?>" <?= $user['year_of_study'] == $y ? 'selected' : '' ?>>Year <?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>">
                    </div>
                    <hr class="divider">
                    <h4 style="margin-bottom:16px;font-size:1rem">Change Password <span style="font-size:0.8rem;color:var(--ink-3);font-weight:400">(leave blank to keep current)</span></h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_pass" class="form-control" placeholder="Min 6 characters">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm" class="form-control" placeholder="Repeat new password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i data-feather="save"></i> Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
