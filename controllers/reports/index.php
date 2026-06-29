<?php
require_login(); require_role('admin');
require_once MODELS_PATH . '/TicketModel.php';
require_once MODELS_PATH . '/Models.php';
$pageTitle = 'Reports Overview'; $view = 'reports/index.php';
require VIEWS_PATH . '/partials/layout.php';
