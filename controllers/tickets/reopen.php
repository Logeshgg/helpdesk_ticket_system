<?php
/**
 * Reopen Ticket Controller
 */
require_login();
require_role('user');
require_once MODELS_PATH . '/TicketModel.php';

$id     = (int)get_param('id');
$ticket = TicketModel::findById($id);
$userId = current_user_id();

if (!$ticket || $ticket['created_by'] != $userId || $ticket['status_id'] != 6) {
    set_flash('danger', 'Cannot reopen this ticket.'); redirect(url('tickets'));
}

TicketModel::reopen($id);
ticket_log($id, $userId, 'TICKET_REOPENED', 'Ticket reopened by user');
audit_log($userId, 'TICKET_REOPENED', 'tickets', $id);

set_flash('success', 'Ticket reopened.');
redirect(url('ticket_view', ['id' => $id]));
