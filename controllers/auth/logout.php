<?php
/**
 * Logout Controller
 */
if (is_logged_in()) {
    audit_log(current_user_id(), 'LOGOUT');
}
destroy_session();
set_flash('success', 'You have been logged out successfully.');
redirect(url('login'));
