<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

/**
 * Generate Commercial Invoice HTML (saved as PDF via browser print or html2pdf)
 */
function generateCommercialInvoice($requestId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT er.*, p.name AS product_name, p.hs_code, p.unit, p.unit_price,
               c.name AS country_name, c.code AS country_code, c.currency,
               u.name AS user_name, u.company, u.email, u.phone
        FROM export_requests er
        JOIN products p ON er.product_id = p.id
        JOIN countries c ON er.country_id = c.id
        LEFT JOIN users u ON er.user_id = u.id
        WHERE er.id = ?
    ");
    $stmt->execute([$requestId]);
    $req = $stmt->fetch();
    if (!$req) return false;

    $invoiceNo = 'INV-' . str_pad($requestId, 5, '0', STR_PAD_LEFT) . '-' . date('Y');
    $date      = date('F d, Y');

    return generateDocumentHTML('invoice', $req, $invoiceNo, $date);
}

function generatePackingList($requestId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT er.*, p.name AS product_name, p.hs_code, p.unit,
               c.name AS country_name, c.code AS country_code,
               u.name AS user_name, u.company, u.email
        FROM export_requests er
        JOIN products p ON er.product_id = p.id
        JOIN countries c ON er.country_id = c.id
        LEFT JOIN users u ON er.user_id = u.id
        WHERE er.id = ?
    ");
    $stmt->execute([$requestId]);
    $req = $stmt->fetch();
    if (!$req) return false;

    $docNo = 'PL-' . str_pad($requestId, 5, '0', STR_PAD_LEFT) . '-' . date('Y');
    $date  = date('F d, Y');

    return generateDocumentHTML('packing_list', $req, $docNo, $date);
}

function generateExportDeclaration($requestId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT er.*, p.name AS product_name, p.hs_code, p.unit, p.unit_price,
               c.name AS country_name, c.code AS country_code,
               u.name AS user_name, u.company, u.email, u.phone
        FROM export_requests er
        JOIN products p ON er.product_id = p.id
        JOIN countries c ON er.country_id = c.id
        LEFT JOIN users u ON er.user_id = u.id
        WHERE er.id = ?
    ");
    $stmt->execute([$requestId]);
    $req = $stmt->fetch();
    if (!$req) return false;

    $docNo = 'ED-' . str_pad($requestId, 5, '0', STR_PAD_LEFT) . '-' . date('Y');
    $date  = date('F d, Y');

    return generateDocumentHTML('export_declaration', $req, $docNo, $date);
}

