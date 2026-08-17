var tablaIncidencias;

$(document).ready(function () {
    tablaIncidencias = $('#tablaIncidencias').DataTable({
        ajax: {
            url: baseUrl + 'incidencias/getData',
            type: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            data: { [csrfToken]: csrfHash },
            dataSrc: function (json) { return json.data; },
            error: function (xhr, error, code) {
                console.error('Error en AJAX:', error, code);
                console.log('Response:', xhr.responseText);
            }
        },
        columns: [
            { data: 'nombre_completo', title: 'Usuario' },
            {
                data: null,
                title: 'Periodo',
                className: 'text-center',
                render: function (data, type, row) { return row.mes + '/' + row.año; }
            },
            {
                data: null,
                title: 'Horario',
                className: 'text-center',
                render: function (data, type, row) { return row.hora_inicio + ' - ' + row.hora_final; }
            },
            { data: 'tipo_horario_nombre', title: 'Tipo de horario' },
            { data: 'descripcion', title: 'Descripción' },
            {
                data: 'estado',
                title: 'Resuelta',
                className: 'text-center',
                render: function (data, type, row) {
                    const checked = data == 1 ? 'checked' : '';
                    return `<label class="toggle-switch mb-0">
                        <input type="checkbox" ${checked} onchange="cambiarEstado(${row.acciones})">
                        <span class="toggle-slider"></span>
                    </label>`;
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
                    return `<button type="button" onclick="editarIncidencia(${data})" class="btn btn-sm"
                        style="background-color:#ffc107; color:#212529;" title="Editar">
                        <i class="fas fa-pencil-alt"></i>
                    </button>`;
                }
            }
        ],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json' },
        responsive: true,
        order: [[6, 'desc']]
    });

    window.tablaIncidencias = tablaIncidencias;

    $('#tablaIncidencias tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            tablaIncidencias.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('#formIncidencia').on('submit', function (e) {
        e.preventDefault();
        guardarIncidencia();
    });
});

function abrirModalCrear() {
    $('#modalIncidenciaLabel').text('Registrar Incidencia');
    $('#formIncidencia')[0].reset();
    $('#incidencia_id').val('');
    $('#alertErrores').addClass('d-none').html('');
    $('#modalIncidencia').modal('show');
}

function editarIncidencia(id) {
    $.ajax({
        url: baseUrl + 'incidencias/getIncidenciaById/' + id,
        type: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (response) {
            if (response.success) {
                $('#modalIncidenciaLabel').text('Editar Incidencia');
                $('#incidencia_id').val(response.data.id_incidencia);
                $('#id_horario').val(response.data.id_horario);
                $('#descripcion').val(response.data.descripcion);
                $('#alertErrores').addClass('d-none').html('');
                $('#modalIncidencia').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () { Swal.fire('Error', 'No se pudo cargar la incidencia', 'error'); }
    });
}

function guardarIncidencia() {
    const id = $('#incidencia_id').val();
    const url = id && !isNaN(id) && parseInt(id) > 0
        ? baseUrl + 'incidencias/editar/' + id
        : baseUrl + 'incidencias/crear';
    const formData = new FormData($('#formIncidencia')[0]);
    formData.append(csrfToken, csrfHash);

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (response) {
            if (response.success) {
                $('#modalIncidencia').modal('hide');
                tablaIncidencias.ajax.reload(null, false);
                Swal.fire('Éxito', response.message, 'success');
            } else if (response.errors) {
                let errores = '<ul>';
                for (const key in response.errors) {
                    errores += '<li>' + response.errors[key] + '</li>';
                }
                errores += '</ul>';
                $('#alertErrores').html(errores).removeClass('d-none');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () { Swal.fire('Error', 'No se pudo guardar la incidencia', 'error'); }
    });
}

function cambiarEstado(id) {
    $.ajax({
        url: baseUrl + 'incidencias/cambiarEstado/' + id,
        type: 'POST',
        data: { [csrfToken]: csrfHash },
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (response) {
            tablaIncidencias.ajax.reload(null, false);
            if (response.success) {
                Swal.fire('Éxito', response.message, 'success');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            tablaIncidencias.ajax.reload(null, false);
            Swal.fire('Error', 'No se pudo cambiar el estado', 'error');
        }
    });
}
