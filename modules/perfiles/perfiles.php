<?php
// modules/perfiles/perfiles.php

require_once 'config.php';
require_once 'auth/session.php';

// Traer perfiles para el listado
$perfiles = $pdo
  ->query("SELECT * FROM perfiles ORDER BY id DESC")
  ->fetchAll();
?>

<div class="container">

  <div class="card card-module mb-4">
    <div class="card-header card-module-header d-flex align-items-center">
      <i class="bi bi-person-badge me-2"></i>
      <h5 class="mb-0">Gestión de Perfiles</h5>
    </div>
    <div class="card-body">

      <!-- Formulario de Registro / Edición -->
      <div class="card module-form-card mb-5">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-pencil-square me-2 text-secondary"></i>
          <strong>Registrar / Editar Perfil</strong>
        </div>
        <div class="card-body">
          <form id="form-perfil" class="row g-4">

            <input type="hidden" name="id"       id="perfil-id">
            <input type="hidden" name="accion"   id="perfil-accion" value="crear">

            <div class="col-md-6">
              <input
                type="text"
                name="nombre"
                id="perfil-nombre"
                class="form-control"
                placeholder="Nombre del perfil"
                required>
            </div>

            <div class="col-md-6">
              <input
                type="text"
                name="descripcion"
                id="perfil-descripcion"
                class="form-control"
                placeholder="Descripción">
            </div>

            <div class="col-12 mt-3">
              <button type="submit" class="btn btn-guardar">Guardar</button>
              <button
                type="button"
                class="btn btn-cancelar ms-2"
                onclick="resetPerfil()">
                Cancelar
              </button>
            </div>

          </form>
        </div>
      </div>

      <!-- Listado de Perfiles -->
      <div class="card module-list-card">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-list me-2 text-secondary"></i>
          <strong>Listado de Perfiles</strong>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table
              class="table table-bordered table-striped"
              id="tabla-perfiles">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Descripción</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($perfiles as $p): ?>
                  <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= htmlspecialchars($p['descripcion']) ?></td>
                    <td>
                      <button
                        class="btn btn-md me-2"
                        onclick='editarPerfil(<?= json_encode($p, JSON_HEX_TAG) ?>)'>
                        <i class="bi-pencil me-2"></i>
                      </button>
                      <button
                        class="btn btn-sm"
                        onclick="eliminarPerfil(<?= $p['id'] ?>)">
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
document.addEventListener('DOMContentLoaded', function() {
  if (typeof $ === 'undefined') {
    console.error("jQuery no cargado");
    return;
  }

  $('#tabla-perfiles').DataTable({
    pageLength: 10,
    language: { url: 'assets/datatables/es-ES.json' }
  });

  const form     = document.getElementById('form-perfil');
  const urlActual = window.location.href;

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const datos = new FormData(form);
    if (typeof mostrarLoader === 'function') mostrarLoader();

    fetch('modules/perfiles/perfiles-consultas.php', {
      method: 'POST',
      body: datos
    })
    .then(res => res.json())
    .then(data => {
      if (data.ok) window.location.href = urlActual;
      else alert("❌ Error al guardar perfil");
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

function editarPerfil(data) {
  document.getElementById('perfil-id').value           = data.id;
  document.getElementById('perfil-nombre').value       = data.nombre;
  document.getElementById('perfil-descripcion').value  = data.descripcion;
  document.getElementById('perfil-accion').value       = 'editar';
}

function eliminarPerfil(id) {
  if (!confirm("¿Eliminar perfil?")) return;
  const datos = new FormData();
  datos.append('id', id);
  datos.append('accion', 'eliminar');
  if (typeof mostrarLoader === 'function') mostrarLoader();

  fetch('modules/perfiles/perfiles-consultas.php', {
    method: 'POST',
    body: datos
  })
  .then(res => res.json())
  .then(data => {
    if (data.ok) window.location.reload();
    else alert("❌ Error al eliminar perfil");
  })
  .catch(err => {
    console.error("⛔ Error en fetch:", err);
    alert("❌ Fallo en la conexión");
  })
  .finally(() => {
    if (typeof ocultarLoader === 'function') ocultarLoader();
  });
}

function resetPerfil() {
  const form = document.getElementById('form-perfil');
  form.reset();
  document.getElementById('perfil-id').value      = '';
  document.getElementById('perfil-accion').value  = 'crear';
}
</script>