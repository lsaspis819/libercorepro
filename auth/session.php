<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['usuario'])) {
  header('Location: auth/login.php');
  exit;
}

// Datos útiles de sesión
$usuario_id     = $_SESSION['usuario']['id'];
$usuario_email  = $_SESSION['usuario']['email'] ?? '';
$usuario_nombre = $_SESSION['usuario']['nombre'] ?? '';
$usuario_username = $_SESSION['usuario']['username'] ?? '';
$perfil_id      = $_SESSION['usuario']['perfil_id'] ?? 0;
?>
