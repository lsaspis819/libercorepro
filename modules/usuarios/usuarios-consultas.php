<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

header('Content-Type: application/json');
ob_clean();

$accion = $_POST['accion'] ?? '';
$id     = $_POST['id'] ?? 0;

try {
  if ($accion === 'crear') {
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, username, password, perfil_id, activo)
      VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
      $_POST['nombre'] ?? '',
      $_POST['email'] ?? '',
      $_POST['username'] ?? '',
      password_hash($_POST['clave'] ?? '', PASSWORD_DEFAULT),
      $_POST['perfil_id'] ?? 0,
      isset($_POST['activo']) ? 1 : 0
    ]);
    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'editar' && $id) {
    $sql = "UPDATE usuarios SET nombre = ?, email = ?, username = ?, perfil_id = ?, activo = ?";
    $params = [
      $_POST['nombre'] ?? '',
      $_POST['email'] ?? '',
      $_POST['username'] ?? '',
      $_POST['perfil_id'] ?? 0,
      isset($_POST['activo']) ? 1 : 0
    ];

    if (!empty($_POST['clave'])) {
      $sql .= ", password = ?";
      $params[] = password_hash($_POST['clave'], PASSWORD_DEFAULT);
    }

    $sql .= " WHERE id = ?";
    $params[] = $id;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode(['ok' => true]); exit;
  }

  if ($accion === 'eliminar' && $id) {
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]); exit;
  }

  echo json_encode(['error' => 'Acción inválida']); exit;

} catch (Exception $e) {
  echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
}
