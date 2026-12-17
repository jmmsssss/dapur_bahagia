<?php
/**
 * Child Class Menu (extends Database)
 * Mengelola katalog menu, varian dinamis (sistem pre-order), dan keranjang pelanggan.
 */

require_once __DIR__ . '/Database.php';

class Menu extends Database
{
    public const BADGE_TERRACOTTA = 'terracotta';
    public const BADGE_NORI       = 'nori';

    /**
     * Format satu baris varian dari database.
     */
    private function formatVariant(array $v): array
    {
        return [
            'id'          => (int) $v['id'],
            'kode_varian' => $v['kode_varian'] !== '' ? $v['kode_varian'] : 'v-' . $v['id'],
            'nama'        => (string) $v['nama'],
            'deskripsi'   => (string) ($v['deskripsi'] ?? ''),
            'harga'       => (int) $v['harga'],
            'tambahan'    => (int) $v['tambahan'],
        ];
    }

    /**
     * Simpan daftar varian untuk satu menu secara konsisten.
     */
    private function saveMenuVariants(
        int $menuId,
        int $baseHarga,
        array $variants,
        int $userId,
        array $oldDescByName = []
    ): void {
        $cleaned = [];
        foreach ($variants as $v) {
            $vNama = trim((string) ($v['nama'] ?? ''));
            if ($vNama !== '') {
                $cleaned[] = $v;
            }
        }
        if (empty($cleaned)) {
            $cleaned = [['nama' => 'Reguler', 'tambahan' => 0, 'deskripsi' => '']];
        }

        foreach ($cleaned as $idx => $v) {
            $vNama    = trim((string) $v['nama']);
            $tambahan = max(0, (int) ($v['tambahan'] ?? 0));
            $vHarga   = max(0, $baseHarga + $tambahan);
            $vDesc    = trim((string) ($v['deskripsi'] ?? ''));
            if ($vDesc === '' && isset($oldDescByName[strtolower($vNama)])) {
                $vDesc = $oldDescByName[strtolower($vNama)];
            }

            $this->insert(self::TABLE_MENU_VARIANTS, [
                'menu_id'     => $menuId,
                'kode_varian' => 'v-' . $menuId . '-' . ($idx + 1),
                'nama'        => $vNama,
                'deskripsi'   => $vDesc,
                'harga'       => $vHarga,
                'tambahan'    => $tambahan,
                'created_by'  => $userId,
                'updated_by'  => $userId,
            ]);
        }
    }

    /**
     * Ambil seluruh menu beserta varian.
     */
    public function getAllWithVariants(string $search = '', string $filter = 'all'): array
    {
        $sql    = 'SELECT * FROM `' . self::TABLE_MENUS . '`';
        $params = [];

        $q = trim($search);
        if ($q !== '') {
            $like   = '%' . $q . '%';
            $sql   .= ' WHERE (`nama` LIKE ? OR `subtitle` LIKE ? OR `deskripsi` LIKE ? OR `badge` LIKE ? OR EXISTS (SELECT 1 FROM `' . self::TABLE_MENU_VARIANTS . '` mv WHERE mv.`menu_id` = `' . self::TABLE_MENUS . '`.`id` AND (mv.`nama` LIKE ? OR mv.`deskripsi` LIKE ?)))';
            $params = [$like, $like, $like, $like, $like, $like];
        }
        $sql .= ' ORDER BY `id` ASC';

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $menus = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        if (empty($menus)) {
            return [];
        }

        $allVariants    = $this->select(self::TABLE_MENU_VARIANTS, [], 'id ASC');
        $variantsByMenu = [];
        foreach ($allVariants as $v) {
            $variantsByMenu[(int) $v['menu_id']][] = $this->formatVariant($v);
        }

        $result = [];
        foreach ($menus as $m) {
            $mid = (int) $m['id'];
            if ($filter === 'paket') {
                $isPaket = (
                    stripos((string) $m['badge'], 'paket') !== false
                    || stripos((string) $m['subtitle'], 'paket') !== false
                    || stripos((string) $m['slug'], 'birthday') !== false
                    || stripos((string) $m['nama'], 'birthday') !== false
                );
                if (!$isPaket) {
                    continue;
                }
            }

            $m['id']     = $mid;
            $m['harga']  = (int) $m['harga'];
            $m['varian'] = $variantsByMenu[$mid] ?? [];
            $result[]    = $m;
        }

        return $result;
    }

    /**
     * Ambil satu menu beserta daftar variannya berdasarkan ID.
     */
    public function getByIdWithVariants(int $id): ?array
    {
        $menu = $this->findById(self::TABLE_MENUS, $id);
        if (!$menu) {
            return null;
        }
        $variants          = $this->select(self::TABLE_MENU_VARIANTS, ['menu_id' => $id], 'id ASC');
        $formattedVariants = [];
        foreach ($variants as $v) {
            $formattedVariants[] = $this->formatVariant($v);
        }

        $menu['id']     = (int) $menu['id'];
        $menu['harga']  = (int) $menu['harga'];
        $menu['varian'] = $formattedVariants;

        return $menu;
    }

    /**
     * Buat menu baru + varian awal dalam transaksi atomik.
     */
    public function createMenuWithVariants(array $data, array $variants, int $userId): int|false
    {
        $nama = trim((string) ($data['nama'] ?? ''));
        if ($nama === '') {
            return false;
        }

        $lowerNama = strtolower($nama);
        $baseSlug  = '';
        $prevDash  = false;
        $namaLen   = strlen($lowerNama);
        for ($i = 0; $i < $namaLen; $i++) {
            $ch = $lowerNama[$i];
            if (ctype_alnum($ch)) {
                $baseSlug .= $ch;
                $prevDash  = false;
            } elseif (!$prevDash) {
                $baseSlug .= '-';
                $prevDash  = true;
            }
        }
        $baseSlug = trim($baseSlug, '-');
        $slug     = substr($baseSlug !== '' ? $baseSlug : 'menu', 0, 95) . '-' . date('YmdHis') . rand(100, 999);
        $harga    = max(0, (int) ($data['harga'] ?? 0));
        $foto     = trim((string) ($data['foto'] ?? ''));

        try {
            $this->conn->beginTransaction();

            $menuId = $this->insert(self::TABLE_MENUS, [
                'slug'            => $slug,
                'nama'            => $nama,
                'subtitle'        => trim((string) ($data['subtitle'] ?? 'Saus mentai & nori panggang')),
                'deskripsi'       => trim((string) ($data['deskripsi'] ?? '')),
                'harga'           => $harga,
                'badge'           => trim((string) ($data['badge'] ?? '')),
                'badge_variant'   => ($data['badge_variant'] ?? self::BADGE_TERRACOTTA) === self::BADGE_NORI ? self::BADGE_NORI : self::BADGE_TERRACOTTA,
                'foto'            => $foto,
                'owner_foto'      => trim((string) ($data['owner_foto'] ?? $foto)),
                'object_position' => trim((string) ($data['object_position'] ?? 'object-center')),
                'created_by'      => $userId,
                'updated_by'      => $userId,
            ]);

            if ($menuId === false) {
                $this->conn->rollBack();
                return false;
            }

            $this->saveMenuVariants((int) $menuId, $harga, $variants, $userId);
            $this->conn->commit();
            return (int) $menuId;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('[Dapur Bahagia] createMenuWithVariants failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update menu dan sinkronisasi variannya dalam transaksi atomik.
     */
    public function updateMenuWithVariants(int $menuId, array $data, array $variants, int $userId): bool
    {
        $existing = $this->findById(self::TABLE_MENUS, $menuId);
        if (!$existing) {
            return false;
        }

        $harga     = max(0, (int) ($data['harga'] ?? $existing['harga']));
        $foto      = trim((string) ($data['foto'] ?? $existing['foto']));
        $ownerFoto = array_key_exists('owner_foto', $data) && trim((string) $data['owner_foto']) !== ''
            ? trim((string) $data['owner_foto'])
            : ($foto !== $existing['foto'] ? $foto : $existing['owner_foto']);

        $badgeVariant = array_key_exists('badge_variant', $data)
            ? (($data['badge_variant'] === self::BADGE_NORI) ? self::BADGE_NORI : self::BADGE_TERRACOTTA)
            : $existing['badge_variant'];

        try {
            $this->conn->beginTransaction();

            $updated = $this->update(self::TABLE_MENUS, [
                'nama'          => trim((string) ($data['nama'] ?? $existing['nama'])),
                'subtitle'      => array_key_exists('subtitle', $data) ? trim((string) $data['subtitle']) : $existing['subtitle'],
                'deskripsi'     => trim((string) ($data['deskripsi'] ?? $existing['deskripsi'])),
                'harga'         => $harga,
                'badge'         => array_key_exists('badge', $data) ? trim((string) $data['badge']) : $existing['badge'],
                'badge_variant' => $badgeVariant,
                'foto'          => $foto,
                'owner_foto'    => $ownerFoto,
                'updated_by'    => $userId,
            ], $menuId);

            if (!$updated) {
                $this->conn->rollBack();
                return false;
            }

            $oldVariants   = $this->select(self::TABLE_MENU_VARIANTS, ['menu_id' => $menuId], 'id ASC');
            $oldDescByName = [];
            foreach ($oldVariants as $ov) {
                $oldDescByName[strtolower(trim((string) $ov['nama']))] = (string) $ov['deskripsi'];
            }

            $stmt = $this->conn->prepare('DELETE FROM `' . self::TABLE_MENU_VARIANTS . '` WHERE `menu_id` = ?');
            $stmt->bindValue(1, $menuId, PDO::PARAM_INT);
            $stmt->execute();

            $this->saveMenuVariants($menuId, $harga, $variants, $userId, $oldDescByName);
            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('[Dapur Bahagia] updateMenuWithVariants failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Ambil item keranjang milik user.
     */
    public function getCartItems(int $userId): array
    {
        $sql = 'SELECT * FROM `' . self::TABLE_CART_ITEMS . '` WHERE `user_id` = ? ORDER BY `id` ASC';

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        foreach ($rows as &$r) {
            $r['id']           = (int) $r['id'];
            $r['menu_id']      = (int) $r['menu_id'];
            $r['harga_satuan'] = (int) $r['harga_satuan'];
            $r['qty']          = (int) $r['qty'];
        }
        unset($r);

        return $rows;
    }

    public function getCartCount(int $userId): int
    {
        $sql  = 'SELECT COALESCE(SUM(`qty`), 0) AS total_qty FROM `' . self::TABLE_CART_ITEMS . '` WHERE `user_id` = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        return (int) ($row['total_qty'] ?? 0);
    }

    /**
     * Tambah atau gabungkan item ke keranjang user (sistem pre-order).
     */
    public function addToCart(int $userId, int $menuId, string $varianNama, int $qty): bool
    {
        $menu = $this->getByIdWithVariants($menuId);
        if (!$menu) {
            return false;
        }

        $qty                = max(1, $qty);
        $selectedVarianNama = trim($varianNama);
        $selectedVarianDesc = (string) $menu['subtitle'];
        $hargaSatuan        = (int) $menu['harga'];

        if (!empty($menu['varian'])) {
            $matched = null;
            foreach ($menu['varian'] as $v) {
                if (strcasecmp($v['nama'], $selectedVarianNama) === 0 || (string) $v['id'] === $selectedVarianNama) {
                    $matched = $v;
                    break;
                }
            }
            if (!$matched) {
                return false;
            }
            $selectedVarianNama = $matched['nama'];
            $selectedVarianDesc = $matched['deskripsi'] !== '' ? $matched['deskripsi'] : $menu['subtitle'];
            $hargaSatuan        = (int) $matched['harga'];
        } elseif ($selectedVarianNama === '') {
            $selectedVarianNama = 'Reguler';
        }

        $stmt = $this->conn->prepare(
            'SELECT `id`, `qty` FROM `' . self::TABLE_CART_ITEMS . '` WHERE `user_id` = ? AND `menu_id` = ? AND `varian_nama` = ? LIMIT 1'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $menuId, PDO::PARAM_INT);
        $stmt->bindValue(3, $selectedVarianNama, PDO::PARAM_STR);
        $stmt->execute();
        $existing = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        if ($existing) {
            return $this->update(self::TABLE_CART_ITEMS, [
                'qty'          => (int) $existing['qty'] + $qty,
                'harga_satuan' => $hargaSatuan,
                'updated_by'   => $userId,
            ], (int) $existing['id']);
        }

        $inserted = $this->insert(self::TABLE_CART_ITEMS, [
            'user_id'          => $userId,
            'menu_id'          => $menuId,
            'menu_nama'        => $menu['nama'],
            'varian_nama'      => $selectedVarianNama,
            'varian_deskripsi' => $selectedVarianDesc,
            'harga_satuan'     => $hargaSatuan,
            'qty'              => $qty,
            'foto'             => $menu['foto'],
            'created_by'       => $userId,
            'updated_by'       => $userId,
        ]);

        return $inserted !== false;
    }

    /**
     * Ubah jumlah item keranjang milik user (verifikasi kepemilikan).
     */
    public function updateCartQty(int $userId, int $cartItemId, int $delta): bool
    {
        $stmt = $this->conn->prepare(
            'SELECT `id`, `qty` FROM `' . self::TABLE_CART_ITEMS . '` WHERE `id` = ? AND `user_id` = ? LIMIT 1'
        );
        $stmt->bindValue(1, $cartItemId, PDO::PARAM_INT);
        $stmt->bindValue(2, $userId, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        if (!$row) {
            return false;
        }

        $newQty = max(1, (int) $row['qty'] + $delta);
        return $this->update(self::TABLE_CART_ITEMS, [
            'qty'        => $newQty,
            'updated_by' => $userId,
        ], $cartItemId);
    }

    /**
     * Hapus satu item keranjang milik user (verifikasi kepemilikan).
     */
    public function removeCartItem(int $userId, int $cartItemId): bool
    {
        $stmt = $this->conn->prepare(
            'DELETE FROM `' . self::TABLE_CART_ITEMS . '` WHERE `id` = ? AND `user_id` = ?'
        );
        $stmt->bindValue(1, $cartItemId, PDO::PARAM_INT);
        $stmt->bindValue(2, $userId, PDO::PARAM_INT);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }

    /**
     * Kosongkan keranjang user setelah checkout berhasil.
     */
    public function clearCart(int $userId): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM `' . self::TABLE_CART_ITEMS . '` WHERE `user_id` = ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
