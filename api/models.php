<?php
// api/models.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

// Helpers
function normalize_tags($tags) {
  if (is_array($tags)) return json_encode(array_values($tags), JSON_UNESCAPED_UNICODE);
  $t = trim((string)$tags);
  if ($t === '') return json_encode([], JSON_UNESCAPED_UNICODE);

  // si viene como string "Pasarela, Comercial"
  if ($t[0] !== '[') {
    $parts = array_filter(array_map('trim', explode(',', $t)));
    return json_encode(array_values($parts), JSON_UNESCAPED_UNICODE);
  }
  // si viene JSON string
  $decoded = json_decode($t, true);
  return is_array($decoded) ? json_encode($decoded, JSON_UNESCAPED_UNICODE) : json_encode([], JSON_UNESCAPED_UNICODE);
}

if ($method === 'GET') {
  // Si viene slug => devolver 1 perfil
  $slug = trim($_GET['slug'] ?? '');
  if ($slug !== '') {
    $stmt = $conn->prepare("
      SELECT
        m.*,
        (
          SELECT mp.img_path
          FROM model_photos mp
          WHERE mp.model_id = m.id
          ORDER BY mp.is_primary DESC, mp.sort_order ASC, mp.id ASC
          LIMIT 1
        ) AS cover_img
      FROM models m
      WHERE m.slug = ? AND m.is_active = 1
      LIMIT 1
    ");
    $stmt->bind_param('s', $slug);
    $stmt->execute();
    $model = $stmt->get_result()->fetch_assoc();

    if (!$model) {
      http_response_code(404);
      echo json_encode(['ok'=>false,'error'=>'Model not found']);
      exit;
    }

    // Galería
    $stmt2 = $conn->prepare("
      SELECT id, img_path, is_primary, sort_order
      FROM model_photos
      WHERE model_id = ?
      ORDER BY is_primary DESC, sort_order ASC, id ASC
    ");
    $stmt2->bind_param('i', $model['id']);
    $stmt2->execute();
    $photos = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

    echo json_encode(['ok'=>true,'data'=>['model'=>$model,'photos'=>$photos]]);
    exit;
  }

  // Listado con filtros
  $q = trim($_GET['q'] ?? '');
  $category = trim($_GET['category'] ?? '');
  $availability = trim($_GET['availability'] ?? '');
  $featured = ($_GET['featured'] ?? '') === '1';

  // Público: solo activos. Admin (panel): puede pedir todos con ?all=1
  $all = (($_GET['all'] ?? '') === '1') && function_exists('is_admin_request') && is_admin_request();
  $where = $all ? "1=1" : "m.is_active = 1";
  $params = [];
  $types = "";

  if ($q !== '') {
    // Nota: la tabla del proyecto usa stage_name/slug/city/category. Evitamos columnas que no existan.
    $where .= " AND (m.stage_name LIKE ? OR m.slug LIKE ? OR m.city LIKE ? OR m.category LIKE ?)";
    $like = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "ssss";
  }
  if ($category !== '') {
    $where .= " AND m.category = ?";
    $params[] = $category;
    $types .= "s";
  }
  if ($availability !== '') {
    $where .= " AND m.availability = ?";
    $params[] = $availability;
    $types .= "s";
  }
  if ($featured) {
    $where .= " AND m.is_featured = 1";
  }

  $sql = "
    SELECT
      m.id, m.slug, m.stage_name, m.category, m.tags_json,
      m.bio,
      m.availability, m.is_featured, m.is_active,
      m.height_cm, m.city,
      (
        SELECT mp.img_path
        FROM model_photos mp
        WHERE mp.model_id = m.id
        ORDER BY mp.is_primary DESC, mp.sort_order ASC, mp.id ASC
        LIMIT 1
      ) AS cover_img
    FROM models m
    WHERE $where
    ORDER BY m.is_featured DESC, m.id DESC
  ";

  $stmt = $conn->prepare($sql);
  if ($types !== "") {
    $stmt->bind_param($types, ...$params);
  }
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

  echo json_encode(['ok'=>true,'data'=>$rows]);
  exit;
}

// Escritura: admin key
require_admin();

if ($method === 'POST') {
  $data = json_input();

  $slug = trim($data['slug'] ?? '');
  $stage_name = trim($data['stage_name'] ?? '');
  $first_name = trim($data['first_name'] ?? '');
  $last_name = trim($data['last_name'] ?? '');
  $category = trim($data['category'] ?? '');
  $bio = trim($data['bio'] ?? '');
  $availability = trim($data['availability'] ?? 'disponible');
  $is_featured = !empty($data['is_featured']) ? 1 : 0;
  $tags_json = normalize_tags($data['tags'] ?? $data['tags_json'] ?? []);

  if ($slug==='' || $stage_name==='' || $category==='' || $bio==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $height_cm = isset($data['height_cm']) ? intval($data['height_cm']) : null;
  $city = trim($data['city'] ?? '');

  $stmt = $conn->prepare("
    INSERT INTO models (slug, stage_name, first_name, last_name, category, tags_json, bio, availability, is_featured, height_cm, city)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)
  ");
  $stmt->bind_param(
    'ssssssssiis',
    $slug, $stage_name, $first_name, $last_name, $category, $tags_json, $bio, $availability, $is_featured, $height_cm, $city
  );
  $stmt->execute();

  echo json_encode(['ok'=>true,'id'=>$stmt->insert_id]);
  exit;
}

if ($method === 'PUT') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $data = json_input();

  $slug = trim($data['slug'] ?? '');
  $stage_name = trim($data['stage_name'] ?? '');
  $first_name = trim($data['first_name'] ?? '');
  $last_name = trim($data['last_name'] ?? '');
  $category = trim($data['category'] ?? '');
  $bio = trim($data['bio'] ?? '');
  $availability = trim($data['availability'] ?? 'disponible');
  $is_featured = !empty($data['is_featured']) ? 1 : 0;
  $is_active = isset($data['is_active']) ? (int)!!$data['is_active'] : 1;
  $tags_json = normalize_tags($data['tags'] ?? $data['tags_json'] ?? []);

  if ($slug==='' || $stage_name==='' || $category==='' || $bio==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
  }

  $height_cm = isset($data['height_cm']) ? intval($data['height_cm']) : null;
  $city = trim($data['city'] ?? '');

  $stmt = $conn->prepare("
    UPDATE models
    SET slug=?, stage_name=?, first_name=?, last_name=?, category=?, tags_json=?, bio=?,
        availability=?, is_featured=?, is_active=?, height_cm=?, city=?
    WHERE id=?
  ");
  $stmt->bind_param(
    'ssssssssiiisi',
    $slug, $stage_name, $first_name, $last_name, $category, $tags_json, $bio,
    $availability, $is_featured, $is_active, $height_cm, $city, $id
  );
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}


if ($method === 'DELETE') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Missing id']); exit; }

  $stmt = $conn->prepare('DELETE FROM models WHERE id=?');
  $stmt->bind_param('i', $id);
  $stmt->execute();

  echo json_encode(['ok'=>true]);
  exit;
}

http_response_code(405);
echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
