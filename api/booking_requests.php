<?php
// api/booking_requests.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
  $data = json_input();

  $model_id = isset($data['model_id']) && $data['model_id'] !== '' ? (int)$data['model_id'] : null;
  $name = trim($data['name'] ?? '');
  $company = trim($data['company'] ?? '');
  $email = trim($data['email'] ?? '');
  $phone = trim($data['phone'] ?? '');
  $job_type = trim($data['job_type'] ?? '');
  $event_date = trim($data['event_date'] ?? '');
  $budget_range = trim($data['budget_range'] ?? '');
  $message = trim($data['message'] ?? '');

  if ($name === '' || $email === '' || $job_type === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Faltan campos requeridos']);
    exit;
  }

  // event_date puede ser '' -> NULL
  $event_date_db = ($event_date !== '') ? $event_date : null;

  if ($model_id === null) {
    $stmt = $conn->prepare("
      INSERT INTO booking_requests (model_id, name, company, email, phone, job_type, event_date, budget_range, message)
      VALUES (NULL,?,?,?,?,?,?,?,?)
    ");
    $stmt->bind_param('ssssssss', $name, $company, $email, $phone, $job_type, $event_date_db, $budget_range, $message);
  } else {
    $stmt = $conn->prepare("
      INSERT INTO booking_requests (model_id, name, company, email, phone, job_type, event_date, budget_range, message)
      VALUES (?,?,?,?,?,?,?,?,?)
    ");
    $stmt->bind_param('issssssss', $model_id, $name, $company, $email, $phone, $job_type, $event_date_db, $budget_range, $message);
  }

  $stmt->execute();
  echo json_encode(['ok'=>true]);
  exit;
}

// Admin: ver solicitudes
require_admin();

if ($method === 'GET') {
  $stmt = $conn->prepare("
    SELECT br.*, m.stage_name
    FROM booking_requests br
    LEFT JOIN models m ON m.id = br.model_id
    ORDER BY br.created_at DESC
    LIMIT 200
  ");
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  echo json_encode(['ok'=>true,'data'=>$rows]);
  exit;
}

http_response_code(405);
echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
