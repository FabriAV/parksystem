var tablaUnidades;
$(document).ready(function () {
    tablaUnidades = $('#tablaUnidades').DataTable({
        ajax: {
            url: baseUrl + 'unidades/getData',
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
            {
                data: 'placa_vehiculo',
                title: 'Placa del Vehículo'
            },
            {
                data: 'categoria_nombre',
                title: 'Nombre Categoría'
            },
            {
                data: 'estado',
                title: 'Estado',
                className: 'text-center',
                render: function (data, type, row) {
                    let checked = data == 1 ? 'checked' : '';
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
                    const fecha = new Date(data);
                    return fecha.toLocaleDateString('es-ES');
                }
            },
            {
                data: 'acciones',
                title: 'Acciones',
                className: 'text-center',
                render: function (data, type, row) {
                    return `
                        <button onclick="editarUsuario(${data})" class="btn btn-sm" style="background-color: #ffc107; color: #212529;" title="Editar">
                            <i class='fas fa-pencil-alt' style='color: #fff200;'></i>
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

    window.tablaUnidades = tablaUnidades;

    $('#tablaUnidades tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            tablaUnidades.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('#formUnidad').on('submit', function (e) {
        e.preventDefault();
        guardarUnidad();
    });
});

function abrirModalCrear() {
    $('#modalUsuarioLabel').text('Registrar Unidad');
    $('#formUnidad')[0].reset();
    $('#unidad_id').val('');
    $('#placa_vehiculo').val('').prop('required', true);
    $('#estado').prop('checked', true);
    $('#id_categoria').prop('required', true);
    $('#alertErrores').addClass('d-none');
    $('#modalUnidad').modal('show');
}

function editarUsuario(id) {
    $.ajax({
        url: baseUrl + 'unidades/getUnidadById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalUsuarioLabel').text('Editar Unidad');
                $('#unidad_id').val(response.data.id_unidad);
                $('#placa_vehiculo').val(response.data.placa_vehiculo).prop('required', true);
                $('#id_categoria').val(response.data.id_categoria).prop('required', true);
                $('#estado').prop('checked', response.data.estado == 1);
                $('#alertErrores').addClass('d-none');
                $('#modalUnidad').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar el Unidad', 'error');
        }
    });
}

function guardarUnidad() {
    let id = $('#unidad_id').val();
    let url;
    if (id && !isNaN(id) && parseInt(id) > 0) {
        url = baseUrl + 'unidades/editar/' + id;
    } else {
        url = baseUrl + 'unidades/crear';
    }
    let formData = new FormData($('#formUnidad')[0]);
    formData.append(csrfToken, csrfHash);
    formData.set('estado', $('#estado').is(':checked') ? '1' : '0');
    if (id && !$('#password').val()) {
        formData.delete('password');
    }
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
                $('#modalUnidad').modal('hide');
                tablaUnidades.ajax.reload();
                Swal.fire('Éxito', response.message, 'success');
            } else if (response.errors) {
                let errores = '<ul>';
                for (let key in response.errors) {
                    errores += '<li>' + response.errors[key] + '</li>';
                }
                errores += '</ul>';
                $('#alertErrores').html(errores).removeClass('d-none');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo guardar el Unidad', 'error');
        }
    });
}
function cambiarEstado(id) {
    $.ajax({
        url: baseUrl + 'unidades/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                tablaUnidades.ajax.reload();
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





