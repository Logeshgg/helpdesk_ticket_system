<?php
/**
 * Ticket Reply Controller
 */
require_login();
require_once MODELS_PATH . '/TicketModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    redirect(url('tickets'));
}

$ticketId  = (int)post('ticket_id');
$message   = post('message');
$isInternal = (bool)post('is_internal');
$statusId  = (int)post('status_id');
$role      = current_role();
$userId    = current_user_id();

$ticket = TicketModel::findById($ticketId);
if (!$ticket || !$message) {
    set_flash('danger', 'Invalid request.');
    redirect(url('tickets'));
}

// Users can only reply to their own tickets
if ($role === 'user' && $ticket['created_by'] != $userId) {
    set_flash('danger', 'Access denied.');
    redirect(url('tickets'));
}

// Only agents/admins can post internal notes
if ($isInternal && $role === 'user') $isInternal = false;

$replyId = TicketModel::addReply($ticketId, $userId, $message, $isInternal);

// Handle attachment
if (!empty($_FILES['attachment']['name'])) {
    $uploaded = handle_upload($_FILES['attachment'], 'tickets');
    if ($uploaded) {
        TicketModel::addAttachment([
            'ticket_id'     => $ticketId,
            'reply_id'      => $replyId,
            'uploaded_by'   => $userId,
            'original_name' => $uploaded['original_name'],
            'stored_name'   => $uploaded['stored_name'],
            'file_type'     => $uploaded['file_type'],
            'file_size'     => $uploaded['file_size'],
        ]);
    }
}

// Change status if agent/admin selected one
if ($statusId && $role !== 'user') {
    TicketModel::updateStatus($ticketId, $statusId);
    ticket_log($ticketId, $userId, 'STATUS_CHANGED', 'Status updated via reply');
}

// Auto set to "In Progress" when agent first replies
if ($role === 'agent' && $ticket['status_id'] == 2) {
    TicketModel::updateStatus($ticketId, 3);
}

// Queue notification
$recipient = ($role === 'user') ? ['admin@helpdesk.com', 'Admin'] : [$ticket['created_by_email'], $ticket['created_by_name']];
queue_email($recipient[0], $recipient[1],
    'Reply on ' . $ticket['ticket_number'],
    'New reply added to your ticket: ' . $ticket['subject'],
    $ticketId
);

ticket_log($ticketId, $userId, 'REPLY_ADDED', $isInternal ? 'Internal note added' : 'Reply added');
audit_log($userId, 'TICKET_REPLY', 'ticket_replies', $replyId);

set_flash('success', 'Reply posted successfully.');
redirect(url('ticket_view', ['id' => $ticketId]));
