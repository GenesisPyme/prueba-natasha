<?php
// api/catalog.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $res = $conn->query('SELECT id,title,subtitle,category,video_url AS videoUrl FROM catalog ORDER BY id DESC');
  $rows = $res->fetch_all(MYSQLI_ASSOC);
  echo json_encode(['ok'=>true,'data'=>$rows]);
  exit;
}

require_admin();

if ($method === 'POST') {
  $data = json_input();
  $title = trim($data['title'] ?? '');
  $subtitle = trim($data['subtitle'] ?? 'Cátedra Natasha Models');
  $category = trim($data['category'] ?? '');
  $videoUrl = trim($data['videoUrl'] ?? '');

  if ($title==='' || $category==='' || $videoUrl==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $stmt = $conn->prepare('INSERT INTO catalog (title,subtitle,category,video_url) VALUES (?,?,?,?)');
  $stmt->bind_param('ssss', $title, $subtitle, $category, $videoUrl);
  $stmt->execute();

  echo json_encode(['ok'=>true,'id'=>$stmt->insert_id]);
  exit;
}

if ($method === 'PUT') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $data = json_input();
  $title = trim($data['title'] ?? '');
  $subtitle = trim($data['subtitle'] ?? 'Cátedra Natasha Models');
  $category = trim($data['category'] ?? '');
  $videoUrl = trim($data['videoUrl'] ?? '');

  if ($title==='' || $category==='' || $videoUrl==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $stmt = $conn->prepare('UPDATE catalog SET title=?, subtitle=?, category=?, video_url=? WHERE id=?');
  $stmt->bind_param('ssssi', $title, $subtitle, $category, $videoUrl, $id);
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}

if ($method === 'DELETE') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $stmt = $conn->prepare('DELETE FROM catalog WHERE id=?');
  $stmt->bind_param('i', $id);
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}

http_response_code(405);
echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
