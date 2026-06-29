<?php
/**
 * ============================================================
 * Ticket Model
 * ============================================================
 */

class TicketModel
{
    // ── Fetch ──────────────────────────────────────────────────

    /**
     * Get full ticket detail with joins
     */
    public static function findById(int $id): ?array
    {
        return Database::fetchOne(
            "SELECT t.*,
                    d.name  AS department_name,
                    c.name  AS category_name,
                    p.name  AS priority_name, p.color_code AS priority_color,
                    s.name  AS status_name,   s.color_code AS status_color,
                    CONCAT(cu.first_name,' ',cu.last_name) AS created_by_name,
                    cu.email AS created_by_email,
                    CONCAT(au.first_name,' ',au.last_name) AS agent_name,
                    au.email AS agent_email
             FROM tickets t
             JOIN departments d ON d.id = t.department_id
             JOIN categories  c ON c.id = t.category_id
             JOIN priorities  p ON p.id = t.priority_id
             JOIN statuses    s ON s.id = t.status_id
             JOIN users      cu ON cu.id = t.created_by
             LEFT JOIN users au ON au.id = t.assigned_to
             WHERE t.id = ?",
            [$id]
        );
    }

    public static function findByNumber(string $number): ?array
    {
        return Database::fetchOne(
            "SELECT id FROM tickets WHERE ticket_number = ?", [$number]
        );
    }

    /**
     * List tickets with filters, pagination, role-aware
     */
    public static function getAll(array $filters = [], int $limit = PER_PAGE, int $offset = 0): array
    {
        [$where, $params] = self::buildWhere($filters);

        $sql = "SELECT t.*,
                       d.name AS department_name,
                       p.name AS priority_name, p.color_code AS priority_color,
                       s.name AS status_name,   s.color_code AS status_color,
                       CONCAT(cu.first_name,' ',cu.last_name) AS created_by_name,
                       CONCAT(au.first_name,' ',au.last_name) AS agent_name
                FROM tickets t
                JOIN departments d ON d.id = t.department_id
                JOIN priorities  p ON p.id = t.priority_id
                JOIN statuses    s ON s.id = t.status_id
                JOIN users      cu ON cu.id = t.created_by
                LEFT JOIN users au ON au.id = t.assigned_to
                WHERE {$where}
                ORDER BY t.created_at DESC
                LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll($sql, $params);
    }

    public static function countAll(array $filters = []): int
    {
        [$where, $params] = self::buildWhere($filters);
        $row = Database::fetchOne("SELECT COUNT(*) AS cnt FROM tickets t WHERE {$where}", $params);
        return (int)($row['cnt'] ?? 0);
    }

