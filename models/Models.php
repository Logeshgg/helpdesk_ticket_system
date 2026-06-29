<?php
/**
 * ============================================================
 * Department Model
 * ============================================================
 */
class DepartmentModel
{
    public static function getAll(bool $activeOnly = false): array
    {
        $sql    = "SELECT * FROM departments";
        $params = [];
        if ($activeOnly) { $sql .= " WHERE is_active = 1"; }
        $sql .= " ORDER BY name";
        return Database::fetchAll($sql, $params);
    }

    public static function findById(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM departments WHERE id = ?", [$id]);
    }

    public static function create(array $d): int
    {
        return Database::insert(
            "INSERT INTO departments (name, description) VALUES (?,?)",
            [$d['name'], $d['description'] ?? null]
        );
    }

    public static function update(int $id, array $d): int
    {
        return Database::execute(
            "UPDATE departments SET name=?, description=?, is_active=? WHERE id=?",
            [$d['name'], $d['description'] ?? null, $d['is_active'], $id]
        );
    }

    public static function delete(int $id): int
    {
        return Database::execute("DELETE FROM departments WHERE id=?", [$id]);
    }
}

/**
 * ============================================================
 * Category Model
 * ============================================================
 */
class CategoryModel
{
    public static function getAll(bool $activeOnly = false, int $deptId = 0): array
    {
        $where  = ['1=1'];
        $params = [];
        if ($activeOnly) { $where[] = 'c.is_active = 1'; }
        if ($deptId)     { $where[] = 'c.department_id = ?'; $params[] = $deptId; }

        $whereStr = implode(' AND ', $where);
        return Database::fetchAll(
            "SELECT c.*, d.name AS department_name
             FROM categories c
             LEFT JOIN departments d ON d.id = c.department_id
             WHERE {$whereStr} ORDER BY c.name",
            $params
        );
    }

    public static function findById(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM categories WHERE id = ?", [$id]);
    }

    public static function create(array $d): int
    {
        return Database::insert(
            "INSERT INTO categories (name, department_id, description) VALUES (?,?,?)",
            [$d['name'], $d['department_id'] ?? null, $d['description'] ?? null]
        );
    }

    public static function update(int $id, array $d): int
    {
        return Database::execute(
            "UPDATE categories SET name=?, department_id=?, description=?, is_active=? WHERE id=?",
            [$d['name'], $d['department_id'] ?? null, $d['description'] ?? null, $d['is_active'], $id]
        );
    }

    public static function delete(int $id): int
    {
        return Database::execute("DELETE FROM categories WHERE id=?", [$id]);
    }
}

/**
 * ============================================================
 * Priority Model
 * ============================================================
 */
class PriorityModel
{
    public static function getAll(): array
    {
        return Database::fetchAll("SELECT * FROM priorities WHERE is_active=1 ORDER BY sla_hours ASC");
    }

    public static function findById(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM priorities WHERE id = ?", [$id]);
    }

    public static function update(int $id, array $d): int
    {
        return Database::execute(
            "UPDATE priorities SET name=?, sla_hours=?, color_code=?, is_active=? WHERE id=?",
            [$d['name'], $d['sla_hours'], $d['color_code'], $d['is_active'], $id]
        );
    }
}

/**
 * ============================================================
 * Status Model
 * ============================================================
 */
class StatusModel
{
    public static function getAll(): array
    {
        return Database::fetchAll("SELECT * FROM statuses WHERE is_active=1 ORDER BY id");
    }

    public static function findById(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM statuses WHERE id = ?", [$id]);
    }

    public static function update(int $id, array $d): int
    {
        return Database::execute(
            "UPDATE statuses SET name=?, color_code=?, is_active=? WHERE id=?",
            [$d['name'], $d['color_code'], $d['is_active'], $id]
        );
    }
}

/**
 * ============================================================
 * Settings Model
 * ============================================================
 */
class SettingsModel
{
    private static array $cache = [];

    public static function get(string $key, string $default = ''): string
    {
        if (isset(self::$cache[$key])) return self::$cache[$key];

        $row = Database::fetchOne("SELECT setting_val FROM settings WHERE setting_key=?", [$key]);
        self::$cache[$key] = $row['setting_val'] ?? $default;
        return self::$cache[$key];
    }

    public static function set(string $key, string $value): void
    {
        Database::execute(
            "INSERT INTO settings (setting_key, setting_val) VALUES (?,?)
             ON DUPLICATE KEY UPDATE setting_val=?",
            [$key, $value, $value]
        );
        self::$cache[$key] = $value;
    }

    public static function getAll(): array
    {
        $rows   = Database::fetchAll("SELECT setting_key, setting_val FROM settings ORDER BY setting_key");
        $result = [];
        foreach ($rows as $row) {
            $result[$row['setting_key']] = $row['setting_val'];
        }
        return $result;
    }
}
