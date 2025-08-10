<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

header('Content-Type: application/json');
ob_clean();

$accion = $_POST['accion'] ?? '';
$id = $_POST['id'] ?? 0;

try {
  if ($accion === 'crear') {
    $stmt = $pdo->prepare("INSERT INTO perfiles (nombre, descripcion) VALUES (?, ?)");
    $stmt->execute([
      $_POST['nombre'] ?? '',
      $_POST['descripcion'] ?? ''
    ]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'editar' && $id) {
    $stmt = $pdo->prepare("UPDATE perfiles SET nombre = ?, descripcion = ? WHERE id = ?");
    $stmt->execute([
      $_POST['nombre'] ?? '',
      $_POST['descripcion'] ?? '',
      $id
    ]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'eliminar' && $id) {
    $stmt = $pdo->prepare("DELETE FROM perfiles WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]); exit;
  }

  echo json_encode(['error' => 'Acción inválida']); exit;

} catch (Exception $e) {
  echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
}
