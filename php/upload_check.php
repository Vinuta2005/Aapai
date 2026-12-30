<?php
foreach ($_FILES as $field => $file) {
    if ($file['error'] === UPLOAD_ERR_NO_FILE) continue;
    if ($field === 'id_proof' || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5242880 || !is_uploaded_file($file['tmp_name'])) {
        http_response_code(400); exit('Please use a sample image under 5 MB. ID documents are disabled.');
    }
    $kind = @getimagesize($file['tmp_name']);
    $ext = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp'][$kind[2] ?? 0] ?? null;
    if (!$ext) {http_response_code(400); exit('Use a JPEG, PNG or WebP image.');}
    $_FILES[$field]['name'] = bin2hex(random_bytes(16)).'.'.$ext;
}
