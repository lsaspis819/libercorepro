<?php
// modules/modulos/modulos.php

require_once 'config.php';
require_once 'auth/session.php';

// Traer módulos para el listado
$modulos = $pdo
  ->query("SELECT * FROM modulos ORDER BY id DESC")
  ->fetchAll();
?>

<div class="container">

  <!-- Card principal -->
  <div class="card card-module mb-4">
    <div class="card-header card-module-header d-flex align-items-center">
      <i class="bi bi-box me-2"></i>
      <h5 class="mb-0">Gestión de Módulos</h5>
    </div>
    <div class="card-body">

      <!-- 1) Card del formulario -->
      <div class="card module-form-card mb-5">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-pencil-square me-2 text-secondary"></i>
          <strong>Registrar / Editar Módulo</strong>
        </div>
        <div class="card-body">
          <form id="form-modulo" class="row g-4">
            <input type="hidden" name="id" id="mod-id">
            <input type="hidden" name="accion" value="crear" id="mod-accion">

            <div class="col-md-6">
              <input
                type="text"
                name="nombre"
                id="mod-nombre"
                class="form-control"
                placeholder="Nombre del módulo"
                required>
            </div>
            <div class="col-md-6">
              <input
                type="text"
                name="descripcion"
                id="mod-descripcion"
                class="form-control"
                placeholder="Descripción">
            </div>
            <div class="col-md-6">
              <div class="input-group ">
                <button
                  type="button"
                  class="btn btn-outline-secondary mb-2"
                  data-bs-toggle="modal"
                  data-bs-target="#iconoModal">
                  🎨
                </button>
                <input
                  type="text"
                  name="icono"
                  id="mod-icono"
                  class="form-control mb-2"
                  placeholder="Clase de ícono">
              </div>
            </div>
            <div class="col-md-6">
              <input
                type="text"
                name="url_base"
                id="mod-url"
                class="form-control"
                placeholder="URL base del módulo">
            </div>
            <div class="col-md-6">
              <label for="mod-ubicacion" class="form-label mb-1">
                Ubicación en el sistema
              </label>
              <select
                name="ubicacion"
                id="mod-ubicacion"
                class="form-select"
                required>
                <option value="1">Superior</option>
                <option value="0">Lateral</option>
              </select>
            </div>
            <div class="col-md-6 d-flex align-items-center">
              <div class="form-check form-switch">
                <input
                  class="form-check-input"
                  type="checkbox"
                  name="activo"
                  id="mod-activo"
                  checked>
                <label class="form-check-label" for="mod-activo">
                  Activo
                </label>
              </div>
            </div>

            <div class="col-12 mt-3">
              <button type="submit" class="btn btn-guardar">Guardar</button>
              <button
                type="button"
                class="btn btn-cancelar ms-2"
                onclick="resetModulo()">
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- 2) Card del listado -->
      <div class="card module-list-card">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-list me-2 text-secondary"></i>
          <strong>Listado de Módulos</strong>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table
              class="table table-bordered table-striped"
              id="tabla-modulos">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Descripción</th>
                  <th>URL</th>
                  <th>Ubicación</th>
                  <th>Activo</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($modulos as $m): ?>
                  <tr>
                    <td><?= $m['id'] ?></td>
                    <td>
                      <i class="<?= htmlspecialchars($m['icono']) ?>"></i>
                      <?= htmlspecialchars($m['nombre']) ?>
                    </td>
                    <td><?= htmlspecialchars($m['descripcion']) ?></td>
                    <td><?= htmlspecialchars($m['url_base']) ?></td>
                    <td>
                      <?= $m['ubicacion'] ? 'Superior' : 'Lateral' ?>
                    </td>
                    <td>
                      <i class="<?= $m['activo']
                        ? 'bi-check-circle'
                        : 'bi-x-circle' ?>"></i>
                    </td>
                    <td>
                      <button
                        class="btn btn-md me-2"
                        onclick='editarModulo(<?= json_encode($m, JSON_HEX_TAG) ?>)'>
                        <i class="bi-pencil me-2"></i>
                      </button>
                      <button
                        class="btn btn-sm"
                        onclick='eliminarModulo(<?= $m['id'] ?>)'>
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

<!-- Modal para elegir ícono -->
<div class="modal fade" id="iconoModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content modal-card">
      <div class="modal-header">
        <h5 class="modal-title">Seleccionar ícono</h5>
        <button
          type="button"
          class="btn-close btn-close-white"
          data-bs-dismiss="modal"
          aria-label="Cerrar">
        </button>
      </div>
      <div class="modal-body">
        <input
          type="text"
          id="buscador-iconos"
          class="form-control mb-3"
          placeholder="🔍 Filtrar íconos...">
        <div class="row" id="iconos-lista"></div>
      </div>
      <div class="modal-footer">
        <button
          type="button"
          class="btn btn-cancelar"
          data-bs-dismiss="modal">
          Cancelar
        </button>
        </div>
    </div>
  </div>
</div>
<script src="assets/js/select_iconos.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof $ === 'undefined') {
    console.error("jQuery no cargado");
    return;
  }

  $('#tabla-modulos').DataTable({
    pageLength: 10,
    language: { url: 'assets/datatables/es-ES.json' }
  });

  const form = document.getElementById('form-modulo');
  const urlActual = window.location.href;

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const datos = new FormData(form);
    if (typeof mostrarLoader === 'function') mostrarLoader();

    fetch('modules/modulos/modulos-consulta.php', {
      method: 'POST',
      body: datos
    })
    .then(res => res.json())
    .then(data => {
      if (data.ok) window.location.href = urlActual;
      else alert("❌ Error al guardar módulo");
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
function editarModulo(data) {
  document.getElementById('mod-id').value       = data.id;
  document.getElementById('mod-nombre').value   = data.nombre;
  document.getElementById('mod-descripcion').value = data.descripcion;
  document.getElementById('mod-icono').value    = data.icono;
  document.getElementById('mod-url').value      = data.url_base;
  document.getElementById('mod-ubicacion').value = data.ubicacion ?? 1;
  document.getElementById('mod-activo').checked = data.activo == 1;
  document.getElementById('mod-accion').value   = 'editar';
}

function eliminarModulo(id) {
  if (!confirm("¿Eliminar módulo?")) return;
  const datos = new FormData();
  datos.append('id', id);
  datos.append('accion', 'eliminar');
  if (typeof mostrarLoader === 'function') mostrarLoader();

  fetch('modules/modulos/modulos-consulta.php', {
    method: 'POST',
    body: datos
  })
  .then(res => res.json())
  .then(data => {
    if (data.ok) window.location.reload();
    else alert("❌ Error al eliminar módulo");
  })
  .catch(err => {
    console.error("⛔ Error en fetch:", err);
    alert("❌ Fallo en la conexión");
  })
  .finally(() => {
    if (typeof ocultarLoader === 'function') ocultarLoader();
  });
}

function resetModulo() {
  const form = document.getElementById('form-modulo');
  form.reset();
  document.getElementById('mod-id').value      = '';
  document.getElementById('mod-accion').value  = 'crear';
}
</script>