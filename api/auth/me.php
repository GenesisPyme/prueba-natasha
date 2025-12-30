<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

session_start();

if (!isset($_SESSION['admin'])) {
  http_response_code(401);
  echo json_encode(['ok'=>false,'logged'=>false], JSON_UNESCAPED_UNICODE);
  exit;
}

echo json_encode(['ok'=>true,'logged'=>true,'user'=>$_SESSION['admin']], JSON_UNESCAPED_UNICODE);
