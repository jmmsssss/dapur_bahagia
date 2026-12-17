<?php
define('API_REQUEST', true);
require_once __DIR__ . '/../config/api_helper.php';
require_once __DIR__ . '/../class/Menu.php';

$method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$menuObj = new Menu();

if ($method === 'GET') {
    $search = (string) ($_GET['search'] ?? '');
    $filter = (string) ($_GET['filter'] ?? 'all');
    $menus  = $menuObj->getAllWithVariants($search, $filter);
    json_response(200, 'Daftar menu berhasil diambil.', $menus);
}

if ($method === 'POST') {
    api_require_owner();

    $userId = (int) current_user_id();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create') {
        $nama         = trim((string) ($_POST['nama'] ?? ''));
        $harga        = (int) ($_POST['harga'] ?? 0);
        $portion      = trim((string) ($_POST['portion'] ?? '6 pcs'));
        $subtitle     = trim((string) ($_POST['subtitle'] ?? ''));
        $badge        = trim((string) ($_POST['badge'] ?? ''));
        $badgeVariant = trim((string) ($_POST['badge_variant'] ?? Menu::BADGE_TERRACOTTA));
        $deskripsi    = trim((string) ($_POST['deskripsi'] ?? ''));

        if ($nama === '' || $harga <= 0) {
            json_response(400, 'Nama menu dan harga (> 0) wajib diisi.', null);
        }

        $variantsJson = (string) ($_POST['variants'] ?? '[]');
        $rawVariants  = json_decode($variantsJson, true);
        $variants     = [];
        if (is_array($rawVariants)) {
            foreach ($rawVariants as $v) {
                $vNama = trim((string) ($v['nama'] ?? ''));
                if ($vNama === '') {
                    continue;
                }
                $tambahan   = max(0, (int) ($v['tambahan'] ?? 0));
                $vDesc      = trim((string) ($v['deskripsi'] ?? ''));
                $variants[] = [
                    'nama'      => $vNama,
                    'deskripsi' => $vDesc !== '' ? $vDesc : ('Kemasan ' . $portion . ' • ' . $vNama),
                    'tambahan'  => $tambahan,
                ];
            }
        }
        if (empty($variants)) {
            $variants = [[
                'nama'      => 'Original ' . $portion,
                'deskripsi' => 'Kemasan ' . $portion . ' dengan saus mentai spesial',
                'tambahan'  => 0,
            ]];
        }

        $uploadedPath = api_handle_uploaded_image('foto_file', 'menu', 2097152, false);
        $finalPhoto   = $uploadedPath ?: BRAND_HERO_URL;

        if ($deskripsi === '') {
            $deskripsi = "Olahan segar {$nama} ({$portion}) dengan saus mentai creamy gurih yang di-torch langsung.";
        }
        if ($subtitle === '') {
            $subtitle = 'Kemasan ' . $portion . ' • Saus mentai & nori panggang';
        }

        $newId = $menuObj->createMenuWithVariants([
            'nama'          => $nama,
            'subtitle'      => $subtitle,
            'deskripsi'     => $deskripsi,
            'harga'         => $harga,
            'badge'         => $badge,
            'badge_variant' => $badgeVariant,
            'foto'          => $finalPhoto,
            'owner_foto'    => $finalPhoto,
        ], $variants, $userId);

        if ($newId === false) {
            api_delete_local_upload($uploadedPath);
            json_response(500, 'Gagal menambahkan menu baru.', null);
        }

        $created = $menuObj->getByIdWithVariants((int) $newId);
        json_response(201, "Menu \"{$nama}\" berhasil ditambahkan.", $created);
    }

    if ($action === 'update') {
        $id           = (int) ($_POST['id'] ?? 0);
        $nama         = trim((string) ($_POST['nama'] ?? ''));
        $harga        = (int) ($_POST['harga'] ?? 0);
        $subtitle     = isset($_POST['subtitle']) ? trim((string) $_POST['subtitle']) : null;
        $badge        = isset($_POST['badge']) ? trim((string) $_POST['badge']) : null;
        $badgeVariant = isset($_POST['badge_variant']) ? trim((string) $_POST['badge_variant']) : null;
        $deskripsi    = trim((string) ($_POST['deskripsi'] ?? ''));
        $variantsJson = (string) ($_POST['variants'] ?? '[]');
        $variants     = json_decode($variantsJson, true);
        if (!is_array($variants)) {
            $variants = [];
        }

        if ($id <= 0 || $nama === '' || $harga <= 0) {
            json_response(400, 'ID, nama menu, dan harga (> 0) wajib diisi.', null);
        }

        $existing = $menuObj->findById(Database::TABLE_MENUS, $id);
        if (!$existing) {
            json_response(404, 'Menu tidak ditemukan.', null);
        }

        $uploadedPath = api_handle_uploaded_image('foto_file', 'menu', 2097152, false);
        $finalPhoto   = $uploadedPath ?: $existing['foto'];
        $photoChanged = ($uploadedPath !== null);

        $updatePayload = [
            'nama'       => $nama,
            'harga'      => $harga,
            'deskripsi'  => $deskripsi,
            'foto'       => $finalPhoto,
            'owner_foto' => $photoChanged ? $finalPhoto : $existing['owner_foto'],
        ];
        if ($subtitle !== null) {
            $updatePayload['subtitle'] = $subtitle;
        }
        if ($badge !== null) {
            $updatePayload['badge'] = $badge;
        }
        if ($badgeVariant !== null) {
            $updatePayload['badge_variant'] = $badgeVariant;
        }

        $ok = $menuObj->updateMenuWithVariants($id, $updatePayload, $variants, $userId);
        if (!$ok) {
            api_delete_local_upload($uploadedPath);
            json_response(500, 'Gagal memperbarui menu.', null);
        }

        if ($photoChanged) {
            api_delete_local_upload($existing['foto'] ?? null);
            if (($existing['owner_foto'] ?? '') !== ($existing['foto'] ?? '')) {
                api_delete_local_upload($existing['owner_foto'] ?? null);
            }
        }

        $updated = $menuObj->getByIdWithVariants($id);
        json_response(200, "Menu \"{$nama}\" berhasil diperbarui.", $updated);
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            json_response(400, 'ID menu tidak valid.', null);
        }
        $existing = $menuObj->findById(Database::TABLE_MENUS, $id);
        if (!$existing) {
            json_response(404, 'Menu tidak ditemukan.', null);
        }
        if (!$menuObj->delete(Database::TABLE_MENUS, $id)) {
            json_response(500, 'Gagal menghapus menu.', null);
        }

        api_delete_local_upload($existing['foto'] ?? null);
        if (($existing['owner_foto'] ?? '') !== ($existing['foto'] ?? '')) {
            api_delete_local_upload($existing['owner_foto'] ?? null);
        }

        json_response(200, "Menu \"{$existing['nama']}\" telah dihapus.", ['id' => $id]);
    }

    json_response(400, 'Aksi menu tidak dikenali.', null);
}

json_response(405, 'Metode HTTP tidak diizinkan.', null);
