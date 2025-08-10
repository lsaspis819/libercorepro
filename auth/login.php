<?php
session_start();
require_once '../config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = trim($_POST['email'] ?? ''); // 📌 Puede ser email o username
  $pass    = trim($_POST['pass']  ?? '');

  if (!$usuario || !$pass) {
    $error = 'Debes ingresar usuario y contraseña';
  } else {
    // 🔎 Buscar por email o username
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE (email = ? OR username = ?) AND activo = 1");
    $stmt->execute([$usuario, $usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 🔐 Verificar clave
    if ($user && password_verify($pass, $user['password'])) {
      $_SESSION['usuario'] = [
        'id'        => $user['id'],
        'username'  => $user['username'],     // ✅ Se guarda el username
        'email'     => $user['email'],
        'perfil_id' => $user['perfil_id'],
        'nombre'    => $user['nombre']
      ];
      header('Location: ../index.php');
      exit;
    } else {
      $error = "Usuario o contraseña inválidos";
    }
  }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login ClearCodeIAGen PRO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    html, body { height:100%; margin:0; overflow:hidden; }
    .login-container { height:100%; display:flex; justify-content:center; align-items:center; }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="card shadow" style="max-width:400px; width:100%; padding:2rem;">
      <div class="text-center mb-4">
        <img src="../assets/logo.png" width="250" alt="ClearCode IA-Gen">
      </div>
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>
      <form method="POST">
        <input name="email" class="form-control mb-3" placeholder="Correo electrónico" required>
        <input name="pass" type="password" class="form-control mb-3" placeholder="Contraseña" required>
        <button type="submit" class="btn-guardar">Ingresar</button>
      </form>
    </div>
  </div>
</body>
</html>
