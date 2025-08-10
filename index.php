<?php
// /var/www/html/controlstockadmin-v1.0/index.php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth/session.php';

$usuario = $_SESSION['usuario'] ?? null;
if (!$usuario) {
  header('Location: auth/login.php');
  exit;
}

$modulo = $_GET['mod'] ?? null;

// Carga el layout principal
require_once __DIR__ . '/layout/layout.php';
