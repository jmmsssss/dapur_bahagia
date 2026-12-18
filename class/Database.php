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

    // Ambil semua data dari satu tabel
    public function select($tabel)
    {
        $stmt = $this->conn->query("SELECT * FROM {$tabel}");
        return $stmt->fetchAll(); // tarik semua baris data dari hasil query
    }

    // Ambil satu baris data berdasarkan primary key id
    public function findById($tabel, $id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$tabel} WHERE id = ? LIMIT 1");
        $stmt->execute([(int) $id]); //prepare() + masukkan isi $array ke '?' sesuai urutan
        $row = $stmt->fetch(); // tarik satu baris data dari hasil query
        return $row ? $row : null;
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

        foreach ($data as $col => $val) { // array data diambil setiap isinya: nama $col dan nilainya $val
            $columns[]      = $col;
            $placeholders[] = '?';
            $values[]       = $val;
        }

        //implode ($pemisah, $array) untuk menggabungkan array menjadi string, misal ['a', 'b', 'c'] menjadi "a, b, c"
        $sql = "INSERT INTO {$tabel} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt->execute($values)) { // eksekusi query bersama pengecekan (jika gagal eksekusi query, kembalikan false)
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
            $sets[]   = "{$col} = ?";
            $values[] = $val;
        }

        $values[] = (int) $id; // menambah id di urutan terakhir $values agar sejajar dengan tanda '?' milik "WHERE id = ?"
        $sql      = "UPDATE {$tabel} SET " . implode(', ', $sets) . " WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($values);
    }

    // Hapus satu baris data berdasarkan id
    public function delete($tabel, $id)
    {
        if ((int) $id <= 0) {
            return false;
        }

        $sql  = "DELETE FROM {$tabel} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([(int) $id]);
    }
}
