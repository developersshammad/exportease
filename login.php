<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $user = loginUser($email, $password);
        if ($user) {
            redirect('dashboard.php');
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — ExportEase</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div style="font-size:36px;margin-bottom:6px;">🚢</div>
      <div class="name">ExportEase</div>
      <div class="sub">Global Trade Simplified</div>
    </div>

    <h2>Welcome back</h2>
    <p class="sub-heading">Sign in to your account to continue</p>

    <?php if ($error): ?>
    <div class="alert alert-danger"><?= sanitize($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="form-label">Email Address <span class="req">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com"
               value="<?= sanitize($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password <span class="req">*</span></label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:4px;">
        Sign In →
      </button>
    </form>

    <div class="divider">or</div>

    <div style="background:#f0f4ff;border-radius:8px;padding:14px;font-size:13px;color:#444;line-height:1.7;">
      <strong>Demo Credentials:</strong><br>
      👤 Admin: <code>admin@exportease.com</code> / <code>password</code><br>
      👤 User: <code>john@example.com</code> / <code>password</code>
    </div>

    <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--muted);">
      Don't have an account? <a href="register.php" style="color:var(--pink);font-weight:600;">Sign up free</a>
    </p>
    <p style="text-align:center;margin-top:8px;font-size:13px;">
      <a href="index.php" style="color:var(--muted);">← Back to home</a>
    </p>
  </div>
</div>
</body>
</html>
