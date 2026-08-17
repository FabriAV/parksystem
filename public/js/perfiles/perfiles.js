var tablaPerfiles;
$(document).ready(function () {
    tablaPerfiles = $('#tablaPerfiles').DataTable({
        ajax: {
            url: baseUrl + 'perfiles/getData',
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
              title: 'Nombre Perfil'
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
                        <button onclick="editarPerfil(${data})" class="btn btn-sm" style="background-color: #ffc107; color: #212529;" title="Editar">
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

    window.tablaPerfiles = tablaPerfiles;

    $('#tablaPerfiles tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            tablaPerfiles.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('#formPerfil').on('submit', function (e) {
        e.preventDefault();
        guardarPerfil();
    });
});

function abrirModalCrear() {
    $('#modalPerfilLabel').text('Registrar Perfil');
    $('#formPerfil')[0].reset();
    $('#perfil_id').val('');
    $('#estado').prop('checked', true);
    $('#alertErrores').addClass('d-none');
    $('#modalPerfil').modal('show');
}

function editarPerfil(id) {
    $.ajax({
        url: baseUrl + 'perfiles/getPerfilById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalPerfilLabel').text('Editar Perfil');
                $('#perfil_id').val(response.data.id_perfil);
                $('#nombre').val(response.data.nombre);
                $('#estado').prop('checked', response.data.estado == 1);
                $('#alertErrores').addClass('d-none');
                $('#modalPerfil').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar el Perfil', 'error');
        }
    });
}

function guardarPerfil() {
    let id = $('#perfil_id').val();
    let url;
    if (id && !isNaN(id) && parseInt(id) > 0) {
        url = baseUrl + 'perfiles/editar/' + id;
    } else {
        url = baseUrl + 'perfiles/crear';
    }
    let formData = new FormData($('#formPerfil')[0]);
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
                $('#modalPerfil').modal('hide');
                tablaPerfiles.ajax.reload();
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
            Swal.fire('Error', 'No se pudo guardar el perfil', 'error');
        }
    });
}
function cambiarEstado(id) {
    $.ajax({
        url: baseUrl + 'perfiles/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                tablaPerfiles.ajax.reload();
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

