<?php // $_FILES: penampung informasi file yang di-upload lewat form HTML
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/akses.php';

function api_handle_uploaded_image($fieldName, //nama file yg diunggah
$prefix, //awalan nama file (ambil dari folder api) supaya mudah dibedakan di /uploads/
$maxBytes = 2097152, // 2 MB
$required = false, 
$missingMessage = 'Silahkan pilih file gambar terlebih dahulu.'){

    // error handling: uploaded file existence
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE){
        // isset(): cek keberadaan kotak <input type="file">
        // Note: dalam $FILES['foto'] ada 'name', 'type', 'tmp_name' (server temp location), 'error', 'size'
        if ($required){
            json_response(400, $missingMessage, null);
        }
        return null;
    }

    $file = $_FILES[$fieldName];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)); //simpan tipe file

    // pathinfo($path, $flag): return string khusus bagian yg diminta
    // tipe $flag: PATHINFO_DIRNAME (nama folder), PATHINFO_FILENAME (nama file), PATHINFO_EXTENSION (tipe file),PATHINFO_BASENAME (nama file + ekstensi), PATHINFO_ALL
    
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])){
        //in_array($nilai_dicari, $array_target, $strict) output: true/false
        //strict = true (===, hrs sama persis) dan false (==, konversi tipe data dlu sblm bandingin)
        json_response(400, 'Format gambar harus JPG, JPEG, PNG, atau WEBP.', null);
    }
    if ($file['size'] > $maxBytes){
        json_response(400, 'Ukuran file maksimal 2 MB.', null);
    }

    $filename = $prefix . '_'. time() . '.' . $ext;
    $destPath = __DIR__ . '/../uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)){
        json_response(500, 'Gagal menyimpan file gambar.', null);
    }
    return 'uploads/' . $filename;
}

function api_delete_local_upload($relativePath){
    if (!empty($relativePath) && strpos($relativePath, 'uploads/') === 0) {
        // strpos(string $teks_sumber, string $teks_dicari, int $mulai_dari=0): int|false [parameter 3 opsional]

        $fullPath = __DIR__ . '/../' . $relativePath;
        
        if (file_exists($fullPath)){ //periksa keberadaan pada /uploads/
            unlink($fullPath); //hapus file
        }
    }
}