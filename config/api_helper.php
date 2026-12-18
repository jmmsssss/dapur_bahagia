<?php // Helper (menu dan order) untuk endpoint JSON di folder api/ (unggah file gambar & pembersihan file).

require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/akses.php';

/**
 * Validasi dan simpan file gambar yang diunggah secara aman ke folder /uploads/.
 * Mengembalikan path relatif ('uploads/...') atau null jika opsional dan tidak ada file.
 */
function api_handle_uploaded_image(
    $fieldName, // nama input file di form HTML (misal: 'foto_menu', 'bukti_bayar')
    $prefix, // awalan nama file (di dapat dari folder api) agar mudah dibedakan di folder uploads/
    $maxBytes = 2097152, // 2 MB
    $required = false,
    $missingMessage = 'Silakan pilih file gambar terlebih dahulu.'
) {
    // cek apakah ada file yang diunggah
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            json_response(400, $missingMessage, null);
        }
        return null;
    }

    $file = $_FILES[$fieldName];
    // jika ada error selain UPLOAD_ERR_NO_FILE, misal UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE, UPLOAD_ERR_PARTIAL, dll
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) { 
        json_response(400, 'Gagal mengunggah file gambar.', null);
    }
    // jika ukuran file 0 atau lebih besar dari batas maksimal
    if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
        $maxMb = (int) round($maxBytes / (1024 * 1024)); // konversi byte ke MB (1 MB = 2^10 * 2^10)
        json_response(400, "Ukuran file gambar maksimal {$maxMb} MB.", null);
    }
    // jika sumber file unggahan tidak valid
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        json_response(400, 'Sumber file unggahan tidak valid.', null);
    }

    // Validasi ekstensi file gambar
    $ext = strtolower((string) pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        json_response(400, 'Format gambar harus JPG, JPEG, PNG, atau WEBP.', null);
    }

    // Validasi apakah file benar-benar gambar
    $imageInfo = @getimagesize($file['tmp_name']); //ambil ukuran asli gambar (width, height, type, dll) dari file unggahan
    if ($imageInfo === false || (int) ($imageInfo[0] ?? 0) <= 0 || (int) ($imageInfo[1] ?? 0) <= 0) {
        json_response(400, 'File bukan gambar asli yang valid.', null);
    }

    $uploadsRoot   = __DIR__ . '/../uploads';
    $realUploadDir = realpath($uploadsRoot); //konversi path ke path absolut (C:\laragon\www\tekweb\uploads)
    if ($realUploadDir === false || !is_writable($realUploadDir)) {
        error_log('[Dapur Bahagia] Uploads directory is missing or not writable.');
        json_response(500, 'Direktori penyimpanan unggahan tidak tersedia.', null);
    }

    // Buat nama file unik dengan awalan $prefix dan nomor urut 1000–9999
    $safePrefix = '';
    $lowerPrefix = strtolower($prefix);
    $prefixLen = strlen($lowerPrefix);
    for ($i = 0; $i < $prefixLen; $i++) { //ambil karakter satu per satu dari $prefix
        $ch = $lowerPrefix[$i];
        if (ctype_alnum($ch) || $ch === '_') { //jika alfanumerik atau underscore
            $safePrefix .= $ch;
        }
    }
    if ($safePrefix === '') {
        $safePrefix = 'file';
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    $filename    = '';
    for ($i = 1000; $i <= 9999; $i++) {
        $used = false;
        foreach ($allowedExts as $checkExt) {
            if (file_exists($realUploadDir . DIRECTORY_SEPARATOR . $safePrefix . '_' . $i . '.' . $checkExt)) {
                $used = true;
                break;
            }
        }
        if (!$used) {
            $filename = $safePrefix . '_' . $i . '.' . $ext;
            break;
        }
    }
    if ($filename === '') {
        json_response(400, 'Kapasitas maksimal upload foto (1000–9999) telah tercapai.', null);
    }

    $destPath   = $realUploadDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        json_response(500, 'Gagal menyimpan file gambar ke folder uploads.', null);
    }

    return 'uploads/' . $filename;
}

// Hapus file lokal di folder uploads/ secara aman
function api_delete_local_upload($relativePath)
{
    //simpan path relatif ke folder uploads/ agar tidak bisa menghapus file di luar folder uploads/
    $path = trim((string) ($relativePath ?? ''));
    //pastikan path relatif dimulai dengan 'uploads/'
    if ($path === '' || strpos($path, 'uploads/') !== 0) { 
        return;
    }
    $filename = basename($path); //buang path folder agar hanya tersisa nama file
    if ($filename === '' || $filename === '.htaccess') { //blokir config .htaccess
        return;
    }

    // pastikan file berada di dalam folder uploads/
    $uploadsRoot = realpath(__DIR__ . '/../uploads');
    if ($uploadsRoot === false) {
        return;
    }

    $candidate = realpath($uploadsRoot . DIRECTORY_SEPARATOR . $filename);
    if ($candidate !== false && strpos($candidate, $uploadsRoot . DIRECTORY_SEPARATOR) === 0 && is_file($candidate)) { //konfirmasi file benar benar file di dalam folder uploads/
        @unlink($candidate);
    }
}
