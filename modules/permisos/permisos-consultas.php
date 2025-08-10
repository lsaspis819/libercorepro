<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

header('Content-Type: application/json');
ob_clean();

$accion = $_REQUEST['accion'] ?? '';

try {
  if ($accion === 'cargar') {
    $perfil_id = $_GET['perfil_id'] ?? 0;

    $stm = $pdo->query("
      SELECT m.id AS modulo_id, m.nombre AS modulo_nombre, s.id AS submodulo_id, s.nombre AS sub_nombre,
             COALESCE(p.puede_ver, 0) AS puede_ver,
             COALESCE(p.puede_editar, 0) AS puede_editar,
             COALESCE(p.puede_eliminar, 0) AS puede_eliminar
      FROM submodulos s
      JOIN modulos m ON s.modulo_id = m.id
      LEFT JOIN permisos_submodulos p ON p.submodulo_id = s.id AND p.perfil_id = $perfil_id
      ORDER BY m.nombre, s.nombre
    ");

    $resultados = [];
    foreach ($stm as $r) {
      $resultados[$r['modulo_nombre']][] = [
        'id' => $r['submodulo_id'],
        'nombre' => $r['sub_nombre'],
        'puede_ver' => $r['puede_ver'],
        'puede_editar' => $r['puede_editar'],
        'puede_eliminar' => $r['puede_eliminar']
      ];
    }

    echo json_encode($resultados); exit;
  }

  if ($accion === 'guardar') {
    $perfil_id = $_POST['perfil_id'] ?? 0;
    $perms     = $_POST['perm'] ?? [];

    $pdo->prepare("DELETE FROM permisos_submodulos WHERE perfil_id = ?")->execute([$perfil_id]);

    $stmt = $pdo->prepare("
      INSERT INTO permisos_submodulos (perfil_id, submodulo_id, puede_ver, puede_editar, puede_eliminar)
      VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($perms as $sub_id => $ops) {
      $stmt->execute([
        $perfil_id,
        $sub_id,
        isset($ops['ver']) ? 1 : 0,
        isset($ops['editar']) ? 1 : 0,
        isset($ops['eliminar']) ? 1 : 0
      ]);
    }

    echo json_encode(['ok' => true]); exit;
  }

  echo json_encode(['error' => 'Acción inválida']); exit;

} catch (Exception $e) {
  echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
}
