<?php
/**
 * Parent Class Database (PDO MySQL)
 * Berisi koneksi PDO dan method CRUD dasar (select, insert, update, delete)
 * supaya class turunan (Menu, Order, User) tidak perlu menulis ulang query yang sama (DRY).
 */

require_once __DIR__ . '/../config/connection.php';

class Database
{
    // Daftar nama tabel sebagai konstanta agar konsisten saat dipanggil di child class
    public const TABLE_USERS         = 'users';
    public const TABLE_MENUS         = 'menus';
    public const TABLE_MENU_VARIANTS = 'menu_variants';
    public const TABLE_ORDERS        = 'orders';
    public const TABLE_ORDER_ITEMS   = 'order_items';
    public const TABLE_CART_ITEMS    = 'cart_items';

    protected $conn = null;

    // Otomatis ambil koneksi PDO saat objek dibuat: $db = new Database();
    public function __construct()
    {
        $this->conn = get_pdo();
    }

    // Lepaskan koneksi saat objek sudah selesai dipakai
    public function __destruct()
    {
        $this->conn = null;
    }

    // Ambil banyak data dari tabel (bisa pakai kondisi WHERE, ORDER BY, dan LIMIT)
    public function select($tabel, $where = [], $orderBy = '', $limit = 0)
    {
        $sql    = "SELECT * FROM `{$tabel}`";
        $values = [];

        // Susun klausa WHERE jika ada filter array asosiatif ['kolom' => 'nilai']
        if (!empty($where)) {
            $clauses = [];
            foreach ($where as $col => $val) {
                $clauses[] = "`{$col}` = ?";
                $values[]  = $val;
            }
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        // Tambahkan pengurutan jika diisi, misal: 'id DESC'
        if ($orderBy !== '') {
            $sql .= ' ORDER BY ' . $orderBy;
        }

        // Batasi jumlah baris jika $limit > 0
        if ($limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil satu baris data berdasarkan primary key id
    public function findById($tabel, $id)
    {
        $rows = $this->select($tabel, ['id' => (int) $id], '', 1);
        return $rows[0] ?? null;
    }

    // Simpan data baru ke tabel dari array asosiatif ['kolom' => 'nilai']
    public function insert($tabel, $data)
    {
        if (empty($data)) {
            return false;
        }

        $columns      = [];
        $placeholders = [];
        $values       = [];

        foreach ($data as $col => $val) {
            $columns[]      = "`{$col}`";
            $placeholders[] = '?';
            $values[]       = $val;
        }

        $sql = "INSERT INTO `{$tabel}` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt->execute($values)) {
            return false;
        }

        // Kembalikan ID baris yang baru saja masuk
        return (int) $this->conn->lastInsertId();
    }

    // Ubah data pada tabel berdasarkan id
    public function update($tabel, $data, $id)
    {
        if (empty($data) || (int) $id <= 0) {
            return false;
        }

        $sets   = [];
        $values = [];

        foreach ($data as $col => $val) {
            $sets[]   = "`{$col}` = ?";
            $values[] = $val;
        }

        $values[] = (int) $id;
        $sql      = "UPDATE `{$tabel}` SET " . implode(', ', $sets) . " WHERE `id` = ?";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($values);
    }

    // Hapus satu baris data berdasarkan id
    public function delete($tabel, $id)
    {
        if ((int) $id <= 0) {
            return false;
        }

        $sql  = "DELETE FROM `{$tabel}` WHERE `id` = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([(int) $id]);
    }
}
