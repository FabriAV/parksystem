var tablaMediosPago;
$(document).ready(function () {
    tablaMediosPago = $('#tablaMediosPago').DataTable({
        ajax: {
            url: baseUrl + 'medios-pago/getData',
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
            { data: 'nombre',
              title: 'Nombre Medio de Pago'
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
                title: 'Fecha creación' ,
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
                        <button onclick="editarMedioPago(${data})" class="btn btn-sm" style="background-color: #ffc107; color: #212529;" title="Editar">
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

    window.tablaMediosPago = tablaMediosPago;

    $('#tablaMediosPago tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            tablaMediosPago.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('#formMedioPago').on('submit', function (e) {
        e.preventDefault();
        guardarMedioPago();
    });
});

function abrirModalCrear() {
    $('#modalMedioPagoLabel').text('Registrar Medio de Pago');
    $('#formMedioPago')[0].reset();
    $('#medio_pago_id').val('');
    $('#estado').prop('checked', true);
    $('#alertErrores').addClass('d-none');
    $('#modalMedioPago').modal('show');
}

function editarMedioPago(id) {
    $.ajax({
        url: baseUrl + 'medios-pago/getMedioPagoById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalMedioPagoLabel').text('Editar Medio de Pago');
                $('#medio_pago_id').val(response.data.id_medio_pago);
                $('#nombre').val(response.data.nombre);
                $('#estado').prop('checked', response.data.estado == 1);
                $('#alertErrores').addClass('d-none');
                $('#modalMedioPago').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar el medio de pago', 'error');
        }
    });
}

function guardarMedioPago() {
    let id = $('#medio_pago_id').val();
    let url;
    if (id && !isNaN(id) && parseInt(id) > 0) {
        url = baseUrl + 'medios-pago/editar/' + id;
    } else {
        url = baseUrl + 'medios-pago/crear';
    }
    let formData = new FormData($('#formMedioPago')[0]);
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
                $('#modalMedioPago').modal('hide');
                tablaMediosPago.ajax.reload();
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
            Swal.fire('Error', 'No se pudo guardar el medio de pago', 'error');
        }
    });
}
function cambiarEstado(id) {
    $.ajax({
        url: baseUrl + 'medios-pago/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                tablaMediosPago.ajax.reload();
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

