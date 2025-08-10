<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top menu-fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <i class="bi bi-diagram-3 me-2" style="color:#FE4D01;"></i>
      <span style="color:#FE4D01; font-weight:bold;">LiberCore PRO</span>
    </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="navbar-nav me-auto">
        <?php foreach ($organizado as $modulo => $data): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
              <i class="bi <?= $data['icono'] ?> me-1"></i>
              <?= htmlspecialchars($modulo) ?>
            </a>
            <ul class="dropdown-menu">
              <?php foreach ($data['items'] as $sub): ?>
                <li>
                  <a class="dropdown-item d-flex align-items-center"
                     href="index.php?mod=<?= urlencode(ltrim($sub['url'], '/')) ?>">
                    <i class="bi <?= $sub['submodulo_icono'] ?> me-1"></i>
                    <?= htmlspecialchars($sub['submodulo_nombre']) ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>
        <?php endforeach; ?>
      </ul>
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <span class="nav-link text-light d-flex align-items-center">
            <i class="bi bi-person-circle me-1"></i>
            <?= htmlspecialchars($usuario_email) ?>
          </span>
        </li>
        <li class="nav-item">
          <a class="nav-link text-danger d-flex align-items-center" href="auth/logout.php">
            <i class="bi bi-box-arrow-right me-1"></i> Salir
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
