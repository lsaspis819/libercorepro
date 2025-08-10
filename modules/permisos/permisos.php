<?php
// modules/permisos/permisos.php

require_once 'config.php';
require_once 'auth/session.php';

// Traer perfiles y submódulos agrupados por módulo
$perfiles = $pdo
  ->query("SELECT id, nombre FROM perfiles ORDER BY nombre")
  ->fetchAll();

$modulos = $pdo
  ->query("
    SELECT m.nombre AS modulo_nombre, s.*
    FROM submodulos s
    JOIN modulos m ON s.modulo_id = m.id
    ORDER BY m.nombre, s.nombre
  ")
  ->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_ASSOC);
?>

<style>
.perm-line {
  display: flex;
  align-items: center;
  margin-bottom: 0.75rem;
}
.perm-nombre {
  min-width: 280px;
  font-weight: 600;
}
.perm-check {
  margin-left: 1rem;
}
</style>

<div class="container">

  <div class="card card-module mb-4">
    <div class="card-header card-module-header d-flex align-items-center">
      <i class="bi bi-sliders me-2"></i>
      <h5 class="mb-0">Asignación de Permisos</h5>
    </div>
    <div class="card-body">

      <div class="card module-form-card">
        <div class="card-header bg-light d-flex align-items-center">
          <i class="bi bi-pencil-square me-2 text-secondary"></i>
          <strong>Asignar Permisos</strong>
        </div>
        <div class="card-body">
          <form id="form-permisos" class="row g-4">

            <div class="col-md-6">
              <select
                name="perfil_id"
                id="perm-perfil"
                class="form-select"
                required>
                <option value="">-- Seleccionar perfil --</option>
                <?php foreach ($perfiles as $p): ?>
                  <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <div id="perm-zona"></div>
            </div>

            <div class="col-12 d-flex justify-content-end">
              <button type="submit" class="btn btn-guardar">Guardar permisos</button>
              <button
                type="button"
                class="btn btn-cancelar ms-2"
                onclick="resetPermisos()">
                Cancelar
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  const perfilSelect = document.getElementById('perm-perfil');
  const permisoZona  = document.getElementById('perm-zona');
  const formPermisos = document.getElementById('form-permisos');
  const urlActual    = window.location.href;

  perfilSelect.addEventListener('change', () => {
  const perfilId = perfilSelect.value;
  if (!perfilId) {
    permisoZona.innerHTML = '';
    return;
  }
  if (typeof mostrarLoader === 'function') mostrarLoader();

  fetch(`modules/permisos/permisos-consultas.php?accion=cargar&perfil_id=${perfilId}`)
    .then(res => res.json())
    .then(data => {
      permisoZona.innerHTML = '';

      for (const [modulo, items] of Object.entries(data)) {
        const grupo = document.createElement('div');
        grupo.classList.add('border','p-3','mb-3');
        grupo.innerHTML = `<h5><i class="bi bi-boxes me-2"></i>${modulo}</h5>`;

        items.forEach(sub => {
          const fila = document.createElement('div');
          fila.classList.add('perm-line');

          const nombre = document.createElement('div');
          nombre.classList.add('perm-nombre');
          nombre.textContent = sub.nombre;
          fila.appendChild(nombre);

          ['ver','editar','eliminar'].forEach(perm => {
            const chkWrapper = document.createElement('div');
            chkWrapper.classList.add('perm-check','form-check','form-check-inline');
            chkWrapper.innerHTML = `
              <input
                class="form-check-input"
                type="checkbox"
                name="perm[${sub.id}][${perm}]"
                ${sub['puede_'+perm] ? 'checked' : ''}>
              <label class="form-check-label text-capitalize">${perm}</label>
            `;
            fila.appendChild(chkWrapper);
          });

          grupo.appendChild(fila);
        });

        permisoZona.appendChild(grupo);
      }
    })
    .catch(err => console.error('Error al cargar permisos:', err))
    .finally(() => {
      if (typeof ocultarLoader === 'function') ocultarLoader();
    });

}); 


  formPermisos.addEventListener('submit', function(e) {
    e.preventDefault();
    const datos = new FormData(formPermisos);
    datos.append('accion', 'guardar');
    if (typeof mostrarLoader === 'function') mostrarLoader();

    fetch('modules/permisos/permisos-consultas.php', {
      method: 'POST',
      body: datos
    })
    .then(res => res.json())
    .then(data => {
      if (data.ok) window.location.href = urlActual;
      else alert("❌ Error al guardar permisos");
    })
    .catch(err => {
      console.error("⛔ Error en la conexión:", err);
      alert("❌ Fallo en la conexión");
    })
    .finally(() => {
      if (typeof ocultarLoader === 'function') ocultarLoader();
    });
  });

  function resetPermisos() {
    formPermisos.reset();
    permisoZona.innerHTML = '';
  }
</script>
