<?php

/**
 * Helper bersama untuk endpoint JSON di folder api/ (unggah file gambar & pembersihan file).
 */

require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/akses.php';

/**
 * Validasi dan simpan file gambar yang diunggah secara aman ke folder /uploads/.
 * Mengembalikan path relatif ('uploads/...') atau null jika opsional dan tidak ada file.
 */
function api_handle_uploaded_image(
    string $fieldName,
    string $prefix,
    int $maxBytes = 2097152,
    bool $required = false,
    string $missingMessage = 'Silakan pilih file gambar terlebih dahulu.'
): ?string {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            json_response(400, $missingMessage, null);
        }
        return null;
    }

    $file = $_FILES[$fieldName];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        json_response(400, 'Gagal mengunggah file gambar.', null);
    }
    if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
        $maxMb = (int) round($maxBytes / (1024 * 1024));
        json_response(400, "Ukuran file gambar maksimal {$maxMb} MB.", null);
    }
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        json_response(400, 'Sumber file unggahan tidak valid.', null);
    }

    $ext = strtolower((string) pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        json_response(400, 'Format gambar harus JPG, JPEG, PNG, atau WEBP.', null);
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false || (int) ($imageInfo[0] ?? 0) <= 0 || (int) ($imageInfo[1] ?? 0) <= 0) {
        json_response(400, 'File bukan gambar asli yang valid.', null);
    }

    $uploadsRoot   = __DIR__ . '/../uploads';
    $realUploadDir = realpath($uploadsRoot);
    if ($realUploadDir === false || !is_writable($realUploadDir)) {
        error_log('[Dapur Bahagia] Uploads directory is missing or not writable.');
        json_response(500, 'Direktori penyimpanan unggahan tidak tersedia.', null);
    }

    $safePrefix = '';
    $lowerPrefix = strtolower($prefix);
    $prefixLen = strlen($lowerPrefix);
    for ($i = 0; $i < $prefixLen; $i++) {
        $ch = $lowerPrefix[$i];
        if (ctype_alnum($ch) || $ch === '_') {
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

/**
 * Hapus file lokal di folder uploads/ secara aman (tidak pernah menyentuh images/ atau .htaccess).
 */
function api_delete_local_upload(?string $relativePath): void
{
    $path = trim((string) ($relativePath ?? ''));
    if ($path === '' || strpos($path, 'uploads/') !== 0) {
        return;
    }

    $filename = basename($path);
    if ($filename === '' || $filename === '.htaccess') {
        return;
    }

    $uploadsRoot = realpath(__DIR__ . '/../uploads');
    if ($uploadsRoot === false) {
        return;
    }

    $candidate = realpath($uploadsRoot . DIRECTORY_SEPARATOR . $filename);
    if ($candidate !== false && strpos($candidate, $uploadsRoot . DIRECTORY_SEPARATOR) === 0 && is_file($candidate)) {
        @unlink($candidate);
    }
}
