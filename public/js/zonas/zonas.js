var tablaZonas;
var tablaUbicaciones;
var zonaSeleccionada = null;

$(document).ready(function () {
    inicializarTablaZonas();
    inicializarTablaUbicaciones();

    $('#formZona').on('submit', function (e) {
        e.preventDefault();
        guardarZona();
    });

    $('#formUbicacion').on('submit', function (e) {
        e.preventDefault();
        guardarUbicacion();
    });
});

function inicializarTablaZonas() {
    tablaZonas = $('#tablaZonas').DataTable({
        ajax: {
            url: baseUrl + 'zonas/getData',
            type: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            data: {
                [csrfToken]: csrfHash
            },
            dataSrc: function (json) {
                return json.data;
            },
            error: function (xhr, error, code) {
                console.error('Error al cargar zonas:', error, code);
                console.log('Response:', xhr.responseText);
            }
        },
        columns: [
            {
                data: 'nombre',
                title: 'Zona'
            },
            {
                data: 'estado',
                title: 'Estado',
                className: 'text-center',
                render: function (data, type, row) {
                    const checked = data == 1 ? 'checked' : '';
                    return `
                        <label class="toggle-switch mb-0" onclick="event.stopPropagation()">
                            <input type="checkbox" ${checked} onchange="cambiarEstadoZona(${row.acciones})">
                            <span class="toggle-slider"></span>
                        </label>
                    `;
                }
            },
            {
                data: 'creado_el',
                title: 'Fecha de creación',
                className: 'text-center',
                render: function (data) {
                    if (!data) return '';
                    return new Date(data).toLocaleDateString('es-ES');
                }
            },
            {
                data: 'acciones',
                title: 'Acciones',
                className: 'text-center',
                orderable: false,
                searchable: false,
                render: function (data) {
                    return `
                        <button type="button" onclick="event.stopPropagation(); editarZona(${data})"
                            class="btn btn-sm" style="background-color: #ffc107; color: #212529;" title="Editar">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                    `;
                }
            }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        },
        responsive: true,
        order: [[0, 'asc']]
    });

    window.tablaZonas = tablaZonas;

    $('#tablaZonas tbody').on('click', 'tr', function () {
        const zona = tablaZonas.row(this).data();
        if (!zona) return;

        tablaZonas.$('tr.selected').removeClass('selected');
        $(this).addClass('selected');

        zonaSeleccionada = {
            id: zona.id_zona,
            nombre: zona.nombre
        };

        cargarUbicacionesPorZona(zona.id_zona, zona.nombre);
    });
}

function inicializarTablaUbicaciones() {
    tablaUbicaciones = $('#tablaUbicaciones').DataTable({
        data: [],
        columns: [
            {
                data: 'codigo',
                title: 'Código'
            },
            {
                data: 'categoria_nombre',
                title: 'Categoría',
                defaultContent: 'Sin categoría'
            },
            {
                data: 'estado',
                title: 'Estado',
                className: 'text-center',
                render: function (data, type, row) {
                    const checked = data == 1 ? 'checked' : '';
                    return `
                        <label class="toggle-switch mb-0">
                            <input type="checkbox" ${checked} onchange="cambiarEstadoUbicacion(${row.id_ubicacion})">
                            <span class="toggle-slider"></span>
                        </label>
                    `;
                }
            },
            {
                data: 'creado_el',
                title: 'Fecha de creación',
                className: 'text-center',
                render: function (data) {
                    if (!data) return '';
                    return new Date(data).toLocaleDateString('es-ES');
                }
            },
            {
                data: 'acciones',
                title: 'Acciones',
                className: 'text-center',
                orderable: false,
                searchable: false,
                render: function (data) {
                    return `
                        <button type="button" onclick="event.stopPropagation(); editarUbicacion(${data})"
                            class="btn btn-sm" style="background-color: #ffc107; color: #212529;" title="Editar">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                    `;
                }
            }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json',
            emptyTable: 'Esta zona no tiene ubicaciones registradas'
        },
        responsive: true,
        order: [[0, 'asc']]
    });

    window.tablaUbicaciones = tablaUbicaciones;
}

function cargarUbicacionesPorZona(idZona, nombreZona) {
    $('#nombreZonaSeleccionada').text(nombreZona);
    $('#cardUbicaciones').addClass('mostrar');

    $.ajax({
        url: baseUrl + 'ubicaciones/getUbicacionByZona/' + idZona,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            const ubicaciones = response.success && Array.isArray(response.data)
                ? response.data
                : [];

            tablaUbicaciones.clear();
            tablaUbicaciones.rows.add(ubicaciones).draw();
        },
        error: function (xhr) {
            tablaUbicaciones.clear().draw();
            console.error('No se pudieron cargar las ubicaciones:', xhr.responseText);
            Swal.fire('Error', 'No se pudieron cargar las ubicaciones de la zona', 'error');
        }
    });
}

