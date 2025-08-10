<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

header('Content-Type: application/json');
ob_clean();

$accion = $_POST['accion'] ?? '';
$id = $_POST['id'] ?? 0;

try {
  if ($accion === 'crear') {
    $stmt = $pdo->prepare("INSERT INTO submodulos (modulo_id, nombre, descripcion, icono, url, activo)
      VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
      $_POST['modulo_id'] ?? 0,
      $_POST['nombre'] ?? '',
      $_POST['descripcion'] ?? '',
      $_POST['icono'] ?? '',
      $_POST['url'] ?? '',
      isset($_POST['activo']) ? 1 : 0
    ]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'editar' && $id) {
    $stmt = $pdo->prepare("UPDATE submodulos SET modulo_id = ?, nombre = ?, descripcion = ?, icono = ?, url = ?, activo = ? WHERE id = ?");
    $stmt->execute([
      $_POST['modulo_id'] ?? 0,
      $_POST['nombre'] ?? '',
      $_POST['descripcion'] ?? '',
      $_POST['icono'] ?? '',
      $_POST['url'] ?? '',
      isset($_POST['activo']) ? 1 : 0,
      $id
    ]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'eliminar' && $id) {
    $stmt = $pdo->prepare("DELETE FROM submodulos WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]); exit;
  }

  echo json_encode(['error' => 'Acción inválida']); exit;

} catch (Exception $e) {
  echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
}
