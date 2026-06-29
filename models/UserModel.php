<?php
/**
 * ============================================================
 * User Model
 * ============================================================
 */

class UserModel
{
    // ── Find / Fetch ─────────────────────────────────────────

    public static function findById(int $id): ?array
    {
        return Database::fetchOne(
            "SELECT u.*, d.name AS department_name
             FROM users u
             LEFT JOIN departments d ON d.id = u.department_id
             WHERE u.id = ?",
            [$id]
        );
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::fetchOne(
            "SELECT * FROM users WHERE email = ?", [$email]
        );
    }

    /**
     * List users with optional filters + pagination
     */
    public static function getAll(array $filters = [], int $limit = PER_PAGE, int $offset = 0): array
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['role'])) {
            $where[]  = 'u.role = ?';
            $params[] = $filters['role'];
        }
        if (!empty($filters['search'])) {
            $where[]  = '(u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)';
            $s        = '%' . $filters['search'] . '%';
            array_push($params, $s, $s, $s);
        }
        if (isset($filters['is_active'])) {
            $where[]  = 'u.is_active = ?';
            $params[] = $filters['is_active'];
        }

        $whereStr = implode(' AND ', $where);

        $sql = "SELECT u.*, d.name AS department_name
                FROM users u
                LEFT JOIN departments d ON d.id = u.department_id
                WHERE {$whereStr}
                ORDER BY u.created_at DESC
                LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll($sql, $params);
    }

    public static function countAll(array $filters = []): int
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['role'])) {
            $where[]  = 'role = ?';
            $params[] = $filters['role'];
        }
        if (!empty($filters['search'])) {
            $where[]  = '(first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)';
            $s        = '%' . $filters['search'] . '%';
            array_push($params, $s, $s, $s);
        }

        $whereStr = implode(' AND ', $where);
        $row = Database::fetchOne("SELECT COUNT(*) AS cnt FROM users WHERE {$whereStr}", $params);
        return (int)($row['cnt'] ?? 0);
    }

    /**
     * Get all active agents (for assignment dropdown)
     */
    public static function getAgents(int $departmentId = 0): array
    {
        $sql    = "SELECT id, first_name, last_name, email, department_id
                   FROM users WHERE role = 'agent' AND is_active = 1";
        $params = [];
        if ($departmentId) {
            $sql    .= " AND department_id = ?";
            $params[] = $departmentId;
        }
        $sql .= " ORDER BY first_name";
        return Database::fetchAll($sql, $params);
    }

    // ── Create / Update ───────────────────────────────────────

    public static function create(array $data): int
    {
        return Database::insert(
            "INSERT INTO users (employee_id, first_name, last_name, email, password, phone, role, department_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['employee_id']  ?? null,
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                password_hash($data['password'], HASH_ALGO, ['cost' => HASH_COST]),
                $data['phone']        ?? null,
                $data['role']         ?? 'user',
                $data['department_id'] ?? null,
            ]
        );
    }

    public static function update(int $id, array $data): int
    {
        return Database::execute(
            "UPDATE users SET first_name=?, last_name=?, phone=?, department_id=?, role=?, is_active=?, updated_at=NOW()
             WHERE id=?",
            [
                $data['first_name'],
                $data['last_name'],
                $data['phone']         ?? null,
                $data['department_id'] ?? null,
                $data['role'],
                $data['is_active'],
                $id,
            ]
        );
    }

    public static function updateProfile(int $id, array $data): int
    {
        return Database::execute(
            "UPDATE users SET first_name=?, last_name=?, phone=?, updated_at=NOW() WHERE id=?",
            [$data['first_name'], $data['last_name'], $data['phone'] ?? null, $id]
        );
    }

    public static function updatePassword(int $id, string $newPassword): int
    {
        $hash = password_hash($newPassword, HASH_ALGO, ['cost' => HASH_COST]);
        return Database::execute(
            "UPDATE users SET password=?, updated_at=NOW() WHERE id=?",
            [$hash, $id]
        );
    }

    public static function updateLastLogin(int $id): void
    {
        Database::execute("UPDATE users SET last_login=NOW() WHERE id=?", [$id]);
    }

    public static function updateProfilePic(int $id, string $filename): void
    {
        Database::execute("UPDATE users SET profile_pic=? WHERE id=?", [$filename, $id]);
    }

    public static function toggleActive(int $id): void
    {
        Database::execute("UPDATE users SET is_active = 1 - is_active WHERE id=?", [$id]);
    }

    public static function delete(int $id): int
    {
        return Database::execute("DELETE FROM users WHERE id=?", [$id]);
    }

    // ── Verification ──────────────────────────────────────────

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function emailExists(string $email, int $excludeId = 0): bool
    {
        $sql    = "SELECT id FROM users WHERE email = ?";
        $params = [$email];
        if ($excludeId) {
            $sql    .= " AND id != ?";
            $params[] = $excludeId;
        }
        return (bool) Database::fetchOne($sql, $params);
    }

    // ── Login Log ────────────────────────────────────────────

    public static function logLogin(string $email, string $status, ?int $userId = null): void
    {
        Database::insert(
            "INSERT INTO login_logs (user_id, email, ip_address, user_agent, status) VALUES (?,?,?,?,?)",
            [
                $userId,
                $email,
                $_SERVER['REMOTE_ADDR'] ?? null,
                $_SERVER['HTTP_USER_AGENT'] ?? null,
                $status,
            ]
        );
    }
}
