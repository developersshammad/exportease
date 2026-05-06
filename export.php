<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

$pageTitle  = 'New Export Guide';
$activePage = 'export';

$products  = getProducts();
$countries = getCountries();

$result     = null;
$product    = null;
$country    = null;
$docs       = [];
$steps      = [];
$costs      = [];
$requestId  = null;
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId  = (int)($_POST['product_id'] ?? 0);
    $countryId  = (int)($_POST['country_id'] ?? 0);
    $quantity   = max(1, (int)($_POST['quantity'] ?? 1));

    if ($productId && $countryId) {
        $product = getProduct($productId);
        $country = getCountry($countryId);

        if ($product && $country) {
            $costs    = calculateCosts($productId, $countryId, $quantity);
            $docs     = getRequiredDocuments($productId, $countryId);
            $steps    = getExportSteps($countryId);
            $requestId = saveExportRequest($_SESSION['user_id'], $productId, $countryId, $quantity, $costs);
            $result   = true;
        } else {
            $error = 'Invalid product or country selection.';
        }
    } else {
        $error = 'Please select both a product and destination country.';
    }
}

include 'includes/header.php';
?>

<?php if (!$result): ?>
<!-- Export Form -->
<link rel="stylesheet" href="assets/css/style.css">
<div style="max-width:720px;margin:0 auto;">
  <?php if ($error): ?>
  <div class="alert alert-danger"><?= sanitize($error) ?></div>
  <?php endif; ?>

  <div class="export-form-hero" style="border-radius:var(--radius);margin-bottom:24px;">
    <h2>📦 Get Your Export Guide</h2>
    <p>Select your product and destination country to get a personalized export guide with cost calculations and document requirements.</p>

    <form method="POST">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Product <span class="req">*</span></label>
          <select name="product_id" id="product_id" class="form-control" required>
            <option value="">Choose a product...</option>
            <?php foreach ($products as $p): ?>
            <option value="<?= $p['id'] ?>"
                    data-price="<?= $p['unit_price'] ?>"
                    data-unit="<?= sanitize($p['unit']) ?>"
                    data-category="<?= sanitize($p['category']) ?>"
                    data-hs="<?= sanitize($p['hs_code'] ?? '') ?>">
              <?= sanitize($p['name']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Destination Country <span class="req">*</span></label>
          <select name="country_id" class="form-control" required>
            <option value="">Choose country...</option>
            <?php foreach ($countries as $c): ?>
            <option value="<?= $c['id'] ?>"><?= sanitize($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Product info preview -->
      <div id="product-info" style="display:none;background:rgba(255,255,255,0.1);border-radius:8px;padding:14px;margin-bottom:16px;gap:16px;align-items:center;flex-wrap:wrap;">
        <div>
          <div style="font-size:11px;opacity:0.7;margin-bottom:2px;">PRODUCT</div>
          <strong class="p-name" style="font-size:15px;"></strong>
        </div>
        <div>
          <div style="font-size:11px;opacity:0.7;margin-bottom:2px;">UNIT PRICE</div>
          <strong class="p-price" style="font-size:15px;color:var(--gold);"></strong>
          <span class="p-unit" style="font-size:12px;opacity:0.7;"></span>
        </div>
        <div>
          <div style="font-size:11px;opacity:0.7;margin-bottom:2px;">CATEGORY</div>
          <span class="p-cat" style="font-size:13px;"></span>
        </div>
        <div>
          <div style="font-size:11px;opacity:0.7;margin-bottom:2px;">HS CODE</div>
          <span class="p-hs" style="font-size:13px;font-family:monospace;"></span>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Quantity <span class="req">*</span></label>
          <input type="number" name="quantity" id="quantity" class="form-control" value="100" min="1" required>
          <div class="form-hint">Number of units / kilograms to export</div>
        </div>
        <div class="form-group">
          <label class="form-label">Estimated Product Cost</label>
          <div style="background:rgba(255,255,255,0.1);border:1.5px solid rgba(255,255,255,0.2);border-radius:8px;padding:12px 16px;font-size:18px;font-weight:700;color:var(--gold);">
            <span id="total_preview">—</span>
          </div>
          <span id="unit_price_display" data-price="0" style="display:none;"></span>
        </div>
      </div>

      <button type="submit" class="btn btn-pink btn-lg" style="width:100%;justify-content:center;">
        🚀 Generate Export Guide
      </button>
    </form>
  </div>

  <!-- Info cards -->
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
    <div style="background:#fff;border-radius:var(--radius);padding:20px;border:1px solid var(--border);text-align:center;">
      <div style="font-size:30px;margin-bottom:8px;">📊</div>
      <h4 style="font-size:14px;color:var(--navy);margin-bottom:4px;">Real Cost Breakdown</h4>
      <p style="font-size:12px;color:var(--muted);">Duty, tax, freight & more</p>
    </div>
    <div style="background:#fff;border-radius:var(--radius);padding:20px;border:1px solid var(--border);text-align:center;">
      <div style="font-size:30px;margin-bottom:8px;">📋</div>
      <h4 style="font-size:14px;color:var(--navy);margin-bottom:4px;">Step-by-step Process</h4>
      <p style="font-size:12px;color:var(--muted);">Custom to your market</p>
    </div>
    <div style="background:#fff;border-radius:var(--radius);padding:20px;border:1px solid var(--border);text-align:center;">
      <div style="font-size:30px;margin-bottom:8px;">📄</div>
      <h4 style="font-size:14px;color:var(--navy);margin-bottom:4px;">Auto Documents</h4>
      <p style="font-size:12px;color:var(--muted);">Invoice, Packing List & more</p>
    </div>
  </div>
</div>

<?php else: ?>
<!-- Results -->
<div style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
  <div>
    <h2 style="font-size:22px;color:var(--navy);">
      Export Guide: <?= sanitize($product['name']) ?> → <?= sanitize($country['name']) ?>
    </h2>
    <p style="color:var(--muted);font-size:14px;">
      Request #<?= $requestId ?> &bull; Generated <?= date('M j, Y \a\t H:i') ?>
    </p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="export.php" class="btn btn-outline btn-sm">← New Guide</a>
    <a href="result.php?id=<?= $requestId ?>" class="btn btn-primary btn-sm">View Full Report</a>
  </div>
</div>

<div class="alert alert-success">
  ✅ Your export guide has been generated and saved to your history! Request ID: <strong>#<?= $requestId ?></strong>
</div>

<div class="results-grid" style="margin-bottom:24px;">

  <!-- Cost Calculator -->
  <div class="card">
    <div class="card-header">
      <h3>💰 Cost Breakdown</h3>
      <span class="badge badge-info">Estimated</span>
    </div>
    <div class="card-body" style="padding:0;">
      <div class="cost-breakdown">
        <div class="cost-row">
          <div>
            <div class="cost-label">Product Cost</div>
            <div class="cost-note"><?= $quantity ?> units × $<?= number_format($product['unit_price'], 2) ?></div>
          </div>
          <div class="cost-val">$<?= number_format($costs['product_cost'], 2) ?></div>
        </div>
        <div class="cost-row">
          <div>
            <div class="cost-label">Export Duty</div>
            <div class="cost-note"><?= $costs['duty_rate'] ?>% of product cost</div>
          </div>
          <div class="cost-val">$<?= number_format($costs['duty_amount'], 2) ?></div>
        </div>
        <div class="cost-row">
          <div>
            <div class="cost-label">Tax / VAT</div>
            <div class="cost-note"><?= $costs['tax_rate'] ?>% applicable rate</div>
          </div>
          <div class="cost-val">$<?= number_format($costs['tax_amount'], 2) ?></div>
        </div>
        <div class="cost-row">
          <div>
            <div class="cost-label">Shipping & Freight</div>
            <div class="cost-note">To <?= sanitize($country['name']) ?> (est. <?= $costs['delivery_days'] ?> days)</div>
          </div>
          <div class="cost-val">$<?= number_format($costs['shipping_cost'], 2) ?></div>
        </div>
        <div class="cost-row total">
          <div class="cost-label">TOTAL ESTIMATED COST</div>
          <div class="cost-val">$<?= number_format($costs['total_cost'], 2) ?></div>
        </div>
      </div>
      <?php if (!empty($costs['notes'])): ?>
      <div style="padding:14px 18px;background:#fffbf0;border-top:1px solid #ffe082;">
        <div style="font-size:12px;color:#856404;">⚠️ <?= sanitize($costs['notes']) ?></div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Required Documents -->
  <div class="card">
    <div class="card-header">
      <h3>📄 Required Documents</h3>
      <span class="badge badge-pink"><?= count($docs) ?> documents</span>
    </div>
    <div class="card-body">
      <?php foreach ($docs as $doc): ?>
      <div class="doc-card">
        <div class="doc-icon <?= $doc['is_mandatory'] ? 'mandatory' : '' ?>">
          <?= $doc['is_mandatory'] ? '📑' : '📃' ?>
        </div>
        <div class="doc-info">
          <h4><?= sanitize($doc['document_name']) ?></h4>
          <p><?= sanitize($doc['document_description']) ?></p>
        </div>
        <span class="badge <?= $doc['is_mandatory'] ? 'badge-danger' : 'badge-warning' ?>" style="flex-shrink:0;">
          <?= $doc['is_mandatory'] ? 'Required' : 'Optional' ?>
        </span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<!-- Export Steps -->
<div class="card" style="margin-bottom:24px;">
  <div class="card-header">
    <h3>🗺️ Step-by-Step Export Process</h3>
    <span class="badge badge-success"><?= count($steps) ?> steps</span>
  </div>
  <div class="card-body">
    <ul class="steps-timeline">
      <?php foreach ($steps as $i => $step): ?>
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

<!-- Document Generator -->
<div class="card">
  <div class="card-header">
    <h3>⬇️ Generate & Download Documents</h3>
    <span class="badge badge-info">Auto-generated</span>
  </div>
  <div class="card-body">
    <p style="color:var(--muted);font-size:14px;margin-bottom:20px;">
      Your export documents are ready. Click to open and print/save as PDF.
    </p>
    <div style="display:flex;gap:14px;flex-wrap:wrap;">
      <a href="generate_doc.php?request_id=<?= $requestId ?>&type=invoice" target="_blank" class="btn btn-primary">
        📄 Commercial Invoice
      </a>
      <a href="generate_doc.php?request_id=<?= $requestId ?>&type=packing_list" target="_blank" class="btn btn-outline">
        📦 Packing List
      </a>
      <a href="generate_doc.php?request_id=<?= $requestId ?>&type=export_declaration" target="_blank" class="btn btn-outline">
        🗂️ Export Declaration
      </a>
    </div>
    <p style="color:var(--muted);font-size:12px;margin-top:14px;">
      💡 Tip: Use your browser's Print → Save as PDF to download each document.
    </p>
  </div>
</div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
