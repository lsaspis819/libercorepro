<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_perfil'])) {
  $nombre = $_POST['nombre'] ?? '';
  $desc   = $_POST['descripcion'] ?? '';
  $stmt = $pdo->prepare("INSERT INTO perfiles (nombre, descripcion) VALUES (?, ?)");
  $stmt->execute([$nombre, $desc]);
  $mensaje = "✅ Perfil creado exitosamente";
}

$perfiles = $pdo->query("SELECT * FROM perfiles ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perfiles del Sistema</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3><i class="bi bi-person-badge"></i> Perfiles de Usuario</h3>

<?php if (isset($mensaje)): ?>
  <div class="alert alert-success"><?= $mensaje ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
  <input type="hidden" name="crear_perfil" value="1">
  <div class="col-md-4">
    <input name="nombre" class="form-control" placeholder="Nombre del perfil" required>
  </div>
  <div class="col-md-6">
    <input name="descripcion" class="form-control" placeholder="Descripción técnica">
  </div>
  <div class="col-md-2">
    <button type="submit" class="btn btn-primary w-100">Crear</button>
  </div>
</form>

<table class="table table-bordered">
  <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th></tr></thead>
  <tbody>
    <?php foreach ($perfiles as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['nombre'] ?></td>
        <td><?= $p['descripcion'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</body>
</html>
