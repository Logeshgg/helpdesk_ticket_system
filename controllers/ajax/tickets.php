<?php
/**
 * AJAX: Tickets endpoint
 */
require_login();
require_once MODELS_PATH . '/Models.php';

header('Content-Type: application/json');

$action = get_param('action');

// Get categories by department
if ($action === 'categories') {
    $deptId = (int)get_param('dept_id');
    $cats   = CategoryModel::getAll(true, $deptId);
    echo json_encode(array_values($cats));
    exit;
}

echo json_encode(['error' => 'Unknown action']);
