<?php
require_login(); require_role('admin');
require_once MODELS_PATH . '/UserModel.php';
header('Content-Type: application/json');
$deptId = (int)get_param('dept_id');
echo json_encode(UserModel::getAgents($deptId));