function abrirModalUbicacion() {
    if (!zonaSeleccionada) {
        Swal.fire('Información', 'Primero selecciona una zona', 'info');
        return;
    }

    $('#modalUbicacionLabel').text('Registrar Ubicación');
    $('#formUbicacion')[0].reset();
    $('#ubicacion_id').val('');
    $('#ubicacion_zona_id').val(zonaSeleccionada.id);
    $('#modalNombreZona').text(zonaSeleccionada.nombre);
    $('#estadoUbicacion').prop('checked', true);
    $('#alertErroresUbicacion').addClass('d-none').html('');
    $('#modalUbicacion').modal('show');
}

function guardarUbicacion() {
    if (!zonaSeleccionada) {
        Swal.fire('Información', 'Primero selecciona una zona', 'info');
        return;
    }

    const id = $('#ubicacion_id').val();
    const url = id && !isNaN(id) && parseInt(id) > 0
        ? baseUrl + 'ubicaciones/editar/' + id
        : baseUrl + 'ubicaciones/crear';
    const formData = new FormData($('#formUbicacion')[0]);
    formData.set('id_zona', zonaSeleccionada.id);
    formData.set('estado', $('#estadoUbicacion').is(':checked') ? '1' : '0');
    formData.append(csrfToken, csrfHash);

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalUbicacion').modal('hide');
                cargarUbicacionesPorZona(zonaSeleccionada.id, zonaSeleccionada.nombre);
                Swal.fire('Éxito', response.message, 'success');
            } else if (response.errors) {
                mostrarErroresUbicacion(response.errors);
            } else {
                Swal.fire('Error', response.message || 'No se pudo guardar la ubicación', 'error');
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire('Error', 'No se pudo guardar la ubicación', 'error');
        }
    });
}

function mostrarErroresUbicacion(errors) {
    let contenido = '<ul class="mb-0">';
    for (const campo in errors) {
        contenido += '<li>' + errors[campo] + '</li>';
    }
    contenido += '</ul>';

    $('#alertErroresUbicacion').html(contenido).removeClass('d-none');
}

function cambiarEstadoUbicacion(id) {
    $.ajax({
        url: baseUrl + 'ubicaciones/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                cargarUbicacionesPorZona(zonaSeleccionada.id, zonaSeleccionada.nombre);
                Swal.fire('Éxito', response.message, 'success');
            } else {
                cargarUbicacionesPorZona(zonaSeleccionada.id, zonaSeleccionada.nombre);
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            cargarUbicacionesPorZona(zonaSeleccionada.id, zonaSeleccionada.nombre);
            Swal.fire('Error', 'No se pudo cambiar el estado de la ubicación', 'error');
        }
    });
}

function abrirModalZona() {
    $('#modalZonaLabel').text('Registrar Zona');
    $('#formZona')[0].reset();
    $('#zona_id').val('');
    $('#estadoZona').prop('checked', true);
    $('#alertErroresZona').addClass('d-none').html('');
    $('#modalZona').modal('show');
}

function editarUbicacion(id) {
    $.ajax({
        url: baseUrl + 'ubicaciones/getUbicacionById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalUbicacionLabel').text('Editar Ubicacion');
                $('#ubicacion_id').val(response.data.id_ubicacion);
                $('#codigoUbicacion').val(response.data.codigo);
                $('#idCategoriaUbicacion').val(response.data.id_categoria);
                $('#ubicacion_zona_id').val(response.data.id_zona);
                $('#estadoUbicacion').prop('checked', response.data.estado == 1);
                $('#alertErroresUbicacion').addClass('d-none').html('');
                $('#modalUbicacion').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar la ubicación', 'error');
        }
    });
}

function editarZona(id) {
    $.ajax({
        url: baseUrl + 'zonas/getZonaById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalZonaLabel').text('Editar Zona');
                $('#zona_id').val(response.data.id_zona);
                $('#nombreZona').val(response.data.nombre);
                $('#estadoZona').prop('checked', response.data.estado == 1);
                $('#alertErroresZona').addClass('d-none').html('');
                $('#modalZona').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar la zona', 'error');
        }
    });
}

function guardarZona() {
    const id = $('#zona_id').val();
    const url = id && !isNaN(id) && parseInt(id) > 0
        ? baseUrl + 'zonas/editar/' + id
        : baseUrl + 'zonas/crear';
    const formData = new FormData($('#formZona')[0]);

    formData.append(csrfToken, csrfHash);
    formData.set('estado', $('#estadoZona').is(':checked') ? '1' : '0');

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalZona').modal('hide');
                tablaZonas.ajax.reload(null, false);
                Swal.fire('Éxito', response.message, 'success');
            } else if (response.errors) {
                mostrarErroresZona(response.errors);
            } else {
                Swal.fire('Error', response.message || 'No se pudo guardar la zona', 'error');
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire('Error', 'No se pudo guardar la zona', 'error');
        }
    });
}

function cambiarEstadoZona(id) {
    $.ajax({
        url: baseUrl + 'zonas/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                tablaZonas.ajax.reload(null, false);
                Swal.fire('Éxito', response.message, 'success');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cambiar el estado de la zona', 'error');
        }
    });
}

function mostrarErroresZona(errors) {
    let contenido = '<ul class="mb-0">';
    for (const campo in errors) {
        contenido += '<li>' + errors[campo] + '</li>';
    }
    contenido += '</ul>';

    $('#alertErroresZona').html(contenido).removeClass('d-none');
}
