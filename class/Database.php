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

    // Inisialisasi koneksi PDO saat objek database dibuat.

    public function __construct()
    {
        $this->conn = get_pdo();
    }

    // Lepaskan referensi objek saat siklus hidup berakhir.
    public function __destruct()
    {
        $this->conn = null;
    }

    // Mencegah SQL Injection dengan validasi menjaga nama tabel & kolom (struktur), sementara prepared statement + bindValue menjaga isinya (data) [best practice]
    protected function validateTable(string $tabel): string // konfirmasi apakah nama tabel ada di allowedTables
    {
        if (!in_array($tabel, $this->allowedTables, true)) { 
            throw new PDOException('Nama tabel tidak valid.');
        }
        return $tabel;
    }
    protected function validateIdentifier(string $column): string //memvalidasi nama tabel yang diizinkan
    {
        $len = strlen($column);
        if ($len === 0) {
            throw new PDOException('Nama kolom tidak valid.');
        }
        $first = $column[0];
        if (!ctype_alpha($first) && $first !== '_') { //pastikan karakter pertama adalah huruf atau underscore
            throw new PDOException('Nama kolom tidak valid.');
        }
        for ($i = 1; $i < $len; $i++) {
            $ch = $column[$i];
            if (!ctype_alnum($ch) && $ch !== '_') { //pastikan karakter berikutnya adalah huruf, angka, atau underscore
                throw new PDOException('Nama kolom tidak valid.');
            }
        }
        return $column;
    }
    protected function bindValues(PDOStatement $stmt, array $values): void // Mengisi setiap tanda ? di query dengan nilai asli sesuai tipe datanya. [best practice]
// Note: stmt adalah objek PDOStatement yang sudah di-prepare (teks $sql dikunci dulu lewat prepare), values adalah array berisi nilai-nilai untuk bindValue
    {
        foreach (array_values($values) as $idx => $val) { // looping berdasarkan jumlah '?' di query SQL, yang kemudian akan diisi tipe data sesuai value yang diberikan.
// Note: array_values() reset indeks ke 0, jadi bisa ditambahkan 1 untuk menyesuaikan posisi bindValue yang selalu dimulai dari 1.
            $pos = $idx + 1;
            if ($val === null) {
                $stmt->bindValue($pos, null, PDO::PARAM_NULL);
                /*
                 * $stmt->bindValue($pos, $val, $type);
                 * $pos: Urutan tanda ? di query (misal 1, 2, dst.)
                 * $val: Data aslinya yang mau dimasukkan (misal 'dimsum' atau 5)
                 * $type: Label tipe datanya untuk PDO (misal PDO::PARAM_STR atau PDO::PARAM_INT)
                 */
            } elseif (is_int($val)) {
                $stmt->bindValue($pos, $val, PDO::PARAM_INT);
            } elseif (is_bool($val)) {
                $stmt->bindValue($pos, $val ? 1 : 0, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($pos, (string) $val, PDO::PARAM_STR);
            }
        }
    }

    // Method Generik SELECT dengan PDO Prepared Statement.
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
            $parts = explode(' ', trim($orderBy));
            $col   = $parts[0] ?? '';
            $dir   = strtoupper($parts[1] ?? 'ASC');
            if ($col !== '' && ($dir === 'ASC' || $dir === 'DESC')) {
                $safeOrderCol = $this->validateIdentifier($col);
                $sql .= ' ORDER BY `' . $safeOrderCol . '` ' . $dir;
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

    // Ambil satu baris berdasarkan Primary Key `id`.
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
