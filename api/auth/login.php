<?php
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

session_start();

function respond($ok, $data = [], $code = 200) {
  http_response_code($code);
  echo json_encode(array_merge(['ok' => $ok], $data), JSON_UNESCAPED_UNICODE);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  respond(false, ['error' => 'Method not allowed'], 405);
}

$in = json_input();
$username = trim((string)($in['username'] ?? ''));
$password = (string)($in['password'] ?? '');

if ($username === '' || $password === '') {
  respond(false, ['error' => 'Faltan campos'], 400);
}

/**
 * Rate limit:
 * - Bloquea si en los últimos 10 min hay >= 6 fallos para esa IP o username.
 */
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

$stmt = $conn->prepare("
  SELECT COUNT(*) AS fails
  FROM login_attempts
  WHERE created_at >= (NOW() - INTERVAL 10 MINUTE)
    AND success = 0
    AND (ip = ? OR username = ?)
");
$stmt->bind_param("ss", $ip, $username);
$stmt->execute();
$fails = (int)$stmt->get_result()->fetch_assoc()['fails'];

if ($fails >= 6) {
  respond(false, ['error' => 'Demasiados intentos. Probá de nuevo en 10 minutos.'], 429);
}

// Buscar usuario admin
$stmt = $conn->prepare("SELECT id, username, pass_hash, role, is_active FROM admin_users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Verificar
$success = false;
if ($user && (int)$user['is_active'] === 1) {
  $success = password_verify($password, $user['pass_hash']);
}

// Registrar intento
$stmt = $conn->prepare("INSERT INTO login_attempts (ip, username, success) VALUES (?, ?, ?)");
$succInt = $success ? 1 : 0;
$stmt->bind_param("ssi", $ip, $username, $succInt);
$stmt->execute();

if (!$success) {
  respond(false, ['error' => 'Usuario o contraseña incorrectos'], 401);
}

// Sesión segura
session_regenerate_id(true);
$_SESSION['admin'] = [
  'id' => (int)$user['id'],
  'username' => $user['username'],
  'role' => $user['role']
];

respond(true, [
  'user' => ['username' => $user['username'], 'role' => $user['role']]
]);
