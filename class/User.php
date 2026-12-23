<?php

require_once __DIR__ . '/Database.php';

class User extends Database{
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_OWNER = 'owner';

    public function existsByEmailORUsername(string $email, string $username): bool{ //cek email/username di database
        $sql = 'SELECT 1 FROM ' . self::TABLE_USERS . ' WHERE email = ? OR username = ? LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([strtolower(trim($email)), trim ($username)]);

        return $stmt->fetchColumn() != false;
    }
    public function findByIdentifier($identifier){ // helper cek akun berdasarkan email/username
        $clean = trim($identifier); //hapus spasi kosong
        $sql = 'SELECT * FROM ' . self::TABLE_USERS . ' WHERE email = ? OR username = ? LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([strtolower($clean), $clean]);

        $row = $stmt->fetch();
        return $row ?: null;
    }
    public function verifyCredentials(string $identifier, string $password, string $expectedRole=''): array {
        $idVal = trim($identifier); //email ato username
        if ($idVal === '' || trim($password) === ''){ //wajib isi email/username dan password
            return [
                'success' => false,
                'code' => 'empty',
                'message' => 'Email/username dan password tidak boleh kosong.',
                'user' => null,
            ];
        }
        if (strpos($idVal, '@') !== false && (strpos($idVal, '.') === false || strpos($idVal, ' ') !== false)){ //cek format email
            return [
                'success' => false,
                'code' => 'invalid_email',
                'message' => 'Format email tidak valid.',
                'user' => null,
            ];
        }
        $user = $this->findByIdentifier($idVal);
        if (!$user){ //cek keberadaan akun di database
            $isCustomer = ($expectedRole === self::ROLE_CUSTOMER || $expectedRole === '');
            return [
                'success' => false,
                'code' => $isCustomer ? 'not_found' : 'invalid',
                'message' => $isCustomer
                ? 'Akun belum terdaftar. Silakan lengkapi pendaftaran akun baru.'
                : 'Email/Username atau password yang dimasukkan salah.',
                'user' => null,
            ];
        }
        if ($expectedRole !== '' && $user['role'] !== $expectedRole){ //cek kesesuaian role dgn piihan tab login
            return [
                'success' => false,
                'code' => 'wrong_role',
                'message' => ($expectedRole === self::ROLE_OWNER)
                ? 'Akun ini bukan akun Owner.'
                : 'Gunakan tab Owner untuk masuk ke akun Owner.',
                'user' => null,
            ];
        }
        if (!password_verify($password, (string) $user['password_hash'])) { //validasi password di database
            // password_verify($password_input, $hash_database) output: true/false
            return [
                'success' => false,
                'code'    => 'invalid',
                'message' => 'Email/Username atau password yang dimasukkan salah.',
                'user'    => null,
            ];
        }
        unset($user['password_hash']); //hapus password dari array agar tdk bocor di session/frontend
        //unset($variabel) atau unset($array['key']): hapus variabel atau hapus elemen array dengan key tertentu
        return [
            'success' => true,
            'code'    => 'ok',
            'message' => 'Login berhasil.',
            'user'    => $user,
        ];
    }
    // Registrasi akun pelanggan baru dengan password_hash().
    public function register(array $registData): array
    {
        $nama = trim((string) ($registData['nama'] ?? ''));
        $username = trim((string) ($registData['username'] ?? ''));
        $email = strtolower(trim((string) ($registData['email'] ?? '')));
        $password = (string) ($registData['password'] ?? '');
        $confirm = (string) ($registData['confirm_password'] ?? '');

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
            $newId = $this->insert(self::TABLE_USERS, [ // masukkan data register ke database
                'nama' => $nama,
                'username' => $username,
                'email' => $email,
                'password_hash' => $hash,
                'role' => self::ROLE_CUSTOMER,
                'no_hp' => '',
                'alamat' => '',
            ]);
        } catch (PDOException $e) {
            error_log('[Dapur Bahagia] Register error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan akun baru.'];
        }

        if ($newId === false) { // dapet return false dari function insert di Database.php
            return ['success' => false, 'message' => 'Gagal menyimpan akun baru ke database.'];
        }

        // hapus password dari array supaya tidak bocor ke session/frontend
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