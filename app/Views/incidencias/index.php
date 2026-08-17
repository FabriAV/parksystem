<?php
echo view('templates/header', [
    'page_title' => $title ?? 'Gestión de Incidencias',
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
                        <h4 class="mb-0" style="font-weight:600; font-size:1.5em; color:#2c5f8d;">Gestión de Incidencias</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sm mb-0" style="background:none; padding:0;">
                                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Incidencias</li>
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
                                <h4 class="card-title mb-0">Listado de Incidencias</h4>
                                <button type="button" class="btn" style="background-color:#2c5f8d; color:white; border:none;" onclick="abrirModalCrear()">
                                    <i class="mdi mdi-plus"></i> Nueva Incidencia
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table id="tablaIncidencias" class="table table-bordered table-striped" style="width:100%">
                                    <thead class="thead-light"><tr></tr></thead>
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

<div class="modal fade" id="modalIncidencia" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background-color:#2c5f8d; color:white; border-bottom:none;">
                <h5 class="modal-title font-weight-bold" id="modalIncidenciaLabel">Registrar Incidencia</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formIncidencia">
                <input type="hidden" id="incidencia_id" name="incidencia_id">
                <div class="modal-body" style="background-color:#f5f5f5; padding:1.5rem 2rem;">
                    <div class="alert alert-danger d-none" id="alertErrores"></div>
                    <h6 class="text-uppercase mb-3" style="color:#666; font-size:0.875rem; font-weight:600;">Detalles</h6>

                    <div class="form-group">
                        <label for="id_horario" style="color:#666; font-weight:500; font-size:0.875rem;">
                            <i class="mdi mdi-clock-outline"></i> Horario
                        </label>
                        <select class="form-control" id="id_horario" name="id_horario" required>
                            <option value="">Seleccione un horario</option>
                            <?php foreach ($horarios as $horario): ?>
                                <option value="<?= esc($horario['id_horario']) ?>">
                                    <?= esc('Horario #' . $horario['id_horario'] . ' - ' . $horario['hora_inicio'] . ' a ' . $horario['hora_final']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-0">
                        <label for="descripcion" style="color:#666; font-weight:500; font-size:0.875rem;">
                            <i class="mdi mdi-alert-circle-outline"></i> Descripción
                        </label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Describe la incidencia" required></textarea>
                    </div>
                </div>

                <div class="modal-footer" style="background-color:#f8f9fa; border-top:2px solid #e9ecef; padding:1rem 1.5rem;">
                    <button type="button" class="btn" data-dismiss="modal" style="background-color:#6c757d; color:white; font-weight:600; padding:8px 25px; border-radius:4px;">
                        <i class="fas fa-times mr-2"></i>Salir
                    </button>
                    <button type="submit" class="btn" style="background-color:#2c5f8d; color:white; font-weight:600; padding:8px 25px; border:none; border-radius:4px;">
                        <i class="fas fa-save mr-2"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #tablaIncidencias tbody tr.selected td {
        background-color: #1686d9 !important;
        color: #fff !important;
        border-bottom: 2px solid #1686d9 !important;
    }
    #tablaIncidencias tbody tr.selected button,
    #tablaIncidencias tbody tr.selected i,
    #tablaIncidencias tbody tr.selected span {
        color: #fff !important;
    }
</style>

<script src="<?= base_url('public/js/incidencias/incidencias.js') ?>"></script>
<?php echo view('templates/footer'); ?>
