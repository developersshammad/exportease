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
<div style="display:grid;gap:16px;">
  <?php foreach ($history as $req): ?>
  <div class="card">
    <div style="padding:18px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
      <div>
        <h4 style="font-size:15px;color:var(--navy);"><?= sanitize($req['product_name']) ?> → <?= sanitize($req['country_name']) ?></h4>
        <div style="font-size:12px;color:var(--muted);margin-top:3px;">
          Request #<?= $req['id'] ?> &bull; <?= $req['quantity'] ?> units &bull; $<?= number_format($req['total_cost'], 2) ?> total &bull; <?= date('M j, Y', strtotime($req['created_at'])) ?>
        </div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="generate_doc.php?request_id=<?= $req['id'] ?>&type=invoice" target="_blank" class="btn btn-primary btn-sm">
          📄 Invoice
        </a>
        <a href="generate_doc.php?request_id=<?= $req['id'] ?>&type=packing_list" target="_blank" class="btn btn-outline btn-sm">
          📦 Packing List
        </a>
        <a href="generate_doc.php?request_id=<?= $req['id'] ?>&type=export_declaration" target="_blank" class="btn btn-outline btn-sm">
          🗂️ Declaration
        </a>
        <a href="result.php?id=<?= $req['id'] ?>" class="btn btn-sm" style="background:#f0f4ff;color:var(--navy);">
          View →
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="alert alert-info" style="margin-top:20px;">
  💡 <strong>How to save as PDF:</strong> Click any document button, then use your browser's <strong>File → Print → Save as PDF</strong> option.
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
