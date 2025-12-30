<?php
// api/upload_model.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_admin();

require_method('POST');

if (!isset($_FILES['file'])) {
  http_response_code(400);
  echo json_encode(['ok'=>false,'error'=>'Missing file']);
  exit;
}

$file = $_FILES['file'];
if ($file['error'] !== UPLOAD_ERR_OK) {
  http_response_code(400);
  echo json_encode(['ok'=>false,'error'=>'Upload error']);
  exit;
}

$allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!isset($allowed[$mime])) {
  http_response_code(415);
  echo json_encode(['ok'=>false,'error'=>'Unsupported image type']);
  exit;
}

$ext = $allowed[$mime];
$dir = __DIR__ . '/../uploads/models';
if (!is_dir($dir)) mkdir($dir, 0755, true);

$filename = 'model_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
$dest = $dir . '/' . $filename;

if (!move_uploaded_file($file['tmp_name'], $dest)) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>'Could not save file']);
  exit;
}

$publicPath = '/uploads/models/' . $filename;
echo json_encode(['ok'=>true,'path'=>$publicPath]);
