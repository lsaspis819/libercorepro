<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

$perfiles  = $pdo->query("SELECT * FROM perfiles ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$submodulos = $pdo->query("SELECT s.id, s.nombre, m.nombre AS modulo 
                           FROM submodulos s JOIN modulos m ON s.modulo_id = m.id 
                           ORDER BY m.nombre, s.nombre")->fetchAll(PDO::FETCH_ASSOC);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $perfil_id = (int)$_POST['perfil_id'] ?? 0;

  // Eliminar permisos anteriores
  $pdo->prepare("DELETE FROM permisos_submodulos WHERE perfil_id = ?")->execute([$perfil_id]);

  // Agregar nuevos
  foreach ($_POST['permiso'] as $sub_id => $acciones) {
    $ver    = isset($acciones['ver'])    ? 1 : 0;
    $editar = isset($acciones['editar']) ? 1 : 0;
    $ejecutar = isset($acciones['ejecutar']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO permisos_submodulos 
      (perfil_id, submodulo_id, puede_ver, puede_editar, puede_ejecutar) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$perfil_id, $sub_id, $ver, $editar, $ejecutar]);
  }

  $mensaje = "✅ Permisos asignados correctamente";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asignación de Permisos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3><i class="bi bi-shield-lock"></i> Asignar Permisos por Perfil</h3>

<?php if (isset($mensaje)): ?>
  <div class="alert alert-success"><?= $mensaje ?></div>
<?php endif; ?>

<form method="POST">
  <div class="mb-3">
    <label>Perfil:</label>
    <select name="perfil_id" class="form-select" required>
      <?php foreach ($perfiles as $p): ?>
        <option value="<?= $p['id'] ?>"><?= $p['nombre'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <table class="table table-bordered">
    <thead><tr><th>Submódulo</th><th>Ver</th><th>Editar</th><th>Ejecutar</th></tr></thead>
    <tbody>
      <?php foreach ($submodulos as $s): ?>
        <tr>
          <td><?= $s['modulo'] ?> / <?= $s['nombre'] ?></td>
          <td><input type="checkbox" name="permiso[<?= $s['id'] ?>][ver]"></td>
          <td><input type="checkbox" name="permiso[<?= $s['id'] ?>][editar]"></td>
          <td><input type="checkbox" name="permiso[<?= $s['id'] ?>][ejecutar]"></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <button type="submit" class="btn btn-primary">Guardar Permisos</button>
</form>

</body>
</html>
