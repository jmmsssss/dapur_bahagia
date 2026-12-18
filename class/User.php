<?php // Mengelola autentikasi dan registrasi pelanggan.
require_once __DIR__ . '/Database.php';

class User extends Database
{
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_OWNER    = 'owner';

    // Cek apakah email atau username sudah terdaftar di database.
    public function existsByEmailOrUsername(string $email, string $username): bool
    {
        // kalo ada muncul (difetch jadi true), kalo gaada kosong (difetch jadi false)
        $sql  = 'SELECT 1 FROM `' . self::TABLE_USERS . '` WHERE `email` = ? OR `username` = ? LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([strtolower(trim($email)), trim($username)]);
        return $stmt->fetchColumn() !== false;
    }

    // Cari akun berdasarkan email atau username dengan Prepared Statement.
    public function findByIdentifier($identifier)
    {
        $clean = trim($identifier);
        $sql   = 'SELECT * FROM `' . self::TABLE_USERS . '` WHERE `email` = ? OR `username` = ? LIMIT 1';
        $stmt  = $this->conn->prepare($sql);
        $stmt->execute([strtolower($clean), $clean]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC); //ambil hasil sebagai array asosiatif (key = nama kolom, value = isi kolom)

        return $row ?: null;
    }

    // Verifikasi kredensial login beserta role yang dipilih pada tab Login.
    public function verifyCredentials(string $identifier, string $password, string $expectedRole = ''): array
    {
        $idVal = trim($identifier); //email atau username yang dimasukkan user
        // wajib isi email/username dan password, jika kosong langsung return error
        if ($idVal === '' || trim($password) === '') {
            return [
                'success' => false,
                'code'    => 'empty',
                'message' => 'Email/Username dan Password tidak boleh kosong.',
                'user'    => null,
            ];
        }
        // validasi format email
        if (strpos($idVal, '@') !== false && (strpos($idVal, '.') === false || strpos($idVal, ' ') !== false)) {
            // strpos($string_utama, $teks_dicari); true jika ada, false jika tidak ada
            return [
                'success' => false,
                'code'    => 'invalid_email',
                'message' => 'Format email tidak valid.',
                'user'    => null,
            ];
        }
        // cari username/email di database
        $user = $this->findByIdentifier($idVal);
        if (!$user) {
            $isCustomer = ($expectedRole === self::ROLE_CUSTOMER || $expectedRole === '');
            return [
                'success' => false,
                'code'    => $isCustomer ? 'not_found' : 'invalid',
                'message' => $isCustomer
                    ? 'Akun belum terdaftar. Silakan lengkapi pendaftaran akun baru.'
                    : 'Email/Username atau password yang dimasukkan salah.',
                'user'    => null,
            ];
        }
        // cek role akun sesuai tab login yang dipilih
        if ($expectedRole !== '' && $user['role'] !== $expectedRole) { 
            return [
                'success' => false,
                'code'    => 'wrong_role',
                'message' => ($expectedRole === self::ROLE_OWNER)
                    ? 'Akun ini bukan akun Owner.'
                    : 'Gunakan tab Owner untuk masuk ke akun Owner.',
                'user'    => null,
            ];
        }

        $legacyDemoHashes = [
            '$2b$12$FfYZr0FLKnpaXeRrGVpNjuF2BzY9Ep.1n2kfql1gGkbRPS/1m.dVm',
            '$2b$12$wiz/CMu.yr1kpXgz13hYuekBueVT4HVgFGftczsCjB.z31d5paE3.',
        ];
        if (in_array((string) $user['password_hash'], $legacyDemoHashes, true)) {
            //in_array($nilai_dicari, $array_target, $strict) output: true/false
            //strict = true (===, hrs sama persis) dan false (==, konversi tipe data dlu sblm bandingin)
            $newDemoHash = password_hash('123123123', PASSWORD_BCRYPT);
            $this->update(self::TABLE_USERS, ['password_hash' => $newDemoHash], (int) $user['id']);
            $user['password_hash'] = $newDemoHash;
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            // password_verify($password_input, $hash_database) output: true/false
            return [
                'success' => false,
                'code'    => 'invalid',
                'message' => 'Email/Username atau password yang dimasukkan salah.',
                'user'    => null,
            ];
        }

        unset($user['password_hash']); //hapus password dari array supaya tidak bocor ke session/frontend
        //unset($variabel) atau unset($array['key']): hapus variabel atau hapus elemen array dengan key tertentu
        return [
            'success' => true,
            'code'    => 'ok',
            'message' => 'Login berhasil.',
            'user'    => $user,
        ];
    }

    // Registrasi akun pelanggan baru dengan password_hash().
    public function register(array $payload): array
    {
        $nama     = trim((string) ($payload['nama'] ?? ''));
        $username = trim((string) ($payload['username'] ?? ''));
        $email    = strtolower(trim((string) ($payload['email'] ?? '')));
        $password = (string) ($payload['password'] ?? '');
        $confirm  = (string) ($payload['confirm_password'] ?? '');

        if ($nama === '' || $username === '' || $email === '' || trim($password) === '' || trim($confirm) === '') {
            return ['success' => false, 'message' => 'Data tidak lengkap. Harap isi seluruh kolom wajib.'];
        }
        if (trim($email) === '' || strpos($email, '@') === false || strpos($email, '.') === false || strpos($email, ' ') !== false) {
            return ['success' => false, 'message' => 'Format email tidak valid.'];
        }
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Data tidak lengkap: Password minimal 8 karakter.'];
        }
        if ($password !== $confirm) {
            return ['success' => false, 'message' => 'Konfirmasi password tidak cocok.'];
        }
        if ($this->existsByEmailOrUsername($email, $username)) {
            return ['success' => false, 'message' => 'Email atau Username sudah terdaftar. Silakan gunakan data lain atau masuk melalui halaman Login.'];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        try {
            $newId = $this->insert(self::TABLE_USERS, [
                'nama'          => $nama,
                'username'      => $username,
                'email'         => $email,
                'password_hash' => $hash,
                'role'          => self::ROLE_CUSTOMER,
                'no_hp'         => '',
                'alamat'        => '',
            ]);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') { //kode error PDO 23000 = duplicate entry (email/username sudah ada di database)
                return ['success' => false, 'message' => 'Email atau Username sudah terdaftar. Silakan gunakan data lain atau masuk melalui halaman Login.'];
            }
            error_log('[Dapur Bahagia] Register error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan akun baru.'];
        }

        if ($newId === false) {
            return ['success' => false, 'message' => 'Gagal menyimpan akun baru ke database.'];
        }

        //hapus password dari array supaya tidak bocor ke session/frontend
        $created = $this->findById(self::TABLE_USERS, (int) $newId);
        if ($created) {
            unset($created['password_hash']);
        }

        return [
            'success' => true,
            'message' => 'Akun berhasil dibuat.',
            'user'    => $created,
        ];
    }
}
