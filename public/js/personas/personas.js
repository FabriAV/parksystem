var tablaPersonas;

$(document).ready(function () {
    tablaPersonas = $('#tablaPersonas').DataTable({
        ajax: {
            url: baseUrl + 'personas/getData',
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
                console.error('Error en AJAX:', error, code);
                console.log('Response:', xhr.responseText);
            }
        },
        columns: [
            { data: 'persona_nombre', title: 'Nombre completo' },
            { data: 'numero_documento', title: 'N.º documento' },
            { data: 'tipo_documento', title: 'Tipo de documento' },
            { data: 'tipo_persona', title: 'Tipo de persona' },
            {
                data: 'estado',
                title: 'Estado',
                className: 'text-center',
                render: function (data, type, row) {
                    const checked = data == 1 ? 'checked' : '';
                    return `
                        <label class="toggle-switch">
                            <input type="checkbox" ${checked} onchange="cambiarEstado(${row.acciones})">
                            <span class="toggle-slider"></span>
                        </label>
                    `;
                }
            },
            {
                data: 'creado_el',
                title: 'Fecha creación',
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
                render: function (data) {
                    return `
                        <button onclick="editarPersona(${data})" class="btn btn-sm" style="background-color: #ffc107; color: #212529;" title="Editar">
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

    window.tablaPersonas = tablaPersonas;

    $('#tablaPersonas tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            tablaPersonas.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('#formPersona').on('submit', function (e) {
        e.preventDefault();
        guardarPersona();
    });
});

function abrirModalCrear() {
    $('#modalPersonaLabel').text('Registrar Persona');
    $('#formPersona')[0].reset();
    $('#persona_id').val('');
    $('#estado').prop('checked', true);
    $('#alertErrores').addClass('d-none').html('');
    $('#modalPersona').modal('show');
}

function editarPersona(id) {
    $.ajax({
        url: baseUrl + 'personas/getPersonaById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalPersonaLabel').text('Editar Persona');
                $('#persona_id').val(response.data.id_persona);
                $('#nombre').val(response.data.nombre);
                $('#apellidos').val(response.data.apellidos);
                $('#numero_documento').val(response.data.numero_documento);
                $('#id_tipo_documento').val(response.data.id_tipo_documento);
                $('#id_tipo_persona').val(response.data.id_tipo_persona);
                $('#estado').prop('checked', response.data.estado == 1);
                $('#alertErrores').addClass('d-none').html('');
                $('#modalPersona').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar la persona', 'error');
        }
    });
}

function guardarPersona() {
    const id = $('#persona_id').val();
    const url = id && !isNaN(id) && parseInt(id) > 0
        ? baseUrl + 'personas/editar/' + id
        : baseUrl + 'personas/crear';
    const formData = new FormData($('#formPersona')[0]);

    formData.append(csrfToken, csrfHash);
    formData.set('estado', $('#estado').is(':checked') ? '1' : '0');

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
                $('#modalPersona').modal('hide');
                tablaPersonas.ajax.reload(null, false);
                Swal.fire('Éxito', response.message, 'success');
            } else if (response.errors) {
                let errores = '<ul>';
                for (const key in response.errors) {
                    errores += '<li>' + response.errors[key] + '</li>';
                }
                errores += '</ul>';
                $('#alertErrores').html(errores).removeClass('d-none');
            } else {
                Swal.fire('Error', response.message || 'No se pudo guardar la persona', 'error');
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire('Error', 'No se pudo guardar la persona', 'error');
        }
    });
}

function cambiarEstado(id) {
    $.ajax({
        url: baseUrl + 'personas/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                tablaPersonas.ajax.reload(null, false);
                Swal.fire('Éxito', response.message, 'success');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cambiar el estado', 'error');
        }
    });
}
