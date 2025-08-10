<?php
// /var/www/html/controlstockadmin-v1.0/layout/layout.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>ClearCodeIAGen PRO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/loader.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
  <div id="bloqueo-interaccion">
    <i class="bi bi-robot fs-2 text-primary mb-3"></i>
    <div id="loader-bar"><div id="loader-bar-fill"></div></div>
    <div id="loader-text">🧠 Preparando entorno...</div>
  </div>

  <?php include __DIR__ . '/../header.php'; ?>

  <!-- Botón hamburguesa -->
  <div id="sidebar-toggle-fixed">
    <button id="toggleSidebarBtn" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <?php include __DIR__ . '/../menu_lateral.php'; ?>

  <!-- Contenido principal -->
  <div id="main-content">
    <div class="container-fluid " id="mod-container">
      <?php
        $mod = $_GET['mod'] ?? '';
        if ($mod && file_exists(ltrim($mod, '/'))) {
          include ltrim($mod, '/');
        } else {
          /*echo '<h4 class="mb-4 text-center text-uppercase fw-bold" style="color:#FE4D01;">
                  Bienvenido usuario: ' . htmlspecialchars($_SESSION['usuario']['nombre'] ?? 'Usuario') . '
                </h4>';
          echo '<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">';
          foreach ($menu as $sub) {
            $url    = 'index.php?mod=' . urlencode(ltrim($sub['url'], '/'));
            $icono  = htmlspecialchars($sub['submodulo_icono']);
            $nombre = htmlspecialchars($sub['submodulo_nombre']);
            echo "
              <div class='col'>
                <div class='cuadro-acceso' onclick=\"location.href='$url'\">
                  <i class='bi $icono fs-3 me-2'></i>
                  <strong>$nombre</strong>
                </div>
              </div>
            ";
          }
          echo '</div>';*/
          include __DIR__ . '/../menu_main.php'; 
        }
      ?>
    </div>
  </div>

  <!-- Modal global -->
  <div id="globalModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <h5 class="modal-title">Información</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body"></div>
      </div>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
  <script src="assets/js/loader-global.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  
</body>
</html>
