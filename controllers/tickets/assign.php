<?php
/**
 * Assign Ticket Controller
 */
require_login();
require_role('admin');
require_once MODELS_PATH . '/TicketModel.php';
require_once MODELS_PATH . '/UserModel.php';
require_once MODELS_PATH . '/Models.php';

$id     = (int)get_param('id');
$ticket = TicketModel::findById($id);

if (!$ticket) { set_flash('danger','Ticket not found.'); redirect(url('tickets')); }

$agents = UserModel::getAgents();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $agentId = (int)post('agent_id');
    if (!$agentId) { set_flash('danger','Please select an agent.'); redirect(url('ticket_assign',['id'=>$id])); }

    TicketModel::assign($id, $agentId);
    $agent = UserModel::findById($agentId);
    ticket_log($id, current_user_id(), 'TICKET_ASSIGNED',
        'Assigned to ' . ($agent['first_name'] ?? 'Agent'));
    audit_log(current_user_id(), 'TICKET_ASSIGNED', 'tickets', $id);
    queue_email($agent['email'], $agent['first_name'],
        'Ticket Assigned: ' . $ticket['ticket_number'],
        'You have been assigned ticket: ' . $ticket['subject'], $id);

    set_flash('success','Ticket assigned to ' . $agent['first_name'] . '.');
    redirect(url('ticket_view',['id'=>$id]));
}

$pageTitle = 'Assign Ticket';
$view      = 'tickets/assign.php';
require VIEWS_PATH . '/partials/layout.php';
