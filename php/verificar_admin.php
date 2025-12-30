<?php
session_start();

function requireAdmin($role = null) {
  if (!isset($_SESSION['admin'])) {
    header("Location: /NatashaModels/view/login.html");
    exit;
  }

  if ($role && ($_SESSION['admin']['role'] ?? '') !== $role) {
    http_response_code(403);
    echo "Acceso denegado.";
    exit;
  }
}
