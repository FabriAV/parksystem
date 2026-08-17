<?php
echo view('templates/header', [
    'page_title' => $title ?? 'Gestión de Períodos y Horarios',
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario'
]);
echo view('templates/sidebar', [
    'menuModulos' => $menuModulos ?? [],
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario'
]);

$listaTiposHorario = $tipos_horario ?? ($tipo_horario ?? []);
$listaUsuarios = $usuarios ?? [];
?>

<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="card shadow-sm mb-3 mt-2">
                <div class="card-body py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="font-weight:600; font-size:1.5em; color:#2c5f8d;">
                            Gestión de Períodos y Horarios
                        </h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sm mb-0" style="background:none; padding:0;">
                                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Períodos y Horarios</li>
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
                                <h4 class="card-title mb-0">Listado de Períodos</h4>
                                <button type="button" class="btn text-white" style="background-color:#2c5f8d;"
                                    onclick="abrirModalPeriodo()">
                                    <i class="fas fa-plus mr-1"></i> Nuevo Período
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table id="tablaPeriodos" class="table table-bordered table-striped" style="width:100%">
                                    <thead class="thead-light"><tr></tr></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 mb-3">
                    <div class="card h-100" id="cardHorarios">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">
                                    Horarios de
                                    <span id="nombrePeriodoSeleccionado" style="color:#2c5f8d;">selecciona un período</span>
                                </h4>
                                <button type="button" id="btnNuevoHorario" class="btn text-white"
                                    style="background-color:#2c5f8d;" onclick="abrirModalHorario()" disabled>
                                    <i class="fas fa-plus mr-1"></i> Nuevo Horario
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table id="tablaHorarios" class="table table-bordered table-striped" style="width:100%">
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

<div class="modal fade" id="modalPeriodo" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" style="background-color:#2c5f8d; border-bottom:none;">
                <h5 class="modal-title font-weight-bold" id="modalPeriodoLabel">Registrar Período</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formPeriodo">
                <input type="hidden" id="periodo_id" name="periodo_id">
                <div class="modal-body" style="background-color:#f5f5f5; padding:1.5rem 2rem;">
                    <div class="alert alert-danger d-none" id="alertErroresPeriodo"></div>

                    <div class="form-group mb-0">
                        <label for="periodo" style="color:#666; font-weight:500;">
                            <i class="far fa-calendar-alt mr-1"></i> Mes y año
                        </label>
                        <input type="month" class="form-control" id="periodo" name="periodo" required>
                    </div>
                </div>

                <div class="modal-footer" style="background-color:#f8f9fa; border-top:2px solid #e9ecef;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-2"></i>Salir
                    </button>
                    <button type="submit" class="btn text-white" style="background-color:#2c5f8d;">
                        <i class="fas fa-save mr-2"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHorario" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" style="background-color:#2c5f8d; border-bottom:none;">
                <h5 class="modal-title font-weight-bold" id="modalHorarioLabel">Registrar Horario</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formHorario">
                <input type="hidden" id="horario_id" name="horario_id">
                <input type="hidden" id="horario_periodo_id" name="id_periodo">

                <div class="modal-body" style="background-color:#f5f5f5; padding:1.5rem 2rem;">
                    <div class="alert alert-danger d-none" id="alertErroresHorario"></div>

                    <div class="alert alert-info py-2">
                        <strong>Período:</strong> <span id="modalNombrePeriodo"></span>
                    </div>

                    <div class="form-group">
                        <label for="idTipoHorario">Tipo de horario</label>
                        <select class="form-control" id="idTipoHorario" name="id_tipo_horario" required>
                            <option value="">Seleccione un tipo de horario</option>
                            <?php foreach ($listaTiposHorario as $tipoHorario): ?>
                                <option value="<?= esc($tipoHorario['id_tipo_horario']) ?>">
                                    <?= esc($tipoHorario['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="idUsuarioHorario">Usuario</label>
                        <select class="form-control" id="idUsuarioHorario" name="id_usuario" required>
                            <option value="">Seleccione un usuario</option>
                            <?php foreach ($listaUsuarios as $usuario): ?>
                                <option value="<?= esc($usuario['id_usuario']) ?>">
                                    <?= esc(trim(($usuario['nombre'] ?? '') . ' ' . ($usuario['apellidos'] ?? ''))) ?>
                                    (<?= esc($usuario['username']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="horaInicio">Hora de inicio</label>
                                <input type="time" class="form-control" id="horaInicio" name="hora_inicio" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="horaFinal">Hora final</label>
                                <input type="time" class="form-control" id="horaFinal" name="hora_final" required>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer" style="background-color:#f8f9fa; border-top:2px solid #e9ecef;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-2"></i>Salir
                    </button>
                    <button type="submit" class="btn text-white" style="background-color:#2c5f8d;">
                        <i class="fas fa-save mr-2"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #tablaPeriodos tbody tr {
        cursor: pointer;
    }

    #tablaPeriodos tbody tr.selected td,
    #tablaHorarios tbody tr.selected td {
        background-color: #1686d9 !important;
        color: #fff !important;
    }
</style>

<script src="<?= base_url('public/js/horarios/horarios.js') ?>"></script>
<?php echo view('templates/footer'); ?>
