<?php
// modules/submodulos/submodulos.php

require_once 'config.php';
require_once 'auth/session.php';

// Permisos de edición y eliminación
$id_submodulo   = 8; // ID real del submódulo "Gestión de Submódulos"
$perfil_id      = $_SESSION['usuario']['perfil_id'] ?? 0;
$stmt           = $pdo->prepare("
  SELECT puede_editar, puede_eliminar 
  FROM permisos_submodulos 
  WHERE perfil_id = ? AND submodulo_id = ?
");
$stmt->execute([$perfil_id, $id_submodulo]);
$permiso        = $stmt->fetch(PDO::FETCH_ASSOC);
$puede_editar   = $permiso['puede_editar']   ?? 0;
$puede_eliminar = $permiso['puede_eliminar'] ?? 0;

// Datos para el formulario y la tabla
$modulos    = $pdo->query("SELECT id, nombre FROM modulos ORDER BY nombre")->fetchAll();
$submodulos = $pdo->query("
  SELECT 
    s.*, 
    m.nombre AS modulo_nombre 
  FROM submodulos s
  JOIN modulos m ON s.modulo_id = m.id
  ORDER BY s.id DESC
")->fetchAll();
?>

<div class="container">

  <div class="card card-module mb-4">
    <div class="card-header card-module-header d-flex align-items-center">
      <i class="bi bi-boxes me-2"></i>
      <h5 class="mb-0">Gestión de Submódulos</h5>
    </div>
    <div class="card-body">

      <?php if ($puede_editar): ?>
      <div class="card module-form-card mb-5">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-pencil-square me-2 text-secondary"></i>
          <strong>Registrar / Editar Submódulo</strong>
        </div>
        <div class="card-body">
          <form id="form-submodulo" class="row g-4">
            <input type="hidden" name="id"       id="sub-id">
            <input type="hidden" name="accion"   id="sub-accion" value="crear">

            <div class="col-md-6">
              <select
                name="modulo_id"
                id="sub-modulo"
                class="form-select"
                required>
                <option value="">-- Módulo padre --</option>
                <?php foreach ($modulos as $m): ?>
                  <option value="<?= $m['id'] ?>">
                    <?= htmlspecialchars($m['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <input
                type="text"
                name="nombre"
                id="sub-nombre"
                class="form-control"
                placeholder="Nombre del submódulo"
                required>
            </div>

            <div class="col-md-6">
              <input
                type="text"
                name="descripcion"
                id="sub-descripcion"
                class="form-control"
                placeholder="Descripción">
            </div>

            <div class="col-md-6">
              <div class="input-group">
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
                name="url"
                id="sub-url"
                class="form-control"
                placeholder="URL del submódulo">
            </div>

            <div class="col-md-6 d-flex align-items-center">
              <div class="form-check form-switch">
                <input
                  class="form-check-input"
                  type="checkbox"
                  name="activo"
                  id="sub-activo"
                  checked>
                <label
                  class="form-check-label"
                  for="sub-activo">
                  Activo
                </label>
              </div>
            </div>

            <div class="col-12 mt-3">
              <button type="submit" class="btn btn-guardar">Guardar</button>
              <button
                type="button"
                class="btn btn-cancelar ms-2"
                onclick="resetSubmodulo()">
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <div class="card module-list-card">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-list me-2 text-secondary"></i>
          <strong>Listado de Submódulos</strong>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table
              class="table table-bordered table-striped"
              id="tabla-submodulos">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Módulo</th>
                  <th>Nombre</th>
                  <th>URL</th>
                  <th>Activo</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($submodulos as $s): ?>
                  <?php
                    $btns = '';
                    if ($puede_editar)   $btns .= "<button class='btn btn-md me-2' onclick='editarSubmodulo(" . json_encode($s, JSON_HEX_TAG) . ")'><i class='bi-pencil me-2'></i></button>";
                    if ($puede_eliminar) $btns .= "<button class='btn btn-sm'        onclick='eliminarSubmodulo({$s['id']})'><i class='bi-x-circle me-2'></i></button>";
                  ?>
                  <tr>
                    <td><?= $s['id'] ?></td>
                    <td>
                      <i class="<?= htmlspecialchars($s['icono']) ?>"></i>
                      <?= htmlspecialchars($s['modulo_nombre']) ?>
                    </td>
                    <td><?= htmlspecialchars($s['nombre']) ?></td>
                    <td><?= htmlspecialchars($s['url']) ?></td>
                    <td>
                      <i class="<?= $s['activo'] ? 'bi-check-circle' : 'bi-x-circle' ?>"></i>
                    </td>
                    <td><?= $btns ?></td>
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

  $('#tabla-submodulos').DataTable({
    pageLength: 10,
    language: { url: 'assets/datatables/es-ES.json' }
  });

  const form     = document.getElementById('form-submodulo');
  const urlActual = window.location.href;

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const datos = new FormData(form);
    if (typeof mostrarLoader === 'function') mostrarLoader();

    fetch('modules/submodulos/submodulos-consultas.php', {
      method: 'POST',
      body: datos
    })
    .then(res => res.json())
    .then(data => {
      if (data.ok) window.location.href = urlActual;
      else alert("❌ Error al guardar submódulo");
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

function editarSubmodulo(data) {
  document.getElementById('sub-id').value       = data.id;
  document.getElementById('sub-modulo').value   = data.modulo_id;
  document.getElementById('sub-nombre').value   = data.nombre;
  document.getElementById('sub-descripcion').value = data.descripcion;
  document.getElementById('mod-icono').value    = data.icono;
  document.getElementById('sub-url').value      = data.url;
  document.getElementById('sub-activo').checked = data.activo == 1;
  document.getElementById('sub-accion').value   = 'editar';
}

function eliminarSubmodulo(id) {
  if (!confirm("¿Eliminar submódulo?")) return;
  const datos = new FormData();
  datos.append('id', id);
  datos.append('accion', 'eliminar');
  if (typeof mostrarLoader === 'function') mostrarLoader();

  fetch('modules/submodulos/submodulos-consultas.php', {
    method: 'POST',
    body: datos
  })
  .then(res => res.json())
  .then(data => {
    if (data.ok) window.location.reload();
    else alert("❌ Error al eliminar submódulo");
  })
  .catch(err => {
    console.error("⛔ Error en fetch:", err);
    alert("❌ Fallo en la conexión");
  })
  .finally(() => {
    if (typeof ocultarLoader === 'function') ocultarLoader();
  });
}

function resetSubmodulo() {
  const form = document.getElementById('form-submodulo');
  form.reset();
  document.getElementById('sub-id').value      = '';
  document.getElementById('sub-accion').value  = 'crear';
}
</script>
