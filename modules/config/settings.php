<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

// Cargar perfiles existentes
$perfiles = $pdo->query("SELECT * FROM perfiles")->fetchAll(PDO::FETCH_ASSOC);

// Procesar formulario de nuevo usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_usuario'])) {
  $nombre = $_POST['nombre'] ?? '';
  $email  = $_POST['email'] ?? '';
  $pass   = password_hash($_POST['pass'] ?? '', PASSWORD_DEFAULT);
  $perfil = (int)($_POST['perfil_id'] ?? 0);

  $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, perfil_id) VALUES (?, ?, ?, ?)");
  $stmt->execute([$nombre, $email, $pass, $perfil]);
  $mensaje = "✅ Usuario creado exitosamente";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Configuración del Sistema</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3><i class="bi bi-person-plus"></i> Crear Usuario</h3>

<?php if (isset($mensaje)): ?>
  <div class="alert alert-success"><?= $mensaje ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
  <input type="hidden" name="crear_usuario" value="1">
  <div class="col-md-4">
    <input name="nombre" class="form-control" placeholder="Nombre completo" required>
  </div>
  <div class="col-md-4">
    <input name="email" class="form-control" type="email" placeholder="Correo" required>
  </div>
  <div class="col-md-4">
    <input name="pass" class="form-control" type="password" placeholder="Contraseña" required>
  </div>
  <div class="col-md-3">
    <select name="perfil_id" class="form-select">
      <?php foreach ($perfiles as $p): ?>
        <option value="<?= $p['id'] ?>"><?= $p['nombre'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <button type="submit" class="btn btn-primary w-100">Crear</button>
  </div>
</form>

<!-- Luego se agregará la edición de perfiles y permisos aquí -->
<!-- Y quizás una visualización rápida de usuarios existentes -->

</body>
</html>
