<?php
/**
 * View Ticket Controller
 */
require_login();
require_once MODELS_PATH . '/TicketModel.php';
require_once MODELS_PATH . '/Models.php';
require_once MODELS_PATH . '/UserModel.php';

$id     = (int)get_param('id');
$ticket = TicketModel::findById($id);

if (!$ticket) {
    set_flash('danger', 'Ticket not found.');
    redirect(url('tickets'));
}

// Access control: users can only see their own tickets
$role   = current_role();
$userId = current_user_id();
if ($role === 'user' && $ticket['created_by'] != $userId) {
    set_flash('danger', 'Access denied.');
    redirect(url('tickets'));
}
if ($role === 'agent' && $ticket['assigned_to'] != $userId) {
    // Agent can view unassigned too for context — just restrict actions
}

$replies     = TicketModel::getReplies($id);
$attachments = TicketModel::getAttachments($id);
$timeline    = TicketModel::getTimeline($id);
$statuses    = StatusModel::getAll();
$agents      = UserModel::getAgents();

$pageTitle = 'Ticket: ' . $ticket['ticket_number'];
$view      = 'tickets/view.php';
require VIEWS_PATH . '/partials/layout.php';
