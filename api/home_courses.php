<?php
// api/home_courses.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

function normalize_course_row($r) {
  return [
    'id' => (int)$r['id'],
    'courseKey' => $r['course_key'],
    'cardTitle' => $r['card_title'],
    'cardDesc'  => $r['card_desc'],
    'subtitle'  => $r['subtitle'],
    'modalTitle'=> $r['modal_title'],
    'videoUrl'  => $r['video_url'],
    'duration'  => $r['duration'],
    'modality'  => $r['modality'],
    'modules'   => json_decode($r['modules_json'], true) ?: [],
    'benefits'  => json_decode($r['benefits_json'], true) ?: [],
  ];
}

if ($method === 'GET') {
  $res = $conn->query("SELECT * FROM home_courses ORDER BY id ASC");
  $rows = $res->fetch_all(MYSQLI_ASSOC);
  $data = array_map('normalize_course_row', $rows);
  echo json_encode(['ok'=>true,'data'=>$data]);
  exit;
}

require_admin();

if ($method === 'POST') {
  $d = json_input();

  $courseKey  = trim($d['courseKey'] ?? '');
  $cardTitle  = trim($d['cardTitle'] ?? '');
  $cardDesc   = trim($d['cardDesc'] ?? '');
  $subtitle   = trim($d['subtitle'] ?? '');
  $modalTitle = trim($d['modalTitle'] ?? '');
  $videoUrl   = trim($d['videoUrl'] ?? '');
  $duration   = trim($d['duration'] ?? '3 Meses');
  $modality   = trim($d['modality'] ?? 'Presencial');

  $modules  = $d['modules'] ?? [];
  $benefits = $d['benefits'] ?? [];

  if ($courseKey==='' || $cardTitle==='' || $cardDesc==='' || $subtitle==='' || $modalTitle==='' || $videoUrl==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $modulesJson  = json_encode(array_values(array_filter($modules, fn($x)=>trim((string)$x)!=='')), JSON_UNESCAPED_UNICODE);
  $benefitsJson = json_encode(array_values(array_filter($benefits, fn($x)=>trim((string)$x)!=='')), JSON_UNESCAPED_UNICODE);

  $stmt = $conn->prepare("INSERT INTO home_courses
    (course_key, card_title, card_desc, subtitle, modal_title, video_url, duration, modality, modules_json, benefits_json)
    VALUES (?,?,?,?,?,?,?,?,?,?)");
  $stmt->bind_param('ssssssssss', $courseKey, $cardTitle, $cardDesc, $subtitle, $modalTitle, $videoUrl, $duration, $modality, $modulesJson, $benefitsJson);
  $stmt->execute();

  echo json_encode(['ok'=>true,'id'=>$stmt->insert_id]);
  exit;
}

if ($method === 'PUT') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $d = json_input();

  $courseKey  = trim($d['courseKey'] ?? '');
  $cardTitle  = trim($d['cardTitle'] ?? '');
  $cardDesc   = trim($d['cardDesc'] ?? '');
  $subtitle   = trim($d['subtitle'] ?? '');
  $modalTitle = trim($d['modalTitle'] ?? '');
  $videoUrl   = trim($d['videoUrl'] ?? '');
  $duration   = trim($d['duration'] ?? '3 Meses');
  $modality   = trim($d['modality'] ?? 'Presencial');

  $modules  = $d['modules'] ?? [];
  $benefits = $d['benefits'] ?? [];

  if ($courseKey==='' || $cardTitle==='' || $cardDesc==='' || $subtitle==='' || $modalTitle==='' || $videoUrl==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $modulesJson  = json_encode(array_values(array_filter($modules, fn($x)=>trim((string)$x)!=='')), JSON_UNESCAPED_UNICODE);
  $benefitsJson = json_encode(array_values(array_filter($benefits, fn($x)=>trim((string)$x)!=='')), JSON_UNESCAPED_UNICODE);

  $stmt = $conn->prepare("UPDATE home_courses SET
      course_key=?, card_title=?, card_desc=?, subtitle=?, modal_title=?, video_url=?, duration=?, modality=?, modules_json=?, benefits_json=?
    WHERE id=?");
  $stmt->bind_param('ssssssssssi', $courseKey, $cardTitle, $cardDesc, $subtitle, $modalTitle, $videoUrl, $duration, $modality, $modulesJson, $benefitsJson, $id);
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}

if ($method === 'DELETE') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $stmt = $conn->prepare("DELETE FROM home_courses WHERE id=?");
  $stmt->bind_param('i', $id);
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}

http_response_code(405);
echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
