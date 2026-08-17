<?php
echo view('templates/header', [
    'page_title' => $title ?? 'Gestión de Unidades',
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario'
]);
echo view('templates/sidebar', [
    'menuModulos' => $menuModulos ?? [],
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario'
]);
?>
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="card shadow-sm mb-3 mt-2">
                <div class="card-body py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="font-weight:600; font-size:1.5em; color:#2c5f8d;">Gestión de Unidades</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sm mb-0" style="background: none; padding: 0;">
                                <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Unidades</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">Listado de Unidades</h4>
                                <button type="button" class="btn" style="background-color: #2c5f8d; color: white; border: none;" onclick="abrirModalCrear()">
                                    <i class="mdi mdi-plus"></i> Nueva Unidad
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table id="tablaUnidades" class="table table-bordered table-striped" style="width:100%">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Placa</th>
                                            <th>Categoría</th>
                                            <th style="width: 100px;">Estado</th>
                                            <th>Fecha Creación</th>
                                            <th style="width: 150px;" class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear/editar unidad -->
<div class="modal fade" id="modalUnidad" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background-color: #2c5f8d; color: white; border-bottom: none;">
                <h5 class="modal-title font-weight-bold" id="modalUnidadLabel">Registrar Unidad</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formUnidad">
                <input type="hidden" id="unidad_id" name="unidad_id">
                <div class="modal-body" style="background-color: #f5f5f5; padding: 1.5rem 2rem;">
                    <div class="alert alert-danger d-none" id="alertErrores"></div>

                    <h6 class="text-uppercase mb-3" style="color: #666; font-size: 0.875rem; font-weight: 600;">Detalles</h6>

                    <div class="form-group">
                        <label for="placa_vehiculo" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-car"></i> Placa del Vehículo</label>
                        <input type="text" class="form-control" id="placa_vehiculo" name="placa_vehiculo"
                            placeholder="Ej: ABC123 o ABC-123"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;"
                            required maxlength="8"
                            oninput="this.value=this.value.toUpperCase().replace(/\s/g,'')">
                        <small class="form-text text-muted">Ingresa la placa sin guiones (ej: ABC123)</small>
                    </div>
                    <div class="form-group">
                        <label for="id_categoria" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-tag"></i> Categoría</label>
                        <select class="form-control" id="id_categoria" name="id_categoria"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;" required>
                            <option value="">Seleccione una categoría</option>
                            <?php foreach ($tipo_categoria as $categoria): ?>
                                <option value="<?= $categoria['id_categoria'] ?>">
                                    <?= esc($categoria['nombre'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label style="color: #666; font-weight: 500; font-size: 0.875rem; display: block; margin-bottom: 0.5rem;" for="estado"><i class="mdi mdi-check-circle-outline"></i> Estado</label>
                        <label class="toggle-switch mb-0">
                            <input type="checkbox" id="estado" name="estado" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #f8f9fa; border-top: 2px solid #e9ecef; padding: 1rem 1.5rem;">
                    <button type="button" class="btn" data-dismiss="modal" style="background-color: #6c757d; color: white; font-weight: 600; padding: 8px 25px; border-radius: 4px;">
                        <i class="fas fa-times mr-2"></i>Salir
                    </button>
                    <button type="submit" class="btn" style="background-color: #2c5f8d; color: white; font-weight: 600; padding: 8px 25px; border: none; border-radius: 4px;">
                        <i class="fas fa-save mr-2"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #tablaUnidades tbody tr.selected td {
        background-color: #1686d9 !important;
        color: #fff !important;
        border-bottom: 2px solid #1686d9 !important;
    }

    #tablaUnidades tbody tr.selected a,
    #tablaUnidades tbody tr.selected button,
    #tablaUnidades tbody tr.selected i,
    #tablaUnidades tbody tr.selected span,
    #tablaUnidades tbody tr.selected strong {
        color: #fff !important;
    }
</style>
<script src="<?= base_url('public/js/unidades/unidades.js') ?>"></script>
<?php echo view('templates/footer'); ?>