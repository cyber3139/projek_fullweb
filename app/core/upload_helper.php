<?php
function upload_image($fieldName, $targetDir, $oldFile = null) {
    // default: pakai file lama jika tidak ada upload baru
    $fileName = $oldFile;

    // cek apakah ada file baru diupload
    if (!empty($_FILES[$fieldName]['name'])) {
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($ext, $allowed)) {
            throw new Exception("File tidak valid. Hanya boleh JPG, JPEG, PNG, GIF.");
        }

        if ($_FILES[$fieldName]['size'] > $maxSize) {
            throw new Exception("Ukuran file terlalu besar. Maksimal 2MB.");
        }

        $fileName = uniqid('logo_') . '.' . $ext;
        $targetPath = $targetDir . $fileName;

        if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
            throw new Exception("Gagal upload file.");
        }
    }

    return $fileName;
}