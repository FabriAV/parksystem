<?php
echo view('templates/header', [
    'page_title' => $title ?? 'Gestión de Personas',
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
                        <h4 class="mb-0" style="font-weight:600; font-size:1.5em; color:#2c5f8d;">Gestión de Personas</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sm mb-0" style="background: none; padding: 0;">
                                <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Personas</li>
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
                                <h4 class="card-title mb-0">Listado de Personas</h4>
                                <button type="button" class="btn" style="background-color: #2c5f8d; color: white; border: none;" onclick="abrirModalCrear()">
                                    <i class="mdi mdi-plus"></i> Nueva Persona
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table id="tablaPersonas" class="table table-bordered table-striped" style="width:100%">
                                    <thead class="thead-light">
                                        <tr>
                                        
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

<div class="modal fade" id="modalPersona" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background-color: #2c5f8d; color: white; border-bottom: none;">
                <h5 class="modal-title font-weight-bold" id="modalPersonaLabel">Registrar Persona</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formPersona">
                <input type="hidden" id="persona_id" name="persona_id">
                <div class="modal-body" style="background-color: #f5f5f5; padding: 1.5rem 2rem;">
                    <div class="alert alert-danger d-none" id="alertErrores"></div>

                    <h6 class="text-uppercase mb-3" style="color: #666; font-size: 0.875rem; font-weight: 600;">Detalles</h6>

                    <div class="form-group">
                        <label for="nombre" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-account"></i> Nombres</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                            placeholder="Ingrese los nombres"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;"
                            required maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="apellidos" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-account"></i> Apellidos</label>
                        <input type="text" class="form-control" id="apellidos" name="apellidos"
                            placeholder="Ingrese los apellidos"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;"
                            required maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="numero_documento" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-card-account-details"></i> Número de documento</label>
                        <input type="text" class="form-control" id="numero_documento" name="numero_documento"
                            placeholder="Ingrese el número de documento"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;"
                            required maxlength="20">
                    </div>
                    <div class="form-group">
                        <label for="id_tipo_documento" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-card-bulleted"></i> Tipo de documento</label>
                        <select class="form-control" id="id_tipo_documento" name="id_tipo_documento"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;" required>
                            <option value="">Seleccione un tipo de documento</option>
                            <?php foreach ($tipos_documento as $tipo): ?>
                                <option value="<?= $tipo['id_tipo_documento'] ?>"><?= esc($tipo['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_tipo_persona" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-account-group"></i> Tipo de persona</label>
                        <select class="form-control" id="id_tipo_persona" name="id_tipo_persona"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;" required>
                            <option value="">Seleccione un tipo de persona</option>
                            <?php foreach ($tipos_persona as $tipo): ?>
                                <option value="<?= $tipo['id_tipo_persona'] ?>"><?= esc($tipo['nombre']) ?></option>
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
    #tablaPersonas tbody tr.selected td {
        background-color: #1686d9 !important;
        color: #fff !important;
        border-bottom: 2px solid #1686d9 !important;
    }

    #tablaPersonas tbody tr.selected a,
    #tablaPersonas tbody tr.selected button,
    #tablaPersonas tbody tr.selected i,
    #tablaPersonas tbody tr.selected span,
    #tablaPersonas tbody tr.selected strong {
        color: #fff !important;
    }
</style>
<script src="<?= base_url('public/js/personas/personas.js') ?>"></script>
<?php echo view('templates/footer'); ?>
