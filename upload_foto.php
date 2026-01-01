<?php 
function upload_foto($File){    
    $uploadOk = 1;
    $hasil = [];
    $message = '';

    // File properties
    $FileName    = $File['name'];
    $TmpLocation = $File['tmp_name'];
    $FileSize    = $File['size'];

    // Ekstensi file
    $FileExt = strtolower(pathinfo($FileName, PATHINFO_EXTENSION));

    // Allowed extensions
    $Allowed = ['jpg', 'jpeg', 'png', 'gif'];

    // Cek ukuran file (max 500KB)
    if ($FileSize > 500000) {
        $message = "File terlalu besar (maks 500KB)";
        $uploadOk = 0;
    }

    // Cek ekstensi
    if (!in_array($FileExt, $Allowed)) {
        $message = "Hanya JPG, JPEG, PNG & GIF yang diizinkan";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $hasil['status']  = false;
        $hasil['message'] = $message;
    } else {
        // Nama file baru
        $NewName = date("YmdHis") . '.' . $FileExt;
        $UploadDestination = "img/" . $NewName;

        if (move_uploaded_file($TmpLocation, $UploadDestination)) {
            $hasil['status']  = true;
            $hasil['file']    = $NewName;   // 🔥 INI PENTING
            $hasil['message'] = "Upload berhasil";
        } else {
            $hasil['status']  = false;
            $hasil['message'] = "Gagal upload file";
        }
    }

    return $hasil;
}
?>
