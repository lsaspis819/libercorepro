<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

header('Content-Type: application/json');
ob_clean();

$accion = $_POST['accion'] ?? '';
$id = $_POST['id'] ?? 0;

try {
  $nombre     = $_POST['nombre'] ?? '';
  $descripcion= $_POST['descripcion'] ?? '';
  $icono      = $_POST['icono'] ?? '';
  $url_base   = $_POST['url_base'] ?? '';
  $activo     = isset($_POST['activo']) ? 1 : 0;
  $ubicacion  = $_POST['ubicacion'] ?? 1;

  if ($accion === 'crear') {
    $stmt = $pdo->prepare("INSERT INTO modulos (nombre, descripcion, icono, url_base, activo, ubicacion, orden)
      VALUES (?, ?, ?, ?, ?, ?, 0)");
    $stmt->execute([$nombre, $descripcion, $icono, $url_base, $activo, $ubicacion]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'editar' && $id) {
    $stmt = $pdo->prepare("UPDATE modulos SET nombre = ?, descripcion = ?, icono = ?, url_base = ?, activo = ?, ubicacion = ? WHERE id = ?");
    $stmt->execute([$nombre, $descripcion, $icono, $url_base, $activo, $ubicacion, $id]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'eliminar' && $id) {
    $stmt = $pdo->prepare("DELETE FROM modulos WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'cambiar_orden' && $id) {
    $nuevoOrden = intval($_POST['orden']);
    $stmt = $pdo->prepare("SELECT orden FROM modulos WHERE id = ?");
    $stmt->execute([$id]);
    $actualOrden = $stmt->fetchColumn();

    if ($nuevoOrden !== $actualOrden) {
      if ($nuevoOrden != 0) {
        // Módulo que tiene esa posición
        $stmt = $pdo->prepare("UPDATE modulos SET orden = ? WHERE orden = ?");
        $stmt->execute([$actualOrden, $nuevoOrden]);
      }

      // Actualizar este módulo con el nuevo orden
      $stmt = $pdo->prepare("UPDATE modulos SET orden = ? WHERE id = ?");
      $stmt->execute([$nuevoOrden, $id]);
    }

    echo json_encode(['ok' => true]); exit;
  }

  echo json_encode(['error' => 'Acción inválida']);
} catch (Exception $e) {
  echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
}