function generateDocumentHTML($type, $req, $docNo, $date) {
    $exporter = $req['user_name'] ?? 'ExportEase User';
    $company  = $req['company'] ?? 'Your Company';
    $email    = $req['email'] ?? 'user@example.com';

    $html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>' . ucwords(str_replace('_', ' ', $type)) . ' - ' . $docNo . '</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: "Segoe UI", Arial, sans-serif; color: #1a1a2e; background: #fff; font-size: 13px; }
  .doc-wrapper { max-width: 850px; margin: 0 auto; padding: 30px; }
  .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 3px solid #0a3d62; padding-bottom: 20px; margin-bottom: 25px; }
  .brand { display: flex; flex-direction: column; }
  .brand-name { font-size: 28px; font-weight: 900; color: #0a3d62; letter-spacing: -1px; }
  .brand-tagline { font-size: 11px; color: #666; margin-top: 2px; }
  .doc-info { text-align: right; }
  .doc-title { font-size: 20px; font-weight: 700; color: #e84393; text-transform: uppercase; letter-spacing: 1px; }
  .doc-number { font-size: 14px; color: #0a3d62; font-weight: 600; margin-top: 5px; }
  .doc-date { font-size: 12px; color: #666; margin-top: 3px; }
  .parties { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
  .party-box { background: #f8f9ff; border: 1px solid #e0e4f0; border-radius: 8px; padding: 15px; }
  .party-box h4 { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #0a3d62; margin-bottom: 8px; }
  .party-box p { margin: 3px 0; color: #333; }
  table { width: 100%; border-collapse: collapse; margin: 20px 0; }
  th { background: #0a3d62; color: #fff; padding: 10px 12px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
  td { padding: 10px 12px; border-bottom: 1px solid #eee; }
  tr:last-child td { border-bottom: none; }
  .totals { margin-left: auto; width: 320px; border: 1px solid #e0e4f0; border-radius: 8px; overflow: hidden; }
  .totals-row { display: flex; justify-content: space-between; padding: 9px 15px; border-bottom: 1px solid #eee; }
  .totals-row.grand { background: #0a3d62; color: #fff; font-weight: 700; font-size: 15px; border-bottom: none; }
  .section-title { font-size: 14px; font-weight: 700; color: #0a3d62; border-left: 4px solid #e84393; padding-left: 10px; margin: 20px 0 12px; }
  .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
  .badge-active { background: #d4edda; color: #155724; }
  .footer { margin-top: 40px; padding-top: 20px; border-top: 2px solid #eee; display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
  .sig-box { text-align: center; }
  .sig-line { border-top: 1px solid #333; margin-top: 40px; padding-top: 8px; font-size: 11px; color: #666; }
  .watermark { text-align: center; margin-top: 20px; font-size: 10px; color: #aaa; }
  .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 15px 0; }
  .info-cell { background: #f8f9ff; border-radius: 6px; padding: 10px 14px; }
  .info-cell label { display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #888; margin-bottom: 3px; }
  .info-cell span { font-weight: 600; color: #1a1a2e; }
  @media print { body { -webkit-print-color-adjust: exact; } .no-print { display: none; } }
  .print-btn { background: #0a3d62; color: #fff; border: none; padding: 10px 25px; border-radius: 6px; cursor: pointer; font-size: 14px; margin-bottom: 20px; }
  .print-btn:hover { background: #e84393; }
</style>
</head>
<body>
<div class="doc-wrapper">
<button class="print-btn no-print" onclick="window.print()">🖨️ Print / Save as PDF</button>';

    if ($type === 'invoice') {
        $html .= '
<div class="header">
  <div class="brand">
    <div class="brand-name">ExportEase</div>
    <div class="brand-tagline">Simplifying Global Trade</div>
    <div style="margin-top:8px;font-size:11px;color:#444;">Pakistan Export Company<br>Karachi, Sindh, Pakistan<br>STRN: PK-12345678</div>
  </div>
  <div class="doc-info">
    <div class="doc-title">Commercial Invoice</div>
    <div class="doc-number">' . $docNo . '</div>
    <div class="doc-date">Date: ' . $date . '</div>
    <div style="margin-top:8px;"><span class="badge badge-active">Original</span></div>
  </div>
</div>

<div class="parties">
  <div class="party-box">
    <h4>Exporter / Seller</h4>
    <p><strong>' . sanitize($company) . '</strong></p>
    <p>' . sanitize($exporter) . '</p>
    <p>Karachi, Pakistan</p>
    <p>' . sanitize($email) . '</p>
  </div>
  <div class="party-box">
    <h4>Consignee / Buyer</h4>
    <p><strong>Import Company ' . sanitize($req['country_name']) . '</strong></p>
    <p>Attn: Purchasing Department</p>
    <p>' . sanitize($req['country_name']) . '</p>
    <p>buyer@importco.com</p>
  </div>
</div>

<div class="info-grid">
  <div class="info-cell"><label>Port of Loading</label><span>Karachi Port, Pakistan</span></div>
  <div class="info-cell"><label>Port of Discharge</label><span>' . sanitize($req['country_name']) . ' Main Port</span></div>
  <div class="info-cell"><label>Payment Terms</label><span>L/C at Sight</span></div>
  <div class="info-cell"><label>Incoterms</label><span>FOB Karachi</span></div>
</div>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Description of Goods</th>
      <th>HS Code</th>
      <th>Qty</th>
      <th>Unit</th>
      <th>Unit Price</th>
      <th>Total</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>1</td>
      <td>' . sanitize($req['product_name']) . '</td>
      <td>' . sanitize($req['hs_code'] ?? 'N/A') . '</td>
      <td>' . $req['quantity'] . '</td>
      <td>' . sanitize($req['unit'] ?? 'pcs') . '</td>
      <td>$' . number_format($req['unit_price'], 2) . '</td>
      <td>$' . number_format($req['product_cost'], 2) . '</td>
    </tr>
  </tbody>
</table>

<div class="totals">
  <div class="totals-row"><span>Subtotal:</span><span>$' . number_format($req['product_cost'], 2) . '</span></div>
  <div class="totals-row"><span>Export Duty:</span><span>$' . number_format($req['duty_amount'], 2) . '</span></div>
  <div class="totals-row"><span>Tax:</span><span>$' . number_format($req['tax_amount'], 2) . '</span></div>
  <div class="totals-row"><span>Freight:</span><span>$' . number_format($req['shipping_cost'], 2) . '</span></div>
  <div class="totals-row grand"><span>TOTAL (USD):</span><span>$' . number_format($req['total_cost'], 2) . '</span></div>
</div>

<div class="section-title">Declaration</div>
<p style="font-size:12px;color:#444;line-height:1.7;">We hereby certify that the information on this invoice is true and correct and that the contents of this shipment are as stated above.</p>

<div class="footer">
  <div class="sig-box"><div class="sig-line">Authorized Signature & Company Stamp</div></div>
  <div class="sig-box"><div class="sig-line">Date & Place</div></div>
</div>';

    } elseif ($type === 'packing_list') {
        $pkgs = max(1, ceil($req['quantity'] / 10));
        $html .= '
<div class="header">
  <div class="brand">
    <div class="brand-name">ExportEase</div>
    <div class="brand-tagline">Simplifying Global Trade</div>
    <div style="margin-top:8px;font-size:11px;color:#444;">Pakistan Export Company<br>Karachi, Sindh, Pakistan</div>
  </div>
  <div class="doc-info">
    <div class="doc-title">Packing List</div>
    <div class="doc-number">' . $docNo . '</div>
    <div class="doc-date">Date: ' . $date . '</div>
  </div>
</div>

<div class="parties">
  <div class="party-box">
    <h4>Shipper</h4>
    <p><strong>' . sanitize($company) . '</strong></p>
    <p>' . sanitize($exporter) . '</p>
    <p>Karachi, Pakistan</p>
  </div>
  <div class="party-box">
    <h4>Consignee</h4>
    <p><strong>Import Company ' . sanitize($req['country_name']) . '</strong></p>
    <p>' . sanitize($req['country_name']) . '</p>
  </div>
</div>

<table>
  <thead>
    <tr>
      <th>Pkg #</th>
      <th>Description</th>
      <th>HS Code</th>
      <th>Qty per Pkg</th>
      <th>Gross Wt (kg)</th>
      <th>Net Wt (kg)</th>
      <th>Dimensions (cm)</th>
    </tr>
  </thead>
  <tbody>';
        for ($i = 1; $i <= $pkgs; $i++) {
            $qtyInPkg = ($i < $pkgs) ? 10 : ($req['quantity'] - (($pkgs - 1) * 10));
            $html .= '
    <tr>
      <td>' . $i . '</td>
      <td>' . sanitize($req['product_name']) . '</td>
      <td>' . sanitize($req['hs_code'] ?? 'N/A') . '</td>
      <td>' . $qtyInPkg . ' ' . sanitize($req['unit'] ?? 'pcs') . '</td>
      <td>' . ($qtyInPkg * 1.2) . '</td>
      <td>' . ($qtyInPkg * 1.0) . '</td>
      <td>60 x 40 x 30</td>
    </tr>';
        }
        $html .= '
  </tbody>
</table>

<div class="totals">
  <div class="totals-row"><span>Total Packages:</span><span>' . $pkgs . ' cartons</span></div>
  <div class="totals-row"><span>Total Quantity:</span><span>' . $req['quantity'] . ' ' . sanitize($req['unit'] ?? 'pcs') . '</span></div>
  <div class="totals-row grand"><span>Total Gross Wt:</span><span>' . ($req['quantity'] * 1.2) . ' kg</span></div>
</div>

<div class="footer">
  <div class="sig-box"><div class="sig-line">Prepared By</div></div>
  <div class="sig-box"><div class="sig-line">Verified By</div></div>
</div>';

    } else { // export_declaration
        $html .= '
<div class="header">
  <div class="brand">
    <div class="brand-name">ExportEase</div>
    <div class="brand-tagline">Simplifying Global Trade</div>
  </div>
  <div class="doc-info">
    <div class="doc-title">Export Declaration</div>
    <div class="doc-number">' . $docNo . '</div>
    <div class="doc-date">Date: ' . $date . '</div>
  </div>
</div>

<div class="section-title">Exporter Information</div>
<div class="info-grid">
  <div class="info-cell"><label>Exporter Name</label><span>' . sanitize($exporter) . '</span></div>
  <div class="info-cell"><label>Company</label><span>' . sanitize($company) . '</span></div>
  <div class="info-cell"><label>Country of Export</label><span>Pakistan</span></div>
  <div class="info-cell"><label>NTN / Tax Number</label><span>PKT-XXXXXXX</span></div>
</div>

<div class="section-title">Shipment Details</div>
<div class="info-grid">
  <div class="info-cell"><label>Description of Goods</label><span>' . sanitize($req['product_name']) . '</span></div>
  <div class="info-cell"><label>HS Code</label><span>' . sanitize($req['hs_code'] ?? 'N/A') . '</span></div>
  <div class="info-cell"><label>Quantity</label><span>' . $req['quantity'] . ' ' . sanitize($req['unit'] ?? 'pcs') . '</span></div>
  <div class="info-cell"><label>FOB Value (USD)</label><span>$' . number_format($req['product_cost'], 2) . '</span></div>
  <div class="info-cell"><label>Country of Destination</label><span>' . sanitize($req['country_name']) . '</span></div>
  <div class="info-cell"><label>Mode of Transport</label><span>Sea Freight</span></div>
  <div class="info-cell"><label>Port of Loading</label><span>Karachi Port</span></div>
  <div class="info-cell"><label>Port of Discharge</label><span>' . sanitize($req['country_name']) . ' Main Port</span></div>
</div>

<div class="section-title">Cost Summary</div>
<table>
  <thead><tr><th>Cost Component</th><th>Rate</th><th>Amount (USD)</th></tr></thead>
  <tbody>
    <tr><td>Product Cost</td><td>—</td><td>$' . number_format($req['product_cost'], 2) . '</td></tr>
    <tr><td>Export Duty</td><td>Variable</td><td>$' . number_format($req['duty_amount'], 2) . '</td></tr>
    <tr><td>Tax</td><td>Variable</td><td>$' . number_format($req['tax_amount'], 2) . '</td></tr>
    <tr><td>Shipping / Freight</td><td>—</td><td>$' . number_format($req['shipping_cost'], 2) . '</td></tr>
    <tr style="font-weight:700;background:#f0f4ff;"><td>TOTAL EXPORT VALUE</td><td>—</td><td>$' . number_format($req['total_cost'], 2) . '</td></tr>
  </tbody>
</table>

<div class="section-title">Declaration</div>
<p style="font-size:12px;color:#444;line-height:1.8;">I/We hereby declare that the information provided in this Export Declaration is true, correct and complete in all respects, and that the goods described above are being exported in accordance with the applicable laws and regulations of Pakistan.</p>

<div class="footer">
  <div class="sig-box"><div class="sig-line">Exporter Signature & Stamp</div></div>
  <div class="sig-box"><div class="sig-line">Customs Officer Signature</div></div>
</div>';
    }

    $html .= '
<div class="watermark">Generated by ExportEase &bull; ' . date('Y') . ' &bull; For official use only</div>
</div>
</body>
</html>';

    return $html;
}
