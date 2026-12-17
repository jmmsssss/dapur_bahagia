<?php
/**
 * Parent Class Database (PDO MySQL)
 * Menggunakan koneksi PDO singleton (get_pdo()) serta method CRUD generik berbasis Prepared Statement.
 */

require_once __DIR__ . '/../config/connection.php';

class Database
{
    public const TABLE_USERS         = 'users';
    public const TABLE_MENUS         = 'menus';
    public const TABLE_MENU_VARIANTS = 'menu_variants';
    public const TABLE_ORDERS        = 'orders';
    public const TABLE_ORDER_ITEMS   = 'order_items';
    public const TABLE_CART_ITEMS    = 'cart_items';

    protected ?PDO $conn = null;

    private array $allowedTables = [
        self::TABLE_USERS,
        self::TABLE_MENUS,
        self::TABLE_MENU_VARIANTS,
        self::TABLE_ORDERS,
        self::TABLE_ORDER_ITEMS,
        self::TABLE_CART_ITEMS,
    ];

    /**
     * Inisialisasi referensi koneksi PDO singleton saat objek dibuat.
     */
    public function __construct(?PDO $externalConn = null)
    {
        $this->conn = ($externalConn instanceof PDO) ? $externalConn : get_pdo();
    }

    /**
     * Lepaskan referensi objek saat siklus hidup berakhir (tidak menutup singleton global).
     */
    public function __destruct()
    {
        $this->conn = null;
    }

    protected function validateTable(string $tabel): string
    {
        if (!in_array($tabel, $this->allowedTables, true)) {
            throw new InvalidArgumentException('Nama tabel tidak valid.');
        }
        return $tabel;
    }

    protected function validateIdentifier(string $column): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column)) {
            throw new InvalidArgumentException('Nama kolom tidak valid.');
        }
        return $column;
    }

    /**
     * Bind parameter positional (?) PDO sesuai tipe data PHP (aman untuk LIMIT ? dan NULL).
     */
    protected function bindValues(PDOStatement $stmt, array $values): void
    {
        foreach (array_values($values) as $idx => $val) {
            $pos = $idx + 1;
            if ($val === null) {
                $stmt->bindValue($pos, null, PDO::PARAM_NULL);
            } elseif (is_int($val)) {
                $stmt->bindValue($pos, $val, PDO::PARAM_INT);
            } elseif (is_bool($val)) {
                $stmt->bindValue($pos, $val ? 1 : 0, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($pos, (string) $val, PDO::PARAM_STR);
            }
        }
    }

    /**
     * Method Generik SELECT dengan PDO Prepared Statement.
     */
    public function select(string $tabel, array $where = [], string $orderBy = '', int $limit = 0): array
    {
        $tabel  = $this->validateTable($tabel);
        $sql    = "SELECT * FROM `{$tabel}`";
        $params = [];

        if (!empty($where)) {
            $clauses = [];
            foreach ($where as $col => $val) {
                $safeCol   = $this->validateIdentifier((string) $col);
                $clauses[] = "`{$safeCol}` = ?";
                $params[]  = $val;
            }
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        if ($orderBy !== '') {
            if (preg_match('/^([a-zA-Z_][a-zA-Z0-9_]*)\s+(ASC|DESC)$/i', trim($orderBy), $m)) {
                $sql .= ' ORDER BY `' . $m[1] . '` ' . strtoupper($m[2]);
            } elseif (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', trim($orderBy))) {
                $sql .= ' ORDER BY `' . trim($orderBy) . '` ASC';
            }
        }

        if ($limit > 0) {
            $sql     .= ' LIMIT ?';
            $params[] = $limit;
        }

        $stmt = $this->conn->prepare($sql);
        $this->bindValues($stmt, $params);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Ambil satu baris berdasarkan Primary Key `id`.
     */
    public function findById(string $tabel, int $id): ?array
    {
        $rows = $this->select($tabel, ['id' => $id], '', 1);
        return $rows[0] ?? null;
    }

    /**
     * Method Generik INSERT berbasis array asosiatif dengan PDO Prepared Statement.
     */
    public function insert(string $tabel, array $data): int|false
    {
        $tabel = $this->validateTable($tabel);
        if (empty($data)) {
            return false;
        }

        $columns      = [];
        $placeholders = [];
        $values       = [];

        foreach ($data as $col => $val) {
            $safeCol        = $this->validateIdentifier((string) $col);
            $columns[]      = "`{$safeCol}`";
            $placeholders[] = '?';
            $values[]       = $val;
        }

        $sql = sprintf(
            'INSERT INTO `%s` (%s) VALUES (%s)',
            $tabel,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = $this->conn->prepare($sql);
        $this->bindValues($stmt, $values);
        if (!$stmt->execute()) {
            return false;
        }

        return (int) $this->conn->lastInsertId();
    }

    /**
     * Method Generik UPDATE berbasis array asosiatif & ID dengan PDO Prepared Statement.
     */
    public function update(string $tabel, array $data, int $id): bool
    {
        $tabel = $this->validateTable($tabel);
        if (empty($data) || $id <= 0) {
            return false;
        }

        $sets   = [];
        $values = [];

        foreach ($data as $col => $val) {
            $safeCol  = $this->validateIdentifier((string) $col);
            $sets[]   = "`{$safeCol}` = ?";
            $values[] = $val;
        }

        $values[] = $id;
        $sql      = sprintf('UPDATE `%s` SET %s WHERE `id` = ?', $tabel, implode(', ', $sets));

        $stmt = $this->conn->prepare($sql);
        $this->bindValues($stmt, $values);
        return $stmt->execute();
    }

    /**
     * Method Generik DELETE berdasarkan ID dengan PDO Prepared Statement.
     */
    public function delete(string $tabel, int $id): bool
    {
        $tabel = $this->validateTable($tabel);
        if ($id <= 0) {
            return false;
        }

        $sql  = "DELETE FROM `{$tabel}` WHERE `id` = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
