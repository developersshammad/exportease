<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Welcome back, ' . ($_SESSION['user_name'] ?? 'User') . '!';
$activePage   = 'dashboard';

$history  = getUserHistory($_SESSION['user_id']);
$products = getProducts();
$countries = getCountries();

// Stats
$totalExports   = count($history);
$totalSpend     = array_sum(array_column($history, 'total_cost'));
$completedCount = count(array_filter($history, fn($h) => $h['status'] === 'completed'));
$recentHistory  = array_slice($history, 0, 5);

include 'includes/header.php';
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon navy">📦</div>
    <div>
      <div class="stat-value" data-animate-number data-target="<?= $totalExports ?>"><?= $totalExports ?></div>
      <div class="stat-label">Total Exports</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon pink">✅</div>
    <div>
      <div class="stat-value" data-animate-number data-target="<?= $completedCount ?>"><?= $completedCount ?></div>
      <div class="stat-label">Completed</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon teal">💵</div>
    <div>
      <div class="stat-value" style="font-size:22px;" data-animate-number data-target="<?= $totalSpend ?>" data-currency="true">$<?= number_format($totalSpend, 2) ?></div>
      <div class="stat-label">Total Export Value</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon gold">🌍</div>
    <div>
      <div class="stat-value" data-animate-number data-target="<?= count($countries) ?>"><?= count($countries) ?></div>
      <div class="stat-label">Markets Available</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:24px;">

  <!-- Quick Export Form -->
  <div class="export-form-hero" style="border-radius:var(--radius);">
    <h2>🚀 Quick Export</h2>
    <p>Get instant export guidance and costs</p>
    <form action="export.php" method="POST">
      <div class="form-group">
        <label class="form-label">Product</label>
        <select name="product_id" class="form-control" required>
          <option value="">Select a product...</option>
          <?php foreach ($products as $p): ?>
          <option value="<?= $p['id'] ?>"><?= sanitize($p['name']) ?> (<?= sanitize($p['category']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Destination Country</label>
        <select name="country_id" class="form-control" required>
          <option value="">Select country...</option>
          <?php foreach ($countries as $c): ?>
          <option value="<?= $c['id'] ?>"><?= sanitize($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" value="100" min="1" required>
      </div>
      <button type="submit" class="btn btn-pink" style="width:100%;justify-content:center;padding:13px;">
        Get Export Guide →
      </button>
    </form>
  </div>

  <!-- Recent History -->
  <div class="card">
    <div class="card-header">
      <h3>Recent Export Requests</h3>
      <a href="history.php" class="btn btn-outline btn-sm">View All</a>
    </div>
    <?php if (empty($recentHistory)): ?>
    <div class="card-body" style="text-align:center;padding:40px;color:var(--muted);">
      <div style="font-size:48px;margin-bottom:14px;">📦</div>
      <p>No export requests yet. Start by submitting the quick export form!</p>
    </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Country</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentHistory as $row): ?>
          <tr>
            <td>
              <strong><?= sanitize($row['product_name']) ?></strong>
              <div style="font-size:11px;color:var(--muted);"><?= sanitize($row['hs_code'] ?? '') ?></div>
            </td>
            <td><?= sanitize($row['country_name']) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><strong>$<?= number_format($row['total_cost'], 2) ?></strong></td>
            <td>
              <span class="badge badge-<?= $row['status'] === 'completed' ? 'success' : ($row['status'] === 'processing' ? 'warning' : 'info') ?>">
                <?= ucfirst($row['status']) ?>
              </span>
            </td>
            <td>
              <a href="result.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline">View</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div>

<!-- Products & Countries quick view -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:24px;">
  <div class="card">
    <div class="card-header">
      <h3>Available Products</h3>
      <span class="badge badge-info"><?= count($products) ?> products</span>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:8px;padding:16px;">
      <?php foreach (array_slice($products, 0, 8) as $p): ?>
      <span style="background:#f0f4ff;border:1px solid var(--border);border-radius:20px;padding:4px 12px;font-size:13px;color:var(--navy);">
        <?= sanitize($p['name']) ?>
      </span>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <h3>Export Markets</h3>
      <span class="badge badge-info"><?= count($countries) ?> countries</span>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:8px;padding:16px;">
      <?php foreach ($countries as $c): ?>
      <span style="background:#fde8f3;border:1px solid #f7c6e0;border-radius:20px;padding:4px 12px;font-size:13px;color:#c2185b;">
        <?= sanitize($c['name']) ?>
      </span>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
