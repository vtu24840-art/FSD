<?php
$page_title = 'Login';
require_once 'includes/config.php';
if (isLoggedIn()) redirect('');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = sanitize($_POST['redirect'] ?? '');

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];
            setFlash('success', 'Welcome back, ' . explode(' ', $user['full_name'])[0] . '!');
            redirect($redirect ?: ($user['role'] === 'admin' ? 'admin/' : ''));
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card fade-up">
        <div class="auth-card-header">
            <div class="brand-icon" style="margin:0 auto 14px;width:44px;height:44px"><i data-feather="triangle" style="width:20px;height:20px"></i></div>
            <h2>Welcome Back</h2>
            <p>Sign in to your CampusConnect account</p>
        </div>
        <div class="auth-card-body">
            <?php if ($error): ?>
            <div class="flash flash-error" style="position:static;max-width:100%;margin-bottom:20px">
                <i data-feather="alert-circle"></i><?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="redirect" value="<?= sanitize($_GET['redirect'] ?? '') ?>">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="your@campus.edu" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-full btn-lg mt-1">
                    <i data-feather="log-in"></i> Sign In
                </button>
            </form>

            <div class="auth-divider mt-3">or</div>

            <div class="text-center" style="font-size:0.875rem;color:var(--ink-3)">
                Don't have an account?
                <a href="register.php" style="color:var(--accent);font-weight:600">Create one →</a>
            </div>

            <div class="text-center mt-3" style="font-size:0.8rem;padding:12px;background:var(--ivory);border-radius:var(--radius)">
                <strong>Demo:</strong> admin@campus.edu / password
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
