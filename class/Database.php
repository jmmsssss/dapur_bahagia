<?php
// parent class database berisi koneksi PDO dan method CRUD dasar

require_once __DIR__ . '/../config/connection.php';

class Database {
    public const TABLE_USERS = 'users';
    public const TABLE_MENUS = 'menus';
    public const TABLE_MENU_VARIANTS = 'menu_variants';
    public const TABLE_ORDERS = 'orders';
    public const TABLE_ORDER_ITEMS = 'order_items';
    public const TABLE_CART_ITEMS = 'cart_items';

    protected $conn = null;

    public function __construct(){ //otomatis ambil koneksi PDO saat objek dari class database dibuat
        $this->conn = get_pdo();
    }
    public function __detruct(){
        $this->conn = null; //otomatis lepas koneksi saat objek selesai digunakan
    }
    
    // SELECT
    public function select($tabel){ // panggil semua baris dalam tabel
        $stmt = $this->conn->query("SELECT * FROM {$tabel}"); //query(): run query statis (gada input user)
        return $stmt->fetchAll(); // simpan sebagai dict (assosiative array)
    }
    public function findById($tabel, $id){ // panggil 1 baris berdasarkan id
        $stmt = $this->conn->prepare("SELECT * FROM {$tabel} WHERE id = ? LIMIT 1");
        $stmt->execute([(int) $id]);
        $row = $stmt->fetch(); // fetch() & fetchAll(): khusus select (ambil/baca baris data)
        return $row ? $row : null;
    }

    // INSERT
    public function insert($tabel, $data){
        if (empty($data)){
            return false;
        }
        $columns = [];
        $placeholders = [];
        $values = [];

        foreach ($data as $col => $val){
            $columns[] = $col;
            $placeholders[] = '?'; // penyesuai antara col dan val supaya selaras (menghitung sekarang di col ke brp dgn jumlah '?')
            $values[] = $val;
        }

        // implode ($pemisah, $array) [.join() versi php]
        $sql = "INSERT INTO {$tabel} (" . implode (', ', $columns) . ") VALUES (" . implode(', ', $placeholders).")";
            // Note: itu placeholder isinya array '?' untuk prepared statement
            // INSERT INTO nama_tabel (kolom1, kolom2, kolom3) VALUES ('halo1', 'halo2', 'halo3');


        $stmt = $this->conn->prepare($sql); // prepare(): kirim teks query dengan '?' menuju database dan dikunci (jadi formulir)
        if (!$stmt->execute($values)){// execute(): memasukkan data $val dalam $values[] ke '?' pada $placeholders (isi formulir)
        // formulir yang udah diisi ini langsung sekalian disimpan di database
            return false;
        }

        return (int) $this->conn->lastInsertId(); // kembalikan id AUTO_INCREMENT dari baris yg barusan disimpan
            // Note: kalo kolomnya bukan AUTO_INCREMENT, bakal return "0"
    }
    public function update($tabel, $data, $id)
    {
        if (empty($data) || (int) $id <= 0){
            return false;
        }

        $sets   = [];
        $values = [];

        foreach ($data as $col => $val){
            $sets[]   = "{$col} = ?";
            $values[] = $val;
        }

        $values[] = (int) $id; // menambah id di urutan terakhir $values agar sejajar dengan tanda '?' milik "WHERE id = ?"
        $sql      = "UPDATE {$tabel} SET " . implode(', ', $sets) . " WHERE id = ?";
        //UPDATE nama_tabel SET kolom_1 = nilai_baru_1 , kolom_2 = nilai_baru_2 WHERE id = target_id;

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