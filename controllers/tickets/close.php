<?php
/**
 * Close Ticket Controller
 */
require_login();
require_once MODELS_PATH . '/TicketModel.php';

$id     = (int)get_param('id');
$ticket = TicketModel::findById($id);
$role   = current_role();
$userId = current_user_id();

if (!$ticket) { set_flash('danger', 'Ticket not found.'); redirect(url('tickets')); }
if ($role === 'user' && $ticket['created_by'] != $userId) {
    set_flash('danger', 'Access denied.'); redirect(url('tickets'));
}

TicketModel::close($id);
ticket_log($id, $userId, 'TICKET_CLOSED', 'Ticket closed');
audit_log($userId, 'TICKET_CLOSED', 'tickets', $id);
queue_email($ticket['created_by_email'], $ticket['created_by_name'],
    'Ticket Closed: ' . $ticket['ticket_number'],
    'Your ticket has been closed.', $id);

set_flash('success', 'Ticket closed.');
redirect(url('ticket_view', ['id' => $id]));
