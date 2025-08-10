<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

$modulos = $pdo->query("SELECT * FROM modulos ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $mod_id = (int)$_POST['modulo_id'] ?? 0;
  $nombre = $_POST['nombre'] ?? '';
  $desc   = $_POST['descripcion'] ?? '';
  $icono  = $_POST['icono'] ?? '';
  $url    = $_POST['url'] ?? '';

  $stmt = $pdo->prepare("INSERT INTO submodulos (modulo_id, nombre, descripcion, icono, url) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$mod_id, $nombre, $desc, $icono, $url]);
  $mensaje = "✅ Submódulo creado exitosamente";
}

$subs = $pdo->query("SELECT s.*, m.nombre AS modulo FROM submodulos s 
                     JOIN modulos m ON s.modulo_id = m.id ORDER BY s.id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Submódulos del Sistema</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3><i class="bi bi-node-plus"></i> Registrar Submódulo</h3>

<?php if (isset($mensaje)): ?>
  <div class="alert alert-success"><?= $mensaje ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
  <div class="col-md-3">
    <select name="modulo_id" class="form-select">
      <?php foreach ($modulos as $m): ?>
        <option value="<?= $m['id'] ?>"><?= $m['nombre'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <input name="nombre" class="form-control" placeholder="Nombre del submódulo" required>
  </div>
  <div class="col-md-3">
    <input name="icono" class="form-control" placeholder="Icono Bootstrap (ej. bi-pencil)">
  </div>
  <div class="col-md-3">
    <input name="url" class="form-control" placeholder="/modules/...">
  </div>
  <div class="col-md-12">
    <input name="descripcion" class="form-control" placeholder="Descripción breve">
  </div>
  <div class="col-md-2">
    <button type="submit" class="btn btn-primary w-100">Agregar</button>
  </div>
</form>

<table class="table table-bordered">
  <thead>
    <tr><th>ID</th><th>Módulo</th><th>Submódulo</th><th>Descripción</th><th>URL</th></tr>
  </thead>
  <tbody>
    <?php foreach ($subs as $s): ?>
      <tr>
        <td><?= $s['id'] ?></td>
        <td><?= $s['modulo'] ?></td>
        <td><i class="bi <?= $s['icono'] ?>"></i> <?= $s['nombre'] ?></td>
        <td><?= $s['descripcion'] ?></td>
        <td><?= $s['url'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

</body>
</html>
