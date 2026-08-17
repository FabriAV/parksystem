<?php
echo view('templates/header', [
    'page_title' => $title ?? 'Gestión de Zonas y Ubicaciones',
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario'
]);
echo view('templates/sidebar', [
    'menuModulos' => $menuModulos ?? [],
    'user_name' => $user_name ?? 'Usuario',
    'perfil_nombre' => $perfil_nombre ?? 'Usuario',
]);

$listaCategorias = $categorias ?? ($categoria ?? []);
?>
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="card shadow-sm mb-3 mt-2">
                <div class="card-body py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="font-weight:600; font-size:1.5em; color:#2c5f8d;">Gestión de Zonas y Ubicaciones</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sm mb-0" style="background: none; padding: 0;">
                                <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Zonas y Ubicaciones</li>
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
                                <h4 class="card-title mb-0">Listado de Zonas</h4>
                                <button type="button" class="btn" style="background-color: #2c5f8d; color: white; border: none;" onclick="abrirModalZona()">
                                    <i class="mdi mdi-plus"></i> Nueva Zona
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table id="tablaZonas" class="table table-bordered table-striped" style="width:100%">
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

                <div class="col-lg-7 mb-3" id="rowUbicaciones">
                    <div class="card h-100 mostrar" id="cardUbicaciones">
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">
                                    Ubicaciones de <span id="nombreZonaSeleccionada" style="color: #2c5f8d;">selecciona una zona</span>
                                </h4>
                                <button type="button" class="btn" style="background-color: #2c5f8d; color: white; border: none;" onclick="abrirModalUbicacion()">
                                    <i class="mdi mdi-plus"></i> Nueva Ubicación
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table id="tablaUbicaciones" class="table table-bordered table-striped" style="width:100%">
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

<div class="modal fade" id="modalZona" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background-color: #2c5f8d; color: white; border-bottom: none;">
                <h5 class="modal-title font-weight-bold" id="modalZonaLabel">Registrar Zona</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formZona">
                <input type="hidden" id="zona_id" name="zona_id">
                <div class="modal-body" style="background-color: #f5f5f5; padding: 1.5rem 2rem;">
                    <div class="alert alert-danger d-none" id="alertErroresZona"></div>

                    <h6 class="text-uppercase mb-3" style="color: #666; font-size: 0.875rem; font-weight: 600;">Detalles</h6>

                    <div class="form-group">
                        <label for="nombreZona" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-map-marker-radius"></i> Nombre de la zona</label>
                        <input type="text" class="form-control" id="nombreZona" name="nombre"
                            placeholder="Ingrese el nombre de la zona"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;"
                            required maxlength="100">
                    </div>

                    <div class="form-group mb-0">
                        <label style="color: #666; font-weight: 500; font-size: 0.875rem; display: block; margin-bottom: 0.5rem;" for="estadoZona"><i class="mdi mdi-check-circle-outline"></i> Estado</label>
                        <label class="toggle-switch mb-0">
                            <input type="checkbox" id="estadoZona" name="estado" checked>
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

<div class="modal fade" id="modalUbicacion" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background-color: #2c5f8d; color: white; border-bottom: none;">
                <h5 class="modal-title font-weight-bold" id="modalUbicacionLabel">Registrar Ubicación</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formUbicacion">
                <input type="hidden" id="ubicacion_id" name="ubicacion_id">
                <input type="hidden" id="ubicacion_zona_id" name="id_zona">
                <div class="modal-body" style="background-color: #f5f5f5; padding: 1.5rem 2rem;">
                    <div class="alert alert-danger d-none" id="alertErroresUbicacion"></div>

                    <div class="alert alert-info py-2">
                        <strong>Zona:</strong> <span id="modalNombreZona"></span>
                    </div>

                    <h6 class="text-uppercase mb-3" style="color: #666; font-size: 0.875rem; font-weight: 600;">Detalles</h6>

                    <div class="form-group">
                        <label for="codigoUbicacion" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-map-marker"></i> Código</label>
                        <input type="text" class="form-control" id="codigoUbicacion" name="codigo"
                            placeholder="Ingrese el código de la ubicación"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;"
                            required maxlength="50">
                    </div>

                    <div class="form-group">
                        <label for="idCategoriaUbicacion" style="color: #666; font-weight: 500; font-size: 0.875rem;"><i class="mdi mdi-tag"></i> Categoría</label>
                        <select class="form-control" id="idCategoriaUbicacion" name="id_categoria"
                            style="border: 1px solid #ddd; background-color: white; padding: 0.5rem 0.75rem;" required>
                            <option value="">Seleccione una categoría</option>
                            <?php foreach ($listaCategorias as $itemCategoria): ?>
                                <option value="<?= esc($itemCategoria['id_categoria']) ?>">
                                    <?= esc($itemCategoria['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-0">
                        <label style="color: #666; font-weight: 500; font-size: 0.875rem; display: block; margin-bottom: 0.5rem;" for="estadoUbicacion"><i class="mdi mdi-check-circle-outline"></i> Estado</label>
                        <label class="toggle-switch mb-0">
                            <input type="checkbox" id="estadoUbicacion" name="estado" checked>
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
    #tablaZonas tbody tr {
        cursor: pointer;
    }

    #tablaZonas tbody tr.selected td,
    #tablaUbicaciones tbody tr.selected td {
        background-color: #1686d9 !important;
        color: #fff !important;
        border-bottom: 2px solid #1686d9 !important;
    }

    #tablaZonas tbody tr.selected a,
    #tablaZonas tbody tr.selected button,
    #tablaZonas tbody tr.selected i,
    #tablaZonas tbody tr.selected span,
    #tablaZonas tbody tr.selected strong,
    #tablaUbicaciones tbody tr.selected a,
    #tablaUbicaciones tbody tr.selected button,
    #tablaUbicaciones tbody tr.selected i,
    #tablaUbicaciones tbody tr.selected span,
    #tablaUbicaciones tbody tr.selected strong {
        color: #fff !important;
    }

    #cardUbicaciones {
        opacity: 0;
    }

    #cardUbicaciones.mostrar {
        opacity: 1;
        transition: opacity 0.35s ease;
    }
</style>

<script src="<?= base_url('public/js/zonas/zonas.js') ?>"></script>
<?php echo view('templates/footer'); ?>
