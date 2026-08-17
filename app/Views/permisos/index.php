<?php
echo view('templates/header', [
    'page_title' => $title ?? 'Gestión de Permisos',
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario'
]);
echo view('templates/sidebar', [
    'menuModulos' => $menuModulos ?? [],
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario',
]);
?>

<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="card shadow-sm mb-3 mt-2">
                <div class="card-body py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="font-weight:600; font-size:1.5em; color:#2c5f8d;">
                            Gestión de Permisos
                        </h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sm mb-0" style="background:none; padding:0;">
                                <li class="breadcrumb-item">
                                    <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Permisos</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="row align-items-stretch">
                <div class="col-lg-5 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">Listado de Perfiles</h4>
                            </div>

                            <div class="table-responsive">
                                <table id="tablaPerfilesPermisos" class="table table-bordered table-striped" style="width:100%">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Perfil</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (($perfiles ?? []) as $perfil): ?>
                                            <tr data-id-perfil="<?= esc($perfil['id_perfil'], 'attr') ?>">
                                                <td><?= esc($perfil['nombre']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 mb-3">
                    <div class="card h-100" id="cardPermisos">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h4 class="card-title mb-1">Módulos y submódulos</h4>
                                </div>
                                <small class="text-muted">Despliega un módulo para ver sus opciones</small>
                            </div>

                            <div class="table-responsive">
                                <table id="tablaPermisos" class="table table-bordered table-striped" style="width:100%">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Módulo / submódulo</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #tablaPerfilesPermisos tbody tr {
        cursor: pointer;
    }

    #tablaPerfilesPermisos tbody tr.selected td {
        background-color: #1686d9 !important;
        color: #fff !important;
        border-bottom: 2px solid #1686d9 !important;
    }

    #tablaPermisos td {
        vertical-align: middle;
    }

    .detalle-submodulos {
        background-color: #f8f9fa;
        border-left: 4px solid #2c5f8d;
        padding: 0.75rem 1rem;
    }

    .detalle-submodulos table {
        margin-bottom: 0;
    }
</style>

<script src="<?= base_url('public/js/permisos/permisos.js') ?>"></script>
<?php echo view('templates/footer'); ?>
