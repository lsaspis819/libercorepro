<?php
// menu_lateral.php
require_once 'config.php';
require_once 'auth/session.php';

// Obtener submódulos permitidos
$perfil_id = $_SESSION['usuario']['perfil_id'];
$sql = "
  SELECT 
    m.nombre AS modulo_nombre,
    m.icono   AS modulo_icono,
    s.nombre  AS submodulo_nombre,
    s.icono   AS submodulo_icono,
    s.url
  FROM submodulos s
  JOIN modulos m             ON s.modulo_id = m.id
  JOIN permisos_submodulos p ON p.submodulo_id = s.id
  WHERE p.perfil_id = ?
    AND p.puede_ver = 1
    AND m.ubicacion = 0
    AND m.activo    = 1
    AND s.activo    = 1
  ORDER BY m.id, s.nombre
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$perfil_id]);
$menu_lateral = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupar por módulo padre
$modulos_lateral = [];
foreach ($menu_lateral as $item) {
  $key = $item['modulo_nombre'];
  if (!isset($modulos_lateral[$key])) {
    $modulos_lateral[$key] = [
      'icono' => $item['modulo_icono'],
      'items' => []
    ];
  }
  $modulos_lateral[$key]['items'][] = $item;
}
?>

<style>
  :root { --navbar-height: 56px; }

  /* Sidebar */
  #sidebar-lateral {
    position: fixed;
    top: var(--navbar-height);
    left: 0;
    width: 260px;
    height: calc(100vh - var(--navbar-height));
    background: #fff;
    border-right: 2px solid #FE4D01;
    box-shadow: 0 0 8px rgba(0,0,0,0.05);
    overflow-y: auto;
    z-index: 998;
  }
  #sidebar-lateral * { box-sizing: border-box; }

  /* Search */
  .sidebar-search {
    padding: 1rem;
  }
  .sidebar-search .form-control {
    width: 100%;
    border-radius: 4px;
    border: 1px solid #ccc;
  }

  /* Módulo principal */
  .modulo-group {
    margin: 0;
  }
  .modulo-btn {
    display: flex;
    align-items: center;
    width: 100%;
    padding: .75rem 1rem;
    text-align: left;
    font-weight: 600;
    color: #444;
    background: #fff;
    border: none;
    border-bottom: 1px solid #e0e0e0;
    transition: background .3s, color .3s;
    cursor: pointer;
    position: relative;
  }
  .modulo-btn i {
    margin-right: .75rem;
    flex-shrink: 0;
  }
  .modulo-btn::after {
    content: '\f107';
    font-family: "bootstrap-icons";
    font-size: .75rem;
    margin-left: auto;
    transition: transform .3s;
  }
  .modulo-btn.active::after {
    transform: rotate(180deg);
  }
  .modulo-btn:hover {
    background: #FFF3ED;
    color: #FE4D01;
  }

  /* Lista colapsable */
  .submodulo-list {
    display: none;
    margin: 0;
    padding: 0;
    border-left: 1px solid #e0e0e0;
    border-right: 1px solid #e0e0e0;
    border-bottom: 1px solid #e0e0e0;
    background: #fff;
  }
  .submodulo-list.show {
    display: block;
  }

  /* Submódulo */
  .submodulo-btn {
    display: flex;
    align-items: center;
    gap: .5rem;
    width: 100%;
    margin: 0;
    padding: .6rem 1rem;
    text-align: left;
    color: #4B4B4B;
    background: #fff;
    border: none;
    transition: background .2s, color .2s;
    cursor: pointer;
  }
  .submodulo-btn:hover {
    background: #FFE6D8;
    color: #FE4D01;
  }
  .submodulo-btn i {
    flex-shrink: 0;
  }
</style>



<div id="sidebar-lateral">
  <!-- Buscador -->
  <div class="sidebar-search">
    <input
      type="text"
      id="sidebar-search"
      class="form-control"
      placeholder="🔍 Buscar submódulo…">
  </div>

  <div class="sidebar-content">
    <?php foreach ($modulos_lateral as $modulo => $data): ?>
      <?php $modId = 'mod-' . md5($modulo); ?>
      <div class="modulo-group">
        <button
          type="button"
          class="modulo-btn"
          data-target-id="<?= $modId ?>">
          <i class="bi <?= htmlspecialchars($data['icono']) ?>"></i>
          <span><?= htmlspecialchars($modulo) ?></span>
        </button>
        <div class="submodulo-list" id="<?= $modId ?>">
          <?php foreach ($data['items'] as $sub): ?>
            <a
              href="index.php?mod=<?= urlencode(ltrim($sub['url'], '/')) ?>"
              class="submodulo-btn">
              <i class="bi <?= htmlspecialchars($sub['submodulo_icono']) ?>"></i>
              <span><?= htmlspecialchars($sub['submodulo_nombre']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('sidebar-search');
    const groups = document.querySelectorAll('#sidebar-lateral .modulo-group');

    // Filtrado en tiempo real
    searchInput.addEventListener('input', function() {
      const q = this.value.trim().toLowerCase();

      groups.forEach(group => {
        const btn   = group.querySelector('.modulo-btn');
        const list  = group.querySelector('.submodulo-list');
        let anyVis = false;

        group.querySelectorAll('.submodulo-btn').forEach(link => {
          const txt = link.textContent.trim().toLowerCase();
          const show = !q || txt.includes(q);
          link.style.display = show ? '' : 'none';
          anyVis = anyVis || show;
        });

        // Solo expande si hay coincidencias
        if (q && anyVis) {
          list.classList.add('show');
          btn.classList.add('active');
        } else {
          list.classList.remove('show');
          btn.classList.remove('active');
        }
      });
    });

    // Toggle manual
    groups.forEach(group => {
      const btn = group.querySelector('.modulo-btn');
      const list = group.querySelector('.submodulo-list');
      btn.addEventListener('click', () => {
        const open = list.classList.toggle('show');
        btn.classList.toggle('active', open);
      });
    });
  });
</script>
