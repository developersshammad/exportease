<?php
require_once __DIR__ . '/config.php';

// Get all active products
function getProducts() {
    $db = getDB();
    return $db->query("SELECT * FROM products WHERE is_active = 1 ORDER BY category, name")->fetchAll();
}

// Get all active countries
function getCountries() {
    $db = getDB();
    return $db->query("SELECT * FROM countries WHERE is_active = 1 ORDER BY name")->fetchAll();
}

// Get product by ID
function getProduct($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get country by ID
function getCountry($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM countries WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get export rule for product+country
function getExportRule($productId, $countryId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM export_rules WHERE product_id = ? AND country_id = ?");
    $stmt->execute([$productId, $countryId]);
    $rule = $stmt->fetch();
    if (!$rule) {
        // Return generic defaults
        return [
            'duty_rate' => 5.00,
            'tax_rate'  => 3.00,
            'shipping_base' => 150.00,
            'shipping_per_kg' => 2.00,
            'delivery_days' => 21,
            'notes' => 'Standard export rules apply. Please verify with local trade authority.'
        ];
    }
    return $rule;
}

// Get required documents for product+country
function getRequiredDocuments($productId, $countryId) {
    $db = getDB();
    // Get general docs (no product/country filter) + specific docs
    $stmt = $db->prepare("
        SELECT DISTINCT document_name, document_description, is_mandatory
        FROM required_documents
        WHERE (product_id IS NULL AND country_id IS NULL)
           OR (product_id = ? AND country_id IS NULL)
           OR (product_id IS NULL AND country_id = ?)
           OR (product_id = ? AND country_id = ?)
        ORDER BY is_mandatory DESC, document_name
    ");
    $stmt->execute([$productId, $countryId, $productId, $countryId]);
    return $stmt->fetchAll();
}

// Get export process steps
function getExportSteps($countryId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT * FROM export_steps
        WHERE country_id IS NULL OR country_id = ?
        ORDER BY step_order ASC
    ");
    $stmt->execute([$countryId]);
    $steps = $stmt->fetchAll();
    // Deduplicate by step_order (prefer country-specific)
    $unique = [];
    foreach ($steps as $step) {
        $key = $step['step_order'];
        if (!isset($unique[$key]) || $step['country_id'] !== null) {
            $unique[$key] = $step;
        }
    }
    ksort($unique);
    return array_values($unique);
}

// Calculate export costs
function calculateCosts($productId, $countryId, $quantity) {
    $product = getProduct($productId);
    $rule    = getExportRule($productId, $countryId);

    $productCost  = $product['unit_price'] * $quantity;
    $dutyAmount   = $productCost * ($rule['duty_rate'] / 100);
    $taxAmount    = $productCost * ($rule['tax_rate'] / 100);
    $shippingCost = $rule['shipping_base'] + ($rule['shipping_per_kg'] * $quantity);
    $totalCost    = $productCost + $dutyAmount + $taxAmount + $shippingCost;

    return [
        'product_cost'  => round($productCost, 2),
        'duty_rate'     => $rule['duty_rate'],
        'duty_amount'   => round($dutyAmount, 2),
        'tax_rate'      => $rule['tax_rate'],
        'tax_amount'    => round($taxAmount, 2),
        'shipping_cost' => round($shippingCost, 2),
        'total_cost'    => round($totalCost, 2),
        'delivery_days' => $rule['delivery_days'],
        'notes'         => $rule['notes'] ?? ''
    ];
}

// Save export request
function saveExportRequest($userId, $productId, $countryId, $quantity, $costs) {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO export_requests
        (user_id, product_id, country_id, quantity, product_cost, duty_amount, tax_amount, shipping_cost, total_cost)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $userId,
        $productId,
        $countryId,
        $quantity,
        $costs['product_cost'],
        $costs['duty_amount'],
        $costs['tax_amount'],
        $costs['shipping_cost'],
        $costs['total_cost']
    ]);
    return $db->lastInsertId();
}

// Get user export history
function getUserHistory($userId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT er.*, p.name AS product_name, p.hs_code,
               c.name AS country_name, c.code AS country_code
        FROM export_requests er
        JOIN products p ON er.product_id = p.id
        JOIN countries c ON er.country_id = c.id
        WHERE er.user_id = ?
        ORDER BY er.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Get all export requests (admin)
function getAllExportRequests() {
    $db = getDB();
    return $db->query("
        SELECT er.*, p.name AS product_name, c.name AS country_name,
               u.name AS user_name, u.email AS user_email
        FROM export_requests er
        JOIN products p ON er.product_id = p.id
        JOIN countries c ON er.country_id = c.id
        LEFT JOIN users u ON er.user_id = u.id
        ORDER BY er.created_at DESC
    ")->fetchAll();
}
