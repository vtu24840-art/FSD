<?php
$page_title = 'Create Account';
require_once 'includes/config.php';
if (isLoggedIn()) redirect('');

$errors = [];
$data   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'full_name'   => sanitize($_POST['full_name'] ?? ''),
        'email'       => sanitize($_POST['email'] ?? ''),
        'student_id'  => sanitize($_POST['student_id'] ?? ''),
        'department'  => sanitize($_POST['department'] ?? ''),
        'year'        => intval($_POST['year'] ?? 1),
        'phone'       => sanitize($_POST['phone'] ?? ''),
        'password'    => $_POST['password'] ?? '',
        'confirm'     => $_POST['confirm'] ?? '',
    ];

    if (strlen($data['full_name']) < 3)  $errors[] = 'Full name must be at least 3 characters.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if (strlen($data['student_id']) < 4) $errors[] = 'Student ID must be at least 4 characters.';
    if (strlen($data['password']) < 6)   $errors[] = 'Password must be at least 6 characters.';
    if ($data['password'] !== $data['confirm']) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $db = getDB();
        $chk = $db->prepare("SELECT id FROM users WHERE email=? OR student_id=?");
        $chk->bind_param('ss', $data['email'], $data['student_id']);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $errors[] = 'Email or Student ID already registered.';
        } else {
            $hash = password_hash($data['password'], PASSWORD_DEFAULT);
            $ins  = $db->prepare("INSERT INTO users (full_name, email, password, student_id, department, year_of_study, phone) VALUES (?,?,?,?,?,?,?)");
            $ins->bind_param('sssssss', $data['full_name'], $data['email'], $hash, $data['student_id'], $data['department'], $data['year'], $data['phone']);
            if ($ins->execute()) {
                setFlash('success', 'Account created! Please login.');
                redirect('login.php');
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

$departments = ['Computer Science','Electronics','Mechanical','Civil','Biotechnology','Business Administration','Arts & Humanities','Physics','Chemistry','Mathematics'];
require_once 'includes/header.php';
?>

<div class="auth-wrapper" style="align-items:flex-start;padding-top:40px">
    <div class="auth-card fade-up" style="max-width:560px">
        <div class="auth-card-header">
            <div class="brand-icon" style="margin:0 auto 14px;width:44px;height:44px"><i data-feather="triangle" style="width:20px;height:20px"></i></div>
            <h2>Create Account</h2>
            <p>Join CampusConnect — it's free!</p>
        </div>
        <div class="auth-card-body">
            <?php if ($errors): ?>
            <div class="flash flash-error" style="position:static;max-width:100%;margin-bottom:20px;flex-direction:column;align-items:flex-start;gap:4px">
                <?php foreach ($errors as $e): ?><div><i data-feather="alert-circle" style="width:14px;height:14px"></i> <?= $e ?></div><?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" placeholder="John Doe" value="<?= $data['full_name'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Student ID *</label>
                        <input type="text" name="student_id" class="form-control" placeholder="e.g. CS2021001" value="<?= $data['student_id'] ?? '' ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="your@campus.edu" value="<?= $data['email'] ?? '' ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Department</label>
                        <select name="department" class="form-control">
                            <option value="">Select department</option>
                            <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept ?>" <?= ($data['department'] ?? '') === $dept ? 'selected' : '' ?>><?= $dept ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Year of Study</label>
                        <select name="year" class="form-control">
                            <?php for ($y = 1; $y <= 5; $y++): ?>
                            <option value="<?= $y ?>" <?= ($data['year'] ?? 1) == $y ? 'selected' : '' ?>>Year <?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+1 555 000 0000" value="<?= $data['phone'] ?? '' ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" name="confirm" class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-accent w-full btn-lg mt-1">
                    <i data-feather="user-plus"></i> Create Account
                </button>
            </form>

            <div class="text-center mt-3" style="font-size:0.875rem;color:var(--ink-3)">
                Already have an account? <a href="login.php" style="color:var(--accent);font-weight:600">Sign in →</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
