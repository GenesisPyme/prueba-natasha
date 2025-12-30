<?php
// api/staff.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $res = $conn->query('SELECT id,name,role,category,img_path AS img FROM staff ORDER BY id DESC');
  $rows = $res->fetch_all(MYSQLI_ASSOC);
  echo json_encode(['ok'=>true,'data'=>$rows]);
  exit;
}

// Admin required for write operations
require_admin();

if ($method === 'POST') {
  $data = json_input();
  $name = trim($data['name'] ?? '');
  $role = trim($data['role'] ?? '');
  $category = trim($data['category'] ?? '');
  $img = trim($data['img'] ?? '');

  if ($name==='' || $role==='' || $category==='' || $img==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $stmt = $conn->prepare('INSERT INTO staff (name,role,category,img_path) VALUES (?,?,?,?)');
  $stmt->bind_param('ssss', $name, $role, $category, $img);
  $stmt->execute();

  echo json_encode(['ok'=>true,'id'=>$stmt->insert_id]);
  exit;
}

if ($method === 'PUT') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $data = json_input();
  $name = trim($data['name'] ?? '');
  $role = trim($data['role'] ?? '');
  $category = trim($data['category'] ?? '');
  $img = trim($data['img'] ?? '');

  if ($name==='' || $role==='' || $category==='' || $img==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $stmt = $conn->prepare('UPDATE staff SET name=?, role=?, category=?, img_path=? WHERE id=?');
  $stmt->bind_param('ssssi', $name, $role, $category, $img, $id);
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}

if ($method === 'DELETE') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $stmt = $conn->prepare('DELETE FROM staff WHERE id=?');
  $stmt->bind_param('i', $id);
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}

http_response_code(405);
echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
