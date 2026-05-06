<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/documents.php';

// Allow access without login for document generation (with valid request_id)
$requestId = (int)($_GET['request_id'] ?? 0);
$type      = $_GET['type'] ?? 'invoice';

$allowedTypes = ['invoice', 'packing_list', 'export_declaration'];
if (!$requestId || !in_array($type, $allowedTypes)) {
    die('Invalid request.');
}

// Verify ownership if logged in
if (isLoggedIn()) {
    $db   = getDB();
    $stmt = $db->prepare("SELECT user_id FROM export_requests WHERE id = ?");
    $stmt->execute([$requestId]);
    $row = $stmt->fetch();
    if (!$row) die('Request not found.');
    if ($row['user_id'] != $_SESSION['user_id'] && !isAdmin()) die('Access denied.');
}

// Generate the document
switch ($type) {
    case 'invoice':
        $html = generateCommercialInvoice($requestId);
        break;
    case 'packing_list':
        $html = generatePackingList($requestId);
        break;
    case 'export_declaration':
        $html = generateExportDeclaration($requestId);
        break;
    default:
        die('Unknown document type.');
}

if (!$html) die('Could not generate document.');

// Output HTML (browser can Print → Save as PDF)
header('Content-Type: text/html; charset=utf-8');
echo $html;
