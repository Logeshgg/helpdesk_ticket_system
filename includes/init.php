<?php
/**
 * ============================================================
 * Application Bootstrap / Init
 * Load this at the top of every entry point
 * ============================================================
 */

// Load config first
require_once __DIR__ . '/../config/config.php';

// Database connection class
require_once __DIR__ . '/../config/database.php';

// Session management
require_once __DIR__ . '/session.php';

// Global helper functions
require_once __DIR__ . '/functions.php';

// SLA check — mark breached tickets on every request (lightweight query)
if (is_logged_in()) {
    Database::execute(
        "UPDATE tickets
         SET sla_breached = 1
         WHERE sla_due_date IS NOT NULL
           AND sla_due_date < NOW()
           AND status_id NOT IN (5, 6)
           AND sla_breached = 0"
    );
}
