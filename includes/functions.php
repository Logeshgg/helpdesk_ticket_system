<?php
/**
 * ============================================================
 * Global Helper Functions
 * ============================================================
 */

// ── Security Helpers ──────────────────────────────────────────

/**
 * Sanitize output to prevent XSS
 */
function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Generate CSRF token and store in session
 */
function csrf_token(): string
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Render hidden CSRF input field
 */
function csrf_field(): string
{
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . csrf_token() . '">';
}

/**
 * Verify submitted CSRF token
 */
function verify_csrf(): bool
{
    $token = $_POST[CSRF_TOKEN_NAME] ?? '';
    return hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', $token);
}

// ── Session Helpers ───────────────────────────────────────────

/**
 * Set a flash message (shown once on next page)
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Render flash alert HTML
 */
function render_flash(): void
{
    $flash = get_flash();
    if ($flash) {
        $type = e($flash['type']);   // success, danger, warning, info
        $msg  = e($flash['message']);
        echo <<<HTML
<div class="alert alert-{$type} alert-dismissible fade show mb-3" role="alert">
    <i class="bi bi-info-circle me-2"></i>{$msg}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
HTML;
    }
}

// ── Auth Helpers ──────────────────────────────────────────────

/**
 * Check if user is logged in
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Get current logged-in user's ID
 */
function current_user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user's role
 */
function current_role(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

/**
 * Check if current user has given role
 */
function has_role(string ...$roles): bool
{
    return in_array(current_role(), $roles, true);
}

/**
 * Require login — redirect to login if not authenticated
 */
function require_login(): void
{
    if (!is_logged_in()) {
        redirect(APP_URL . '/index.php?page=login');
    }
}

/**
 * Require specific role — redirect to dashboard if unauthorized
 */
function require_role(string ...$roles): void
{
    require_login();
    if (!has_role(...$roles)) {
        set_flash('danger', 'Access denied. You do not have permission.');
        redirect(APP_URL . '/index.php');
    }
}

// ── URL Helpers ───────────────────────────────────────────────

/**
 * Redirect to URL
 */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/**
 * Build URL with query params
 */
function url(string $page, array $params = []): string
{
    $base = APP_URL . '/index.php?page=' . urlencode($page);
    foreach ($params as $k => $v) {
        $base .= '&' . urlencode($k) . '=' . urlencode((string)$v);
    }
    return $base;
}

// ── Ticket Helpers ────────────────────────────────────────────

/**
 * Generate unique ticket number: TKT-YYYY-NNNN
 */
function generate_ticket_number(): string
{
    $year = date('Y');
    $sql  = "SELECT COUNT(*) AS cnt FROM tickets WHERE YEAR(created_at) = ?";
    $row  = Database::fetchOne($sql, [$year]);
    $seq  = (int)($row['cnt'] ?? 0) + 1;
    return 'TKT-' . $year . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
}

/**
 * Calculate SLA due date based on priority hours
 */
function calculate_sla_due(int $priority_id): string
{
    $row   = Database::fetchOne("SELECT sla_hours FROM priorities WHERE id = ?", [$priority_id]);
    $hours = $row['sla_hours'] ?? 24;
    return date('Y-m-d H:i:s', strtotime("+{$hours} hours"));
}

/**
 * Get SLA remaining time as human string
 */
function sla_remaining(string $sla_due_date, int $sla_breached): string
{
    if ($sla_breached) {
        return '<span class="badge bg-danger">SLA Breached</span>';
    }
    $diff  = strtotime($sla_due_date) - time();
    if ($diff <= 0) {
        return '<span class="badge bg-danger">Overdue</span>';
    }
    $hours   = floor($diff / 3600);
    $minutes = floor(($diff % 3600) / 60);

    $color = 'success';
    if ($hours < 2) $color = 'danger';
    elseif ($hours < 6) $color = 'warning';

    return "<span class=\"badge bg-{$color}\">{$hours}h {$minutes}m left</span>";
}

// ── Date Helpers ──────────────────────────────────────────────

/**
 * Format datetime for display
 */
function fmt_date(string $date, string $format = 'd M Y, h:i A'): string
{
    return $date ? date($format, strtotime($date)) : '—';
}

/**
 * Time ago: "2 hours ago"
 */
function time_ago(string $datetime): string
{
    $time = time() - strtotime($datetime);
    if ($time < 60)       return 'just now';
    if ($time < 3600)     return floor($time / 60) . ' min ago';
    if ($time < 86400)    return floor($time / 3600) . ' hr ago';
    if ($time < 604800)   return floor($time / 86400) . ' days ago';
    return date('d M Y', strtotime($datetime));
}

// ── Status / Priority Badge Helpers ──────────────────────────

/**
 * Status badge HTML
 */
function status_badge(string $name, string $color): string
{
    return '<span class="badge" style="background-color:' . e($color) . '">' . e($name) . '</span>';
}

/**
 * Priority badge HTML
 */
function priority_badge(string $name, string $color): string
{
    return '<span class="badge" style="background-color:' . e($color) . '">'
         . '<i class="bi bi-flag-fill me-1"></i>' . e($name) . '</span>';
}

// ── Pagination Helper ─────────────────────────────────────────

/**
 * Generate pagination array
 */
function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages = (int) ceil($total / $perPage);
    return [
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => ($currentPage - 1) * $perPage,
        'has_prev'     => $currentPage > 1,
        'has_next'     => $currentPage < $totalPages,
    ];
}

