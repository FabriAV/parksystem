<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a href="#" class="nav-link" data-widget="pushmenu">
        <i class="fas fa-bars"></i>
      </a>
    </li>
  </ul>

  <ul class="navbar-nav ml-auto align-items-center flex-row flex-nowrap" style="gap: 10px;">
    <li class="nav-item">
      <span class="text-muted">
        <i class="fas fa-user"></i> <?= esc($user_name ?? 'Usuario') ?>
      </span>
    </li>
  </ul>
</nav>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-asistencias elevation-4">
  <div class="sidebar">
    <div class="user-panel pb-3 mb-3 d-flex">
      <div class="info">
        <a href="#" class="d-block" style="font-weight:bold; text-transform:uppercase;">
          <?= esc(strtoupper($user_name ?? (session('nombre') ?? 'Usuario'))) ?>
        </a>
        <div style="background: #ffffff; color: #1a1a1a; border-radius: 4px; padding: 2px 8px; display: inline-block; font-size: 0.95em; font-weight: bold; margin-top: 2px;">
          <?= esc($perfil_nombre ?? 'Perfil') ?>
        </div>
      </div>
    </div>

    <?php $rutaActual = trim(uri_string(), '/'); ?>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="true">
        <?php foreach (($menuModulos ?? []) as $modulo): ?>
          <?php
          $submodulos = $modulo['submodulos'] ?? [];
          $tieneSubmodulos = !empty($submodulos);
          $moduloActivo = !$tieneSubmodulos
            && trim($modulo['url'] ?? '', '/') === $rutaActual;

          if ($tieneSubmodulos) {
              foreach ($submodulos as $submodulo) {
                  if (trim($submodulo['url'] ?? '', '/') === $rutaActual) {
                      $moduloActivo = true;
                      break;
                  }
              }
          }
          ?>

          <?php if ($tieneSubmodulos): ?>
            <li class="nav-item has-treeview <?= $moduloActivo ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link <?= $moduloActivo ? 'active' : '' ?>">
                <i class="nav-icon <?= esc($modulo['icono'] ?? 'fas fa-folder', 'attr') ?>"></i>
                <p>
                  <?= esc($modulo['nombre'] ?? 'Módulo') ?>
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>

              <ul class="nav nav-treeview">
                <?php foreach ($submodulos as $submodulo): ?>
                  <?php $submoduloActivo = trim($submodulo['url'] ?? '', '/') === $rutaActual; ?>
                  <li class="nav-item">
                    <a href="<?= base_url($submodulo['url'] ?? '') ?>"
                       class="nav-link <?= $submoduloActivo ? 'active' : '' ?>">
                      <i class="nav-icon <?= esc($submodulo['icono'] ?? 'far fa-circle', 'attr') ?>"></i>
                      <p><?= esc($submodulo['nombre'] ?? 'Submódulo') ?></p>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a href="<?= base_url($modulo['url'] ?? '') ?>"
                 class="nav-link <?= $moduloActivo ? 'active' : '' ?>">
                <i class="nav-icon <?= esc($modulo['icono'] ?? 'fas fa-circle', 'attr') ?>"></i>
                <p><?= esc($modulo['nombre'] ?? 'Módulo') ?></p>
              </a>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="sidebar-footer">
      <a class="nav-link" href="<?= base_url('logout') ?>">
        <i class="nav-icon fas fa-sign-out-alt"></i>
        <span>Cerrar sesión</span>
      </a>
    </div>
  </div>
</aside>
