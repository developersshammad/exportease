<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('history.php');

$db   = getDB();
$stmt = $db->prepare("
    SELECT er.*, p.name AS product_name, p.hs_code, p.unit_price, p.unit, p.category, p.description AS p_desc,
           c.name AS country_name, c.code AS country_code, c.currency,
           u.name AS user_name, u.company, u.email
    FROM export_requests er
    JOIN products p ON er.product_id = p.id
    JOIN countries c ON er.country_id = c.id
    LEFT JOIN users u ON er.user_id = u.id
    WHERE er.id = ? AND (er.user_id = ? OR ? = 1)
");
$stmt->execute([$id, $_SESSION['user_id'], isAdmin() ? 1 : 0]);
$req = $stmt->fetch();

if (!$req) {
    setFlash('danger', 'Export request not found or access denied.');
    redirect('history.php');
}

$docs  = getRequiredDocuments($req['product_id'], $req['country_id']);
$steps = getExportSteps($req['country_id']);

$pageTitle    = 'Export Report #' . $id;
$pageSubtitle = $req['product_name'] . ' → ' . $req['country_name'];
$activePage   = 'history';

include 'includes/header.php';
?>

<div style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
  <div>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
      <span class="badge badge-<?= $req['status'] === 'completed' ? 'success' : 'warning' ?>">
        <?= ucfirst($req['status']) ?>
      </span>
      <span style="color:var(--muted);font-size:13px;">Request #<?= $id ?> &bull; <?= date('M j, Y', strtotime($req['created_at'])) ?></span>
    </div>
    <h2><?= sanitize($req['product_name']) ?> → <?= sanitize($req['country_name']) ?></h2>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="history.php" class="btn btn-outline btn-sm">← History</a>
    <a href="export.php" class="btn btn-pink btn-sm">+ New Export</a>
  </div>
</div>

<!-- Summary banner -->
<div style="background:linear-gradient(135deg,var(--navy),#1a5276);color:#fff;border-radius:var(--radius);padding:24px 28px;margin-bottom:24px;display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:20px;">
  <div>
    <div style="font-size:11px;opacity:0.6;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Product</div>
    <div style="font-size:16px;font-weight:700;"><?= sanitize($req['product_name']) ?></div>
    <div style="font-size:12px;opacity:0.6;">HS: <?= sanitize($req['hs_code'] ?? 'N/A') ?></div>
  </div>
  <div>
    <div style="font-size:11px;opacity:0.6;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Destination</div>
    <div style="font-size:16px;font-weight:700;"><?= sanitize($req['country_name']) ?></div>
  </div>
  <div>
    <div style="font-size:11px;opacity:0.6;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Quantity</div>
    <div style="font-size:16px;font-weight:700;"><?= $req['quantity'] ?> <?= sanitize($req['unit'] ?? 'units') ?></div>
  </div>
  <div>
    <div style="font-size:11px;opacity:0.6;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Total Cost</div>
    <div style="font-size:22px;font-weight:900;color:var(--gold);">$<?= number_format($req['total_cost'], 2) ?></div>
  </div>
</div>

<div class="results-grid" style="margin-bottom:24px;">

  <!-- Cost Breakdown -->
  <div class="card">
    <div class="card-header"><h3>💰 Cost Breakdown</h3></div>
    <div class="card-body" style="padding:0;">
      <div class="cost-breakdown">
        <div class="cost-row">
          <div class="cost-label">Product Cost</div>
          <div class="cost-val">$<?= number_format($req['product_cost'], 2) ?></div>
        </div>
        <div class="cost-row">
          <div class="cost-label">Export Duty</div>
          <div class="cost-val">$<?= number_format($req['duty_amount'], 2) ?></div>
        </div>
        <div class="cost-row">
          <div class="cost-label">Tax</div>
          <div class="cost-val">$<?= number_format($req['tax_amount'], 2) ?></div>
        </div>
        <div class="cost-row">
          <div class="cost-label">Shipping</div>
          <div class="cost-val">$<?= number_format($req['shipping_cost'], 2) ?></div>
        </div>
        <div class="cost-row total">
          <div class="cost-label">TOTAL</div>
          <div class="cost-val">$<?= number_format($req['total_cost'], 2) ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Documents Required -->
  <div class="card">
    <div class="card-header"><h3>📄 Required Documents</h3></div>
    <div class="card-body">
      <?php foreach ($docs as $doc): ?>
      <div class="doc-card">
        <div class="doc-icon <?= $doc['is_mandatory'] ? 'mandatory' : '' ?>"><?= $doc['is_mandatory'] ? '📑' : '📃' ?></div>
        <div class="doc-info">
          <h4><?= sanitize($doc['document_name']) ?></h4>
          <p><?= sanitize($doc['document_description']) ?></p>
        </div>
        <span class="badge <?= $doc['is_mandatory'] ? 'badge-danger' : 'badge-warning' ?>">
          <?= $doc['is_mandatory'] ? 'Required' : 'Optional' ?>
        </span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<!-- Steps -->
<div class="card" style="margin-bottom:24px;">
  <div class="card-header"><h3>🗺️ Export Process Steps</h3></div>
  <div class="card-body">
    <ul class="steps-timeline">
      <?php foreach ($steps as $step): ?>
      <li class="step-item">
        <div class="step-number"><?= $step['step_order'] ?></div>
        <div class="step-content">
          <h4><?= sanitize($step['title']) ?></h4>
          <p><?= sanitize($step['description']) ?></p>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<!-- Download Documents -->
<div class="card">
  <div class="card-header"><h3>⬇️ Download Documents</h3></div>
  <div class="card-body">
    <div style="display:flex;gap:14px;flex-wrap:wrap;">
      <a href="generate_doc.php?request_id=<?= $id ?>&type=invoice" target="_blank" class="btn btn-primary">📄 Commercial Invoice</a>
      <a href="generate_doc.php?request_id=<?= $id ?>&type=packing_list" target="_blank" class="btn btn-outline">📦 Packing List</a>
      <a href="generate_doc.php?request_id=<?= $id ?>&type=export_declaration" target="_blank" class="btn btn-outline">🗂️ Export Declaration</a>
    </div>
    <p style="color:var(--muted);font-size:12px;margin-top:14px;">💡 Use browser Print → Save as PDF to download.</p>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