    private static function buildWhere(array $filters): array
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['status_id'])) {
            $where[]  = 't.status_id = ?';
            $params[] = $filters['status_id'];
        }
        if (!empty($filters['priority_id'])) {
            $where[]  = 't.priority_id = ?';
            $params[] = $filters['priority_id'];
        }
        if (!empty($filters['department_id'])) {
            $where[]  = 't.department_id = ?';
            $params[] = $filters['department_id'];
        }
        if (!empty($filters['assigned_to'])) {
            $where[]  = 't.assigned_to = ?';
            $params[] = $filters['assigned_to'];
        }
        if (!empty($filters['created_by'])) {
            $where[]  = 't.created_by = ?';
            $params[] = $filters['created_by'];
        }
        if (!empty($filters['sla_breached'])) {
            $where[]  = 't.sla_breached = 1';
        }
        if (!empty($filters['search'])) {
            $s        = '%' . $filters['search'] . '%';
            $where[]  = '(t.ticket_number LIKE ? OR t.subject LIKE ?)';
            array_push($params, $s, $s);
        }
        if (!empty($filters['date_from'])) {
            $where[]  = 'DATE(t.created_at) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[]  = 'DATE(t.created_at) <= ?';
            $params[] = $filters['date_to'];
        }

        return [implode(' AND ', $where), $params];
    }

    // ── Dashboard Counts ──────────────────────────────────────

    public static function getDashboardCounts(?int $userId = null, string $role = 'admin'): array
    {
        if ($role === 'user') {
            $base   = "FROM tickets WHERE created_by = {$userId}";
        } elseif ($role === 'agent') {
            $base   = "FROM tickets WHERE assigned_to = {$userId}";
        } else {
            $base   = "FROM tickets WHERE 1=1";
        }

        $today = date('Y-m-d');
        $month = date('Y-m');

        return [
            'total'     => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base}")['c'] ?? 0),
            'open'      => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND status_id = 1")['c'] ?? 0),
            'resolved'  => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND status_id = 5")['c'] ?? 0),
            'closed'    => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND status_id = 6")['c'] ?? 0),
            'critical'  => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND priority_id = 1")['c'] ?? 0),
            'today'     => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND DATE(created_at) = '{$today}'")['c'] ?? 0),
            'monthly'   => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND DATE_FORMAT(created_at,'%Y-%m') = '{$month}'")['c'] ?? 0),
            'breached'  => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND sla_breached = 1")['c'] ?? 0),
            'assigned'  => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND status_id = 2")['c'] ?? 0),
            'pending'   => (int)(Database::fetchOne("SELECT COUNT(*) AS c {$base} AND status_id = 4")['c'] ?? 0),
        ];
    }

    /**
     * Chart data: tickets by status
     */
    public static function getStatusChartData(): array
    {
        return Database::fetchAll(
            "SELECT s.name, s.color_code, COUNT(t.id) AS cnt
             FROM statuses s
             LEFT JOIN tickets t ON t.status_id = s.id
             GROUP BY s.id, s.name, s.color_code
             ORDER BY s.id"
        );
    }

    /**
     * Chart data: tickets by department
     */
    public static function getDeptChartData(): array
    {
        return Database::fetchAll(
            "SELECT d.name, COUNT(t.id) AS cnt
             FROM departments d
             LEFT JOIN tickets t ON t.department_id = d.id AND t.status_id NOT IN (6,7)
             WHERE d.is_active = 1
             GROUP BY d.id, d.name
             ORDER BY cnt DESC"
        );
    }

    /**
     * Last 7 days ticket trend
     */
    public static function getTrendData(): array
    {
        return Database::fetchAll(
            "SELECT DATE(created_at) AS day, COUNT(*) AS cnt
             FROM tickets
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY DATE(created_at)
             ORDER BY day"
        );
    }

    // ── Create / Update ───────────────────────────────────────

    public static function create(array $data): int
    {
        $ticketNo  = generate_ticket_number();
        $slaDue    = calculate_sla_due((int)$data['priority_id']);

        return Database::insert(
            "INSERT INTO tickets
             (ticket_number, subject, description, department_id, category_id, priority_id, status_id, created_by, sla_due_date)
             VALUES (?,?,?,?,?,?,1,?,?)",
            [
                $ticketNo,
                $data['subject'],
                $data['description'],
                $data['department_id'],
                $data['category_id'],
                $data['priority_id'],
                $data['created_by'],
                $slaDue,
            ]
        );
    }

    public static function assign(int $ticketId, int $agentId): int
    {
        return Database::execute(
            "UPDATE tickets SET assigned_to=?, status_id=2, assigned_at=NOW(), updated_at=NOW() WHERE id=?",
            [$agentId, $ticketId]
        );
    }

    public static function updateStatus(int $ticketId, int $statusId): int
    {
        $extra = '';
        if ($statusId === 5) $extra = ", resolved_at=NOW()";
        if ($statusId === 6) $extra = ", closed_at=NOW()";

        return Database::execute(
            "UPDATE tickets SET status_id=?, updated_at=NOW(){$extra} WHERE id=?",
            [$statusId, $ticketId]
        );
    }

    public static function updatePriority(int $ticketId, int $priorityId): int
    {
        $slaDue = calculate_sla_due($priorityId);
        return Database::execute(
            "UPDATE tickets SET priority_id=?, sla_due_date=?, updated_at=NOW() WHERE id=?",
            [$priorityId, $slaDue, $ticketId]
        );
    }

    public static function close(int $ticketId): int
    {
        return Database::execute(
            "UPDATE tickets SET status_id=6, closed_at=NOW(), updated_at=NOW() WHERE id=?",
            [$ticketId]
        );
    }

    public static function reopen(int $ticketId): int
    {
        return Database::execute(
            "UPDATE tickets SET status_id=1, closed_at=NULL, resolved_at=NULL, updated_at=NOW() WHERE id=?",
            [$ticketId]
        );
    }

    // ── Replies ───────────────────────────────────────────────

    public static function getReplies(int $ticketId): array
    {
        return Database::fetchAll(
            "SELECT r.*, CONCAT(u.first_name,' ',u.last_name) AS user_name,
                    u.role, u.profile_pic
             FROM ticket_replies r
             JOIN users u ON u.id = r.user_id
             WHERE r.ticket_id = ?
             ORDER BY r.created_at ASC",
            [$ticketId]
        );
    }

    public static function addReply(int $ticketId, int $userId, string $message, bool $isInternal = false): int
    {
        return Database::insert(
            "INSERT INTO ticket_replies (ticket_id, user_id, message, is_internal) VALUES (?,?,?,?)",
            [$ticketId, $userId, $message, $isInternal ? 1 : 0]
        );
    }

    // ── Attachments ───────────────────────────────────────────

    public static function addAttachment(array $data): int
    {
        return Database::insert(
            "INSERT INTO ticket_attachments (ticket_id, reply_id, uploaded_by, original_name, stored_name, file_type, file_size)
             VALUES (?,?,?,?,?,?,?)",
            [
                $data['ticket_id'],
                $data['reply_id']      ?? null,
                $data['uploaded_by'],
                $data['original_name'],
                $data['stored_name'],
                $data['file_type'],
                $data['file_size'],
            ]
        );
    }

    public static function getAttachments(int $ticketId): array
    {
        return Database::fetchAll(
            "SELECT a.*, CONCAT(u.first_name,' ',u.last_name) AS uploader_name
             FROM ticket_attachments a
             JOIN users u ON u.id = a.uploaded_by
             WHERE a.ticket_id = ?
             ORDER BY a.created_at DESC",
            [$ticketId]
        );
    }

    // ── Activity Log ──────────────────────────────────────────

    public static function getTimeline(int $ticketId): array
    {
        return Database::fetchAll(
            "SELECT l.*, CONCAT(u.first_name,' ',u.last_name) AS user_name, u.role
             FROM ticket_activity_logs l
             JOIN users u ON u.id = l.user_id
             WHERE l.ticket_id = ?
             ORDER BY l.created_at ASC",
            [$ticketId]
        );
    }

    // ── Reports ───────────────────────────────────────────────

    public static function getSlaReport(string $fromDate, string $toDate): array
    {
        return Database::fetchAll(
            "SELECT t.ticket_number, t.subject,
                    p.name AS priority, p.sla_hours,
                    t.sla_due_date, t.sla_breached,
                    s.name AS status,
                    CONCAT(u.first_name,' ',u.last_name) AS agent
             FROM tickets t
             JOIN priorities p ON p.id = t.priority_id
             JOIN statuses   s ON s.id = t.status_id
             LEFT JOIN users u ON u.id = t.assigned_to
             WHERE DATE(t.created_at) BETWEEN ? AND ?
             ORDER BY t.sla_breached DESC, t.sla_due_date ASC",
            [$fromDate, $toDate]
        );
    }

    public static function getDeptReport(string $fromDate, string $toDate): array
    {
        return Database::fetchAll(
            "SELECT d.name AS department,
                    COUNT(t.id) AS total,
                    SUM(CASE WHEN t.status_id IN (5,6) THEN 1 ELSE 0 END) AS resolved,
                    SUM(CASE WHEN t.sla_breached = 1 THEN 1 ELSE 0 END) AS breached
             FROM departments d
             LEFT JOIN tickets t ON t.department_id = d.id AND DATE(t.created_at) BETWEEN ? AND ?
             GROUP BY d.id, d.name
             ORDER BY total DESC",
            [$fromDate, $toDate]
        );
    }
}
