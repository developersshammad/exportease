<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $company  = trim($_POST['company'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $id = registerUser($name, $email, $password, $company, $phone);
        if ($id) {
            loginUser($email, $password);
            redirect('dashboard.php');
        } else {
            $error = 'Email already registered. Please sign in instead.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account — ExportEase</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card" style="max-width:500px;">
    <div class="auth-logo">
      <div style="font-size:36px;margin-bottom:6px;">🚢</div>
      <div class="name">ExportEase</div>
      <div class="sub">Start your export journey today</div>
    </div>

    <h2>Create your account</h2>
    <p class="sub-heading">Free forever. No credit card required.</p>

    <?php if ($error): ?>
    <div class="alert alert-danger"><?= sanitize($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Full Name <span class="req">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="Ahmed Ali"
                 value="<?= sanitize($_POST['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email <span class="req">*</span></label>
          <input type="email" name="email" class="form-control" placeholder="ahmed@company.pk"
                 value="<?= sanitize($_POST['email'] ?? '') ?>" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Company Name</label>
          <input type="text" name="company" class="form-control" placeholder="Your Trading Co."
                 value="<?= sanitize($_POST['company'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Phone</label>
          <input type="tel" name="phone" class="form-control" placeholder="+92 300 1234567"
                 value="<?= sanitize($_POST['phone'] ?? '') ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Password <span class="req">*</span></label>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password <span class="req">*</span></label>
          <input type="password" name="confirm" class="form-control" placeholder="Repeat password" required>
        </div>
      </div>
      <button type="submit" class="btn btn-pink" style="width:100%;justify-content:center;">
        🚀 Create Account
      </button>
    </form>

    <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--muted);">
      Already have an account? <a href="login.php" style="color:var(--navy);font-weight:600;">Sign in</a>
    </p>
    <p style="text-align:center;margin-top:8px;font-size:13px;">
      <a href="index.php" style="color:var(--muted);">← Back to home</a>
    </p>
  </div>
</div>
</body>
</html>
