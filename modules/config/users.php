<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';

$stmt = $pdo->query("SELECT u.id, u.nombre, u.email, p.nombre AS perfil FROM usuarios u JOIN perfiles p ON u.perfil_id = p.id");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
  <h3><i class="bi bi-people"></i> Gestión de Usuarios</h3>
  <table class="table table-striped">
    <thead><tr><th>Nombre</th><th>Email</th><th>Perfil</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= $u['nombre'] ?></td>
          <td><?= $u['email'] ?></td>
          <td><?= $u['perfil'] ?></td>
          <td>
            <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
            <a href="delete.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="../../assets/js/loader-global.js" defer></script>