/**
 * Render Bootstrap pagination links
 */
function render_pagination(array $pag, string $baseUrl): void
{
    if ($pag['total_pages'] <= 1) return;

    echo '<nav><ul class="pagination pagination-sm justify-content-center">';

    // Previous
    $prev = $pag['has_prev'] ? $pag['current_page'] - 1 : $pag['current_page'];
    $disabled = $pag['has_prev'] ? '' : ' disabled';
    echo "<li class=\"page-item{$disabled}\">
            <a class=\"page-link\" href=\"{$baseUrl}&page_no={$prev}\">«</a>
          </li>";

    // Pages
    for ($i = 1; $i <= $pag['total_pages']; $i++) {
        $active = ($i === $pag['current_page']) ? ' active' : '';
        echo "<li class=\"page-item{$active}\">
                <a class=\"page-link\" href=\"{$baseUrl}&page_no={$i}\">{$i}</a>
              </li>";
    }

    // Next
    $next = $pag['has_next'] ? $pag['current_page'] + 1 : $pag['current_page'];
    $disabled = $pag['has_next'] ? '' : ' disabled';
    echo "<li class=\"page-item{$disabled}\">
            <a class=\"page-link\" href=\"{$baseUrl}&page_no={$next}\">»</a>
          </li>";

    echo '</ul></nav>';
}

// ── File Upload Helper ────────────────────────────────────────

/**
 * Handle file upload, returns stored filename or null on failure
 */
function handle_upload(array $file, string $subfolder = ''): ?array
{
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > MAX_UPLOAD_SIZE)  return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_TYPES, true)) return null;

    $dir = UPLOADS_PATH . ($subfolder ? '/' . $subfolder : '');
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $stored = uniqid('att_', true) . '.' . $ext;
    $dest   = $dir . '/' . $stored;

    if (!move_uploaded_file($file['tmp_name'], $dest)) return null;

    return [
        'original_name' => $file['name'],
        'stored_name'   => ($subfolder ? $subfolder . '/' : '') . $stored,
        'file_type'     => $file['type'],
        'file_size'     => $file['size'],
    ];
}

// ── Input Sanitization ────────────────────────────────────────

/**
 * Get sanitized POST value
 */
function post(string $key, mixed $default = ''): mixed
{
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/**
 * Get sanitized GET value
 */
function get_param(string $key, mixed $default = ''): mixed
{
    return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
}

/**
 * Validate email
 */
function valid_email(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

// ── Logging Helpers ───────────────────────────────────────────

/**
 * Write to audit log
 */
function audit_log(
    int $userId,
    string $action,
    string $table   = '',
    int $recordId   = 0,
    string $old     = '',
    string $new     = ''
): void {
    Database::insert(
        "INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [
            $userId, $action, $table, $recordId ?: null,
            $old ?: null, $new ?: null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]
    );
}

/**
 * Write ticket activity log
 */
function ticket_log(int $ticketId, int $userId, string $action, string $desc): void
{
    Database::insert(
        "INSERT INTO ticket_activity_logs (ticket_id, user_id, action, description) VALUES (?,?,?,?)",
        [$ticketId, $userId, $action, $desc]
    );
}

/**
 * Queue dummy email notification
 */
function queue_email(string $toEmail, string $toName, string $subject, string $body, int $ticketId = 0): void
{
    Database::insert(
        "INSERT INTO email_notifications (to_email, to_name, subject, body, ticket_id) VALUES (?,?,?,?,?)",
        [$toEmail, $toName, $subject, $body, $ticketId ?: null]
    );
}

// ── Number Formatting ─────────────────────────────────────────

function fmt_number(int|float $n): string
{
    return number_format($n);
}

function fmt_filesize(int $bytes): string
{
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
    return $bytes . ' B';
}
