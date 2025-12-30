<?php
// api/model_photos.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $model_id = (int)($_GET['model_id'] ?? 0);
  if ($model_id <= 0) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing model_id']);
    exit;
  }

  $stmt = $conn->prepare("
    SELECT id, img_path, is_primary, sort_order, created_at
    FROM model_photos
    WHERE model_id=?
    ORDER BY is_primary DESC, sort_order ASC, id ASC
  ");
  $stmt->bind_param('i', $model_id);
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  echo json_encode(['ok'=>true,'data'=>$rows]);
  exit;
}

// Escritura: admin
require_admin();

if ($method === 'POST') {
  $data = json_input();
  $action = trim($data['action'] ?? '');

  if ($action === 'set_primary') {
    $photo_id = (int)($data['photo_id'] ?? 0);
    if ($photo_id <= 0) {
      http_response_code(400);
      echo json_encode(['ok'=>false,'error'=>'Missing photo_id']);
      exit;
    }

    // Buscar model_id
    $stmt = $conn->prepare("SELECT model_id FROM model_photos WHERE id=? LIMIT 1");
    $stmt->bind_param('i', $photo_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if(!$row){
      http_response_code(404);
      echo json_encode(['ok'=>false,'error'=>'Photo not found']);
      exit;
    }
    $model_id = (int)$row['model_id'];

    // reset
    $stmt2 = $conn->prepare("UPDATE model_photos SET is_primary=0 WHERE model_id=?");
    $stmt2->bind_param('i', $model_id);
    $stmt2->execute();

    // set
    $stmt3 = $conn->prepare("UPDATE model_photos SET is_primary=1 WHERE id=?");
    $stmt3->bind_param('i', $photo_id);
    $stmt3->execute();

    echo json_encode(['ok'=>true]);
    exit;
  }

  // Insert normal: asociar img_path a model
  $model_id = (int)($data['model_id'] ?? 0);
  $img_path = trim($data['img_path'] ?? '');
  $is_primary = !empty($data['is_primary']) ? 1 : 0;
  $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

  if ($model_id <= 0 || $img_path === '') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  if ($is_primary === 1) {
    $stmt0 = $conn->prepare("UPDATE model_photos SET is_primary=0 WHERE model_id=?");
    $stmt0->bind_param('i', $model_id);
    $stmt0->execute();
  }

  $stmt = $conn->prepare("
    INSERT INTO model_photos (model_id, img_path, is_primary, sort_order)
    VALUES (?,?,?,?)
  ");
  $stmt->bind_param('isii', $model_id, $img_path, $is_primary, $sort_order);
  $stmt->execute();

  echo json_encode(['ok'=>true,'id'=>$stmt->insert_id]);
  exit;
}

if ($method === 'DELETE') {
  $id = (int)($_GET['id'] ?? 0);
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing id']);
    exit;
  }

  // Tomar path (para borrar archivo si querés)
  $stmt = $conn->prepare("SELECT img_path FROM model_photos WHERE id=? LIMIT 1");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();

  $stmt2 = $conn->prepare("DELETE FROM model_photos WHERE id=?");
  $stmt2->bind_param('i', $id);
  $stmt2->execute();

  // Borrado físico (opcional)
  if ($row && !empty($row['img_path'])) {
    $abs = realpath(__DIR__ . '/..' . $row['img_path']);
    $uploadsRoot = realpath(__DIR__ . '/../uploads');
    if ($abs && $uploadsRoot && strpos($abs, $uploadsRoot) === 0 && file_exists($abs)) {
      @unlink($abs);
    }
  }

  echo json_encode(['ok'=>true]);
  exit;
}

http_response_code(405);
echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
