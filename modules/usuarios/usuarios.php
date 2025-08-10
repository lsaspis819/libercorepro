<?php
// modules/usuarios/usuarios.php

require_once 'config.php';
require_once 'auth/session.php';

// Traer perfiles para el select
$perfiles = $pdo
  ->query("SELECT id, nombre FROM perfiles ORDER BY nombre")
  ->fetchAll();

// Traer usuarios para el listado
$usuarios = $pdo
  ->query("
    SELECT u.*, p.nombre AS perfil_nombre
    FROM usuarios u
    LEFT JOIN perfiles p ON u.perfil_id = p.id
    ORDER BY u.id DESC
  ")
  ->fetchAll();
?>

<div class="container">

  <!-- Card principal -->
  <div class="card card-module mb-4">
    <div class="card-header card-module-header d-flex align-items-center">
      <i class="bi bi-person-circle me-2"></i>
      <h5 class="mb-0">Gestión de Usuarios</h5>
    </div>
    <div class="card-body">

      <!-- 1) Card del formulario -->
      <div class="card user-form-card mb-5">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-person-plus me-2 text-secondary"></i>
          <strong>Registrar / Editar Usuario</strong>
        </div>
        <div class="card-body">
          <form id="form-usuario" class="row g-4">
            <input type="hidden" name="id" id="usuario-id">
            <input type="hidden" name="accion" value="crear" id="usuario-accion">

            <div class="col-md-6">
              <input type="text" name="username" id="usuario-username"
                     class="form-control" placeholder="Nombre de usuario" required>
            </div>
            <div class="col-md-6">
              <input type="email" name="email" id="usuario-email"
                     class="form-control" placeholder="Correo electrónico" required>
            </div>
            <div class="col-md-6">
              <input type="text" name="nombre" id="usuario-nombre"
                     class="form-control" placeholder="Nombre completo">
            </div>
            <div class="col-md-6">
              <input type="password" name="clave" id="usuario-clave"
                     class="form-control" placeholder="Contraseña">
            </div>
            <div class="col-md-6">
              <select name="perfil_id" id="usuario-perfil"
                      class="form-select" required>
                <option value="">-- Seleccionar perfil --</option>
                <?php foreach ($perfiles as $p): ?>
                  <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 d-flex align-items-center">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="activo"
                       id="usuario-activo" checked>
                <label class="form-check-label" for="usuario-activo">
                  Activo
                </label>
              </div>
            </div>

            <div class="col-12 mt-3">
              <button type="submit" class="btn btn-guardar">Guardar</button>
              <button type="button" class="btn btn-cancelar ms-2"
                      onclick="resetUsuario()">Cancelar</button>
            </div>
          </form>
        </div>
      </div>

      <!-- 2) Card del listado -->
      <div class="card user-list-card">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-people me-2 text-secondary"></i>
          <strong>Listado de Usuarios</strong>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="tabla-usuarios">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Nombre</th>
                  <th>Perfil</th>
                  <th>Activo</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($usuarios as $u): ?>
                  <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['perfil_nombre']) ?></td>
                    <td>
                      <i class="<?= ($u['activo'] ? 'bi-check-circle' : 'bi-x-circle'); ?>"></i>
                    </td>
                    <td>
                      <button class="btn btn-md me-2"
                              onclick='editarUsuario(<?= json_encode($u, JSON_HEX_TAG) ?>)'>
                        <i class="bi-pencil me-2"></i>
                      </button>
                      <button class="btn btn-sm me-2"
                              onclick='eliminarUsuario(<?= $u['id'] ?>)'>
                        <i class="bi-x-circle me-2"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>

</div>

<script>
// Inicialización y listeners
document.addEventListener('DOMContentLoaded', function() {
  if (typeof $ === 'undefined') {
    console.error("jQuery no cargado");
    return;
  }

  $('#tabla-usuarios').DataTable({
    pageLength: 10,
    language: { url: 'assets/datatables/es-ES.json' }
  });

  const form = document.getElementById('form-usuario');
  const urlActual = window.location.href;

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const datos = new FormData(form);

    if (typeof mostrarLoader === 'function') mostrarLoader();

    fetch('modules/usuarios/usuarios-consultas.php', {
      method: 'POST',
      body: datos
    })
    .then(res => res.json())
    .then(data => {
      if (data.ok) {
        window.location.href = urlActual;
      } else {
        alert("❌ Error al guardar");
      }
    })
    .catch(err => {
      console.error("⛔ Error en fetch:", err);
      alert("❌ Fallo en la conexión");
    })
    .finally(() => {
      if (typeof ocultarLoader === 'function') ocultarLoader();
    });
  });
});

// Exponer funciones en el scope global
window.editarUsuario = function(data) {
  document.getElementById('usuario-id').value         = data.id;
  document.getElementById('usuario-username').value   = data.username;
  document.getElementById('usuario-email').value      = data.email;
  document.getElementById('usuario-nombre').value     = data.nombre;
  document.getElementById('usuario-perfil').value     = data.perfil_id;
  document.getElementById('usuario-activo').checked   = data.activo == 1;
  document.getElementById('usuario-clave').value      = '';
  document.getElementById('usuario-accion').value     = 'editar';
};

window.eliminarUsuario = function(id) {
  if (!confirm("¿Eliminar usuario?")) return;

  const datos = new FormData();
  datos.append('id', id);
  datos.append('accion', 'eliminar');

  if (typeof mostrarLoader === 'function') mostrarLoader();

  fetch('modules/usuarios/usuarios-consultas.php', {
    method: 'POST',
    body: datos
  })
  .then(res => res.json())
  .then(data => {
    if (data.ok) {
      window.location.reload();
    } else {
      alert("❌ Error al eliminar");
    }
  })
  .catch(err => {
    console.error("⛔ Error:", err);
    alert("❌ Fallo en la conexión");
  })
  .finally(() => {
    if (typeof ocultarLoader === 'function') ocultarLoader();
  });
};

window.resetUsuario = function() {
  const form = document.getElementById('form-usuario');
  form.reset();
  document.getElementById('usuario-id').value      = '';
  document.getElementById('usuario-accion').value  = 'crear';
};
</script>       