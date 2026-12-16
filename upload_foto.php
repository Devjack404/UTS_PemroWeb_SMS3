<?php
//fungsi untuk mengecek lalu mengunggah file gambar ke folder img
//hasilnya array berisi status (true/false) dan message (nama file baru atau pesan error)
function upload_foto($File){
    $uploadOk = 1;
    $hasil = array();
    $message = '';

    //File properties:
    $FileName = $File['name'];
    $TmpLocation = $File['tmp_name'];
    $FileSize = $File['size'];

    //Figure out what kind of file this is:
    $FileExt = explode('.', $FileName);
    $FileExt = strtolower(end($FileExt));

    //Allowed files:
    $Allowed = array('jpg', 'png', 'gif', 'jpeg');

    // Check file size
    // error INI_SIZE = file melebihi upload_max_filesize di php.ini, ukurannya terbaca 0
    if ($FileSize > 500000 || $File['error'] == UPLOAD_ERR_INI_SIZE) {
        $message .= "Sorry, your file is too large, max 500KB. ";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if (!in_array($FileExt, $Allowed)) {
        $message .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. ";
        $uploadOk = 0;
    }

    // Cek isi file asli (MIME), bukan hanya ekstensinya
    if ($uploadOk == 1) {
        $mimeOk = array('image/jpeg', 'image/png', 'image/gif');
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $TmpLocation !== '' && is_uploaded_file($TmpLocation) ? $finfo->file($TmpLocation) : '';
        if (!in_array($mime, $mimeOk, true) || @getimagesize($TmpLocation) === false) {
            $message .= "Sorry, the file content is not a valid image. ";
            $uploadOk = 0;
        }
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $message .= "Sorry, your file was not uploaded. ";
        $hasil['status'] = false;
    } else {
        //if everything is ok, try to upload file
        //Create new filename:
        //nama dibuat server (tanggal + acak) supaya unik dan tidak memakai nama dari pengguna
        $NewName = date("YmdHis") . bin2hex(random_bytes(3)) . '.' . $FileExt;
        $UploadDestination = "img/" . $NewName;

        if (move_uploaded_file($TmpLocation, $UploadDestination)) {
            //echo "The file has been uploaded.";
            $message .= $NewName;
            $hasil['status'] = true;
        } else {
            $message .= "Sorry, there was an error uploading your file. ";
            $hasil['status'] = false;
        }
    }

    $hasil['message'] = $message;
    return $hasil;
}
?>
