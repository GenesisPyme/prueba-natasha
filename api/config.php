<?php
// api/config.php
header('Content-Type: application/json; charset=utf-8');

// Ajustar con tus credenciales (local y Hostinger)
$DB_HOST = 'localhost';
$DB_NAME = 'database';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306; // si tu MySQL está en 3307, cambiá esto a 3307

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
  $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
  $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
  http_response_code(500);

  // En localhost mostramos el detalle para diagnosticar
  $host = $_SERVER['HTTP_HOST'] ?? '';
  $detail = (in_array($host, ['localhost', '127.0.0.1']))
    ? (' | ' . $e->getMessage())
    : '';

  echo json_encode([
    'ok' => false,
    'error' => 'DB connection failed' . $detail
  ]);
  exit;
}

function json_input() {
  $raw = file_get_contents('php://input');
  if (!$raw) return [];
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

function require_method($m) {
  if (($_SERVER['REQUEST_METHOD'] ?? '') !== $m) {
    http_response_code(405);
    echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
    exit;
  }
}
