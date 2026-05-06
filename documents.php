<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

$pageTitle  = 'My Documents';
$activePage = 'documents';
$history    = getUserHistory($_SESSION['user_id']);

include 'includes/header.php';
?>

<p style="color:var(--muted);margin-bottom:24px;">Generate and download official export documents for any of your past export requests.</p>

<?php if (empty($history)): ?>
<div style="text-align:center;padding:80px 20px;color:var(--muted);">
  <div style="font-size:64px;margin-bottom:16px;">📄</div>
  <h3>No documents yet</h3>
  <p>Create an export guide first, then download your documents here.</p>
  <a href="export.php" class="btn btn-primary" style="margin-top:16px;">Create Export Guide →</a>
</div>
<?php else: ?>
<!-- Document list here -->
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
