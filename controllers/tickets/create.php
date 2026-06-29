<?php
/**
 * Create Ticket Controller
 */
require_login();
require_role('user');
require_once MODELS_PATH . '/TicketModel.php';
require_once MODELS_PATH . '/Models.php';

$errors      = [];
$departments = DepartmentModel::getAll(true);
$categories  = CategoryModel::getAll(true);
$priorities  = PriorityModel::getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid request.';
    } else {
        $subject    = post('subject');
        $desc       = post('description');
        $deptId     = (int)post('department_id');
        $catId      = (int)post('category_id');
        $priorityId = (int)post('priority_id');

        if (!$subject)    $errors[] = 'Subject is required.';
        if (!$desc)       $errors[] = 'Description is required.';
        if (!$deptId)     $errors[] = 'Department is required.';
        if (!$catId)      $errors[] = 'Category is required.';
        if (!$priorityId) $errors[] = 'Priority is required.';

        if (empty($errors)) {
            Database::beginTransaction();
            try {
                $ticketId = TicketModel::create([
                    'subject'       => $subject,
                    'description'   => $desc,
                    'department_id' => $deptId,
                    'category_id'   => $catId,
                    'priority_id'   => $priorityId,
                    'created_by'    => current_user_id(),
                ]);

                // Handle file upload
                if (!empty($_FILES['attachment']['name'])) {
                    $uploaded = handle_upload($_FILES['attachment'], 'tickets');
                    if ($uploaded) {
                        TicketModel::addAttachment([
                            'ticket_id'     => $ticketId,
                            'uploaded_by'   => current_user_id(),
                            'original_name' => $uploaded['original_name'],
                            'stored_name'   => $uploaded['stored_name'],
                            'file_type'     => $uploaded['file_type'],
                            'file_size'     => $uploaded['file_size'],
                        ]);
                    }
                }

                // Notify admin (dummy)
                $ticket = TicketModel::findById($ticketId);
                queue_email(
                    'admin@helpdesk.com', 'Admin',
                    'New Ticket: ' . $ticket['ticket_number'],
                    'A new ticket has been raised: ' . $ticket['subject'],
                    $ticketId
                );

                audit_log(current_user_id(), 'TICKET_CREATED', 'tickets', $ticketId);
                Database::commit();

                set_flash('success', 'Ticket ' . $ticket['ticket_number'] . ' created successfully!');
                redirect(url('ticket_view', ['id' => $ticketId]));

            } catch (Exception $e) {
                Database::rollback();
                $errors[] = 'Failed to create ticket. Please try again.';
            }
        }
    }
}

$pageTitle = 'Create Ticket';
$view      = 'tickets/create.php';
require VIEWS_PATH . '/partials/layout.php';
