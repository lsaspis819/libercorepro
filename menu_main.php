<?php
// menu_main.php

$sql = "
  SELECT
    m.nombre           AS modulo_nombre,
    m.icono            AS modulo_icono,
    s.nombre           AS submodulo_nombre,
    s.icono            AS submodulo_icono,
    s.url              AS submodulo_url
  FROM submodulos s
  JOIN modulos m     ON s.modulo_id = m.id
  JOIN permisos_submodulos p
    ON p.submodulo_id = s.id
  WHERE
    p.perfil_id   = ?
    AND p.puede_ver = 1
    AND m.activo    = 1
    AND s.activo    = 1
  ORDER BY m.id, s.nombre
";
$stmt = $pdo->prepare($sql);
$stmt->execute([ $_SESSION['usuario']['perfil_id'] ]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupamos por módulo padre
$modules = [];
foreach ($rows as $r) {
    $key = $r['modulo_nombre'];
    if (!isset($modules[$key])) {
        $modules[$key] = [
            'icono'      => $r['modulo_icono'],
            'submodules' => []
        ];
    }
    $modules[$key]['submodules'][] = [
        'nombre' => $r['submodulo_nombre'],
        'icono'  => $r['submodulo_icono'],
        'url'    => $r['submodulo_url']
    ];
}
?>

<!-- Estilos personalizados -->
<style>
 :root { --primary: #FE4D01; }

#modulesAccordion .card-header {
  background-color: #f7c8b4;
  border-bottom: 1px solid #e0e0e0;
}

#modulesAccordion .card-header h5,
#modulesAccordion .card-header i,
#modulesAccordion .card-header .btn {
  color: #000;
}

#modulesAccordion .card-header .btn {
  text-decoration: none;
}

#modulesAccordion .card-header .btn:hover {
  color: #000;
  opacity: 0.8;
}

/* Chevron rotation */
#modulesAccordion .card-header .btn.collapsed i {
  transform: rotate(0deg);
  transition: transform .3s;
}

#modulesAccordion .card-header .btn:not(.collapsed) i {
  transform: rotate(180deg);
  transition: transform .3s;
}
</style>

<!-- Título de bienvenida -->
<h4
  class="mb-4 text-center text-uppercase fw-bold"
  style="color: var(--primary);"
>
  Bienvenido usuario:
  <?php echo htmlspecialchars($_SESSION['usuario']['nombre'] ?? 'Usuario'); ?>
</h4>

<!-- Accordion de módulos -->
<div class="accordion" id="modulesAccordion">
  <?php foreach ($modules as $modName => $data):
    $collapseId = 'collapse_' . preg_replace('/\W+/', '_', strtolower($modName));
  ?>
    <div class="card mb-3">
      <div
        class="card-header d-flex justify-content-between align-items-center"
        id="heading_<?php echo $collapseId; ?>"
      >
        <h5 class="mb-0">
          <i class="bi <?php echo htmlspecialchars($data['icono']); ?> me-2"></i>
          <?php echo htmlspecialchars($modName); ?>
        </h5>
        <button
          class="btn collapsed"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#<?php echo $collapseId; ?>"
          aria-expanded="true"
          aria-controls="<?php echo $collapseId; ?>"
        >
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>

      <div
        id="<?php echo $collapseId; ?>"
        class="collapse show"
        aria-labelledby="heading_<?php echo $collapseId; ?>"
        data-bs-parent="#modulesAccordion"
      >
        <hr class="my-2 m-0">
        <div class="card-body">
          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
            <?php foreach ($data['submodules'] as $sub): ?>
              <div class="col">
                <div
                  class="cuadro-acceso"
                  onclick="location.href='index.php?mod=<?php echo urlencode(ltrim($sub['url'], '/')); ?>'"
                >
                  <i class="bi <?php echo htmlspecialchars($sub['icono']); ?> fs-3 me-2"></i>
                  <strong><?php echo htmlspecialchars($sub['nombre']); ?></strong>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
