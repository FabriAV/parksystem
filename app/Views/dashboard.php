<?php
echo view('templates/header', [
    'page_title' => $title ?? 'Dashboard - Sistema de Parqueo',
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario'
]);
echo view('templates/sidebar', [
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario',
    'active_page' => 'dashboard'
]);
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Inicio</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-info">
            <h5><i class="icon fas fa-info-circle"></i> ¡Bienvenido!</h5>
            <p>Bienvenido al Sistema de Gestión de Parqueos, <?= $user_name ?? 'Usuario' ?>.</p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Contenido</h3>
            </div>
            <div class="card-body">
              CONTENIDO AQUI 
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php echo view('templates/footer'); ?>