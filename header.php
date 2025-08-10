<?php
if (!headers_sent()) ob_start();
require_once 'config.php';
require_once 'auth/session.php';

$perfil_id     = $_SESSION['usuario']['perfil_id'];
$usuario_email = $_SESSION['usuario']['email'];
$usuario_nombre = $_SESSION['usuario']['nombre'] ?? 'Usuario';

$sql = "
  SELECT 
    m.nombre AS modulo_nombre,
    m.icono   AS modulo_icono,
    s.nombre  AS submodulo_nombre,
    s.icono   AS submodulo_icono,
    s.url
  FROM submodulos s
  JOIN modulos m             ON s.modulo_id = m.id
  JOIN permisos_submodulos p ON p.submodulo_id = s.id
  WHERE p.perfil_id = ? AND p.puede_ver = 1 AND m.ubicacion = 1 and m.activo=1 and s.activo=1
  ORDER BY m.id, s.nombre
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$perfil_id]);
$menu = $stmt->fetchAll(PDO::FETCH_ASSOC);

$organizado = [];
foreach ($menu as $item) {
  $organizado[$item['modulo_nombre']]['icono'] = $item['modulo_icono'];
  $organizado[$item['modulo_nombre']]['items'][] = $item;
}

include 'menu_superior.php';
