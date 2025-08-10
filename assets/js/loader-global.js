document.addEventListener('DOMContentLoaded', function () {
  const loader = document.getElementById('bloqueo-interaccion');
  const bar = document.getElementById('loader-bar-fill');
  const text = document.getElementById('loader-text');
  const frases = [
    '🧠 Consultando motor de la DB...',
    '📊 Ajustando parámetros...',
    '📁 Evaluando integridad de informacion...',
    '💡 Generando contexto...',
    '⚙️ Finalizando...'
  ];

  let progreso = 0;
  let fase = 0;
  let intervalo;

  function mostrarLoader() {
    if (!loader) return;
    loader.style.display = 'flex';
    progreso = 0;
    fase = 0;
    bar.style.width = '0%';
    text.textContent = frases[fase];

    intervalo = setInterval(() => {
      progreso = Math.min(100, progreso + Math.floor(Math.random() * 10 + 5));
      bar.style.width = progreso + '%';
      if (progreso >= 100) {
        fase = Math.min(frases.length - 1, fase + 1);
        text.textContent = frases[fase];
        progreso = 0;
        if (fase === frases.length - 1) clearInterval(intervalo);
      }
    }, 400);
  }

  function ocultarLoader() {
    if (!loader) return;
    bar.style.width = '100%';
    setTimeout(() => {
      loader.style.display = 'none';
      bar.style.width = '0%';
      text.textContent = frases[0];
      clearInterval(intervalo);
    }, 500);
  }

  // Activar loader en carga de página
  mostrarLoader();
  window.addEventListener('load', ocultarLoader);

  // 🔕 Exclusión de rutas silenciosas (polling, alertas IA, etc.)
  const urlsSilenciosas = [
    'fetch-alertas.php',
    'modules/ssh/fetch-alertas.php'
  ];

  const originalFetch = window.fetch;
  window.fetch = function (...args) {
    const url = args[0];
    const silenciosa = urlsSilenciosas.some(u => url.includes(u));

    if (!silenciosa) mostrarLoader();

    return originalFetch(...args)
      .then(resp => {
        if (!silenciosa) ocultarLoader();
        return resp;
      })
      .catch(err => {
        if (!silenciosa) ocultarLoader();
        throw err;
      });
  };

  const originalXHR = window.XMLHttpRequest;
  window.XMLHttpRequest = function () {
    const xhr = new originalXHR();
    const open = xhr.open;
    xhr.open = function (...args) {
      const url = args[1]; // método open(method, url)
      const silenciosa = urlsSilenciosas.some(u => url.includes(u));
      if (!silenciosa) mostrarLoader();
      open.apply(xhr, args);
    };
    xhr.addEventListener('loadend', ocultarLoader);
    return xhr;
  };
});
