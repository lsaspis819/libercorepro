/**
 * CargadorContenido
 * Inyecta un módulo PHP dentro de #mod-container via AJAX
 *
 * @param {string} url       – Ruta al script (p.ej. "index.php")
 * @param {object} params    – Parámetros GET a pasar (p.ej. { mod: "modules/ssh/ssh.php", id: 5 })
 * @param {string} msg       – Mensaje HTML a mostrar tras cargar (opcional)
 * @param {string} tipo      – Clase de alerta Bootstrap: 'success'|'danger'|'warning'|'info'
 */
function CargadorContenido(url, params = {}, msg = null, tipo = 'success') {
  if (typeof mostrarLoader === 'function') mostrarLoader();

  // Armar URL con parámetros
  const baseUrl = window.location.origin + '/' + url;
  const fullUrl = new URL(baseUrl);
  Object.entries(params).forEach(([k, v]) => fullUrl.searchParams.set(k, v));

  fetch(fullUrl.toString(), { method: 'GET' })
    .then(res => {
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      return res.text();
    })
    .then(html => {
      // Inyectar HTML en el contenedor
      document.getElementById('mod-container').innerHTML = html;

      // Mostrar mensaje si existe
      if (msg) mostrarMensaje(msg, tipo);
    })
    .catch(err => {
      console.error('Error cargando módulo:', err);
      mostrarMensaje(`No se pudo cargar el módulo:<br>${err.message}`, 'danger');
    })
    .finally(() => {
      if (typeof ocultarLoader === 'function') ocultarLoader();
    });
}

/**
 * Mostrar modal de Bootstrap con mensaje
 *
 * @param {string} mensaje – HTML admitido para el cuerpo
 * @param {string} tipo    – 'success'|'danger'|'warning'|'info'
 */
function mostrarMensaje(mensaje, tipo = 'success') {
  const modalEl = document.getElementById('globalModal');
  const body    = modalEl.querySelector('.modal-body');
  const title   = modalEl.querySelector('.modal-title');

  // Ajustar título según tipo
  const titulos = {
    success: 'Éxito',
    danger:  'Error',
    warning: 'Atención',
    info:    'Información'
  };
  title.innerText = titulos[tipo] || 'Mensaje';

  // Inyectar alerta
  body.innerHTML = `<div class="alert alert-${tipo} mb-0">${mensaje}</div>`;

  // Mostrar modal
  const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
  bsModal.show();
}

// Interceptar clicks en enlaces .load-module
document.addEventListener('click', e => {
  const link = e.target.closest('.load-module');
  if (!link) return;

  e.preventDefault();
  const mod = link.getAttribute('data-mod');
  CargadorContenido('index.php', { mod });
});

/**
 * Al DOMContentLoaded:
 *  - Animación inicial de los cuadros de acceso
 *  - Toggle del sidebar y reajuste del contenido
 *  - Acordeón lateral
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1) Animación de cuadros de acceso
  const accesos = document.querySelectorAll('.cuadro-acceso');
  accesos.forEach(acceso => {
    acceso.style.opacity = 0;
    acceso.style.transform = 'translateY(10px)';
  });
  setTimeout(() => {
    accesos.forEach((acceso, index) => {
      setTimeout(() => {
        acceso.style.opacity = 1;
        acceso.style.transform = 'translateY(0)';
        acceso.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      }, index * 100);
    });
  }, 300);

  // 2) Toggle sidebar + posición del botón hamburguesa
  const toggleBtn     = document.getElementById('toggleSidebarBtn');
  const sidebar       = document.getElementById('sidebar-lateral');
  const content       = document.getElementById('main-content');
  const toggleWrapper = document.getElementById('sidebar-toggle-fixed');
  const sidebarWidth  = 260;
  const toggleOffset  = 12;

  function updateTogglePosition() {
    if (sidebar.classList.contains('hide')) {
      toggleWrapper.style.left = `${toggleOffset}px`;
    } else {
      toggleWrapper.style.left = `${sidebarWidth + toggleOffset}px`;
    }
  }

  // Inicializamos posición
  updateTogglePosition();

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('hide');
    content.classList.toggle('expanded');
    // Cambiamos ícono
    toggleBtn.querySelector('i')
      .classList.toggle('bi-arrow-right');
    updateTogglePosition();
  });

  // 3) Acordeón para el menú lateral
  document.querySelectorAll('.toggle-collapse').forEach(btn => {
    btn.addEventListener('click', () => {
      const tgt = document.querySelector(btn.dataset.target);
      tgt.classList.toggle('show');
    });
  });
});


/**
 * Reset de formularios manteniendo algunos valores por defecto
 */
function resetFormulario(id) {
  const form = document.getElementById(id);
  if (!form) return;

  form.reset();
  form.querySelectorAll('input[type="hidden"]').forEach(i => i.value = '');
  form.querySelectorAll('input[type="checkbox"]').forEach(c => c.checked = false);

  // Restaurar campos específicos
  if (form.querySelector('[name="accion"]')) {
    form.querySelector('[name="accion"]').value = 'crear';
  }
  if (form.querySelector('[name="ubicacion"]')) {
    form.querySelector('[name="ubicacion"]').value = '1';
  }
}
