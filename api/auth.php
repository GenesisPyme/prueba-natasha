<?php
// api/auth.php
// Modo simple: llave fija para proteger POST/PUT/DELETE.
// Recomendado: luego migramos a login real (sesión + password_hash).

function require_admin() {
$keyServer = 'NatashaModels_2025_ADMIN_KEY_7F9a1cB3zX';


  $headers = function_exists('getallheaders') ? getallheaders() : [];
  $keyClient = '';

  if (isset($headers['X-Admin-Key'])) $keyClient = $headers['X-Admin-Key'];
  if (isset($headers['x-admin-key'])) $keyClient = $headers['x-admin-key'];

  // También permitir por query (?key=...)
  if (!$keyClient && isset($_GET['key'])) $keyClient = $_GET['key'];

  if (!$keyClient || !hash_equals($keyServer, $keyClient)) {
    http_response_code(401);
    echo json_encode(['ok'=>false,'error'=>'Unauthorized']);
    exit;
  }
}

// Verifica si la request trae una Admin Key válida, sin cortar la ejecución.
function is_admin_request(): bool {
  $keyServer = 'NatashaModels_2025_ADMIN_KEY_7F9a1cB3zX';
  $keyClient = $_SERVER['HTTP_X_ADMIN_KEY'] ?? '';
  return ($keyClient && hash_equals($keyServer, $keyClient));
}
