function seleccionarIcono(nombre) {
  const inputIcono = document.getElementById('mod-icono');
  if (inputIcono) inputIcono.value = nombre;

  const modalEl = document.getElementById('iconoModal');
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();
}

function renderIconos(filtro = '') {
  const contenedor = document.getElementById('iconos-lista');
  if (!contenedor) return;

  fetch('assets/js/iconos.json')
    .then(res => res.json())
    .then(data => {
      let html = '';

      for (const categoria in data) {
        const iconosFiltrados = data[categoria].filter(i =>
          i.toLowerCase().includes(filtro.toLowerCase())
        );

        if (iconosFiltrados.length) {
          html += `
            <div class="mb-4">
              <h6 class="text-muted text-uppercase mb-2">${categoria}</h6>
              <div class="d-flex flex-wrap gap-2">
                ${iconosFiltrados.map(icono => `
                  <button class="btn btn-light border icono-item" onclick="seleccionarIcono('${icono}')">
                    <i class="bi ${icono} fs-4"></i>
                  </button>
                `).join('')}
              </div>
            </div>
          `;
        }
      }

      contenedor.innerHTML = html || `<div class="text-muted">Sin coincidencias para "${filtro}"</div>`;
    })
    .catch(error => {
      document.getElementById('iconos-lista').innerHTML = `<div class="text-danger">Error al cargar íconos.</div>`;
      console.error("Error cargando iconos.json:", error);
    });
}

document.addEventListener('DOMContentLoaded', () => {
  const buscador = document.getElementById('buscador-iconos');
  const iconosLista = document.getElementById('iconos-lista');
  const inputIcono = document.getElementById('mod-icono');

  // Solo activar si están presentes los elementos
  if (buscador && iconosLista && inputIcono) {
    buscador.addEventListener('input', e => renderIconos(e.target.value));
    renderIconos();
  }
});
