<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $_POST['nombre'] ?? '';
  $desc   = $_POST['descripcion'] ?? '';
  $icono  = $_POST['icono'] ?? '';
  $url    = $_POST['url_base'] ?? '';
  $stmt = $pdo->prepare("INSERT INTO modulos (nombre, descripcion, icono, url_base) VALUES (?, ?, ?, ?)");
  $stmt->execute([$nombre, $desc, $icono, $url]);
  $mensaje = "✅ Módulo creado exitosamente";
}

$modulos = $pdo->query("SELECT * FROM modulos ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Módulos del Sistema</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3><i class="bi bi-box"></i> Registrar Módulo</h3>

<?php if (isset($mensaje)): ?>
  <div class="alert alert-success"><?= $mensaje ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
  <div class="col-md-3">
    <input name="nombre" class="form-control" placeholder="Nombre del módulo" required>
  </div>
  <div class="col-md-4">
    <input name="descripcion" class="form-control" placeholder="Descripción">
  </div>
  <div class="col-md-3">
    <input name="icono" class="form-control" placeholder="Bootstrap icon (ej. bi-chat-dots)">
  </div>
  <div class="col-md-2">
    <input name="url_base" class="form-control" placeholder="/modules/...">
  </div>
  <div class="col-md-2">
    <button type="submit" class="btn btn-primary w-100">Agregar</button>
  </div>
</form>

<table class="table table-bordered">
  <thead><tr><th>ID</th><th>Nombre</th><th>Icono</th><th>URL</th></tr></thead>
  <tbody>
    <?php foreach ($modulos as $m): ?>
      <tr>
        <td><?= $m['id'] ?></td>
        <td><?= $m['nombre'] ?></td>
        <td><i class="bi <?= $m['icono'] ?>"></i> <?= $m['icono'] ?></td>
        <td><?= $m['url_base'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</body>
</html>
