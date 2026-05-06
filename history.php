<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

$pageTitle  = 'Export History';
$activePage = 'history';
$history    = getUserHistory($_SESSION['user_id']);

include 'includes/header.php';
?>
<link rel="stylesheet" href="assets/css/style.css">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
  <div>
    <p style="color:var(--muted);">All your past export requests and their generated documents.</p>
  </div>
  <div style="display:flex;gap:10px;align-items:center;">
    <input type="text" id="table-search" class="form-control" placeholder="🔍 Search..." style="width:200px;">
    <a href="export.php" class="btn btn-pink btn-sm">+ New Export</a>
  </div>
</div>

<?php if (empty($history)): ?>
<div style="text-align:center;padding:80px 20px;color:var(--muted);">
  <div style="font-size:64px;margin-bottom:16px;">📦</div>
  <h3 style="color:var(--navy);margin-bottom:8px;">No export history yet</h3>
  <p>Start by creating your first export guide!</p>
  <a href="export.php" class="btn btn-primary" style="margin-top:16px;">Get Started →</a>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header">
    <h3>Export Requests</h3>
    <span class="badge badge-info"><?= count($history) ?> total</span>
  </div>
  <div style="overflow-x:auto;">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Product</th>
          <th>Country</th>
          <th>Qty</th>
          <th>Product Cost</th>
          <th>Duties & Tax</th>
          <th>Shipping</th>
          <th>Total</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody data-searchable>
        <?php foreach ($history as $row): ?>
        <tr>
          <td><strong>#<?= $row['id'] ?></strong></td>
          <td>
            <strong><?= sanitize($row['product_name']) ?></strong>
            <div style="font-size:11px;color:var(--muted);"><?= sanitize($row['hs_code'] ?? '') ?></div>
          </td>
          <td><?= sanitize($row['country_name']) ?></td>
          <td><?= number_format($row['quantity']) ?></td>
          <td>$<?= number_format($row['product_cost'], 2) ?></td>
          <td>$<?= number_format($row['duty_amount'] + $row['tax_amount'], 2) ?></td>
          <td>$<?= number_format($row['shipping_cost'], 2) ?></td>
          <td><strong style="color:var(--navy);">$<?= number_format($row['total_cost'], 2) ?></strong></td>
          <td>
            <span class="badge badge-<?= $row['status'] === 'completed' ? 'success' : ($row['status'] === 'processing' ? 'warning' : 'info') ?>">
              <?= ucfirst($row['status']) ?>
            </span>
          </td>
          <td style="font-size:12px;color:var(--muted);"><?= date('M j, Y', strtotime($row['created_at'])) ?></td>
          <td>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
              <a href="result.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline">View</a>
              <a href="generate_doc.php?request_id=<?= $row['id'] ?>&type=invoice" target="_blank" class="btn btn-sm btn-primary">Invoice</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
