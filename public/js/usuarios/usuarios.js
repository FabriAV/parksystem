var tablaUsuarios;
$(document).ready(function () {
    tablaUsuarios = $('#tablaUsuarios').DataTable({
        ajax: {
            url: baseUrl + 'usuarios/getData',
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
            { data: 'username',
              title: 'Nombre Usuario'
            },
            { data: 'persona_nombre',
                title: 'Nombre persona'
             },
            { data: 'perfil',
                title: 'Nombre perfil'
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

    window.tablaUsuarios = tablaUsuarios;

    $('#tablaUsuarios tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            tablaUsuarios.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('#formUsuario').on('submit', function (e) {
        e.preventDefault();
        guardarUsuario();
    });
});

function abrirModalCrear() {
    $('#modalUsuarioLabel').text('Registrar Usuario');
    $('#formUsuario')[0].reset();
    $('#usuario_id').val('');
    $('#estado').prop('checked', true);
    $('#password').prop('required', true);
    $('#id_perfil').prop('required', true);
    $('#password_required').text('(Requerido)');
    $('#alertErrores').addClass('d-none');
    $('#modalUsuario').modal('show');
}

function editarUsuario(id) {
    $.ajax({
        url: baseUrl + 'usuarios/getUsuarioById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalUsuarioLabel').text('Editar Usuario');
                $('#usuario_id').val(response.data.id_usuario);
                $('#username').val(response.data.username);
                $('#id_persona').val(response.data.id_persona);
                $('#id_perfil').val(response.data.id_perfil).prop('required', true);
                $('#password').val('').prop('required', false);
                $('#password_required').text('(Opcional)');
                $('#estado').prop('checked', response.data.estado == 1);
                $('#alertErrores').addClass('d-none');
                $('#modalUsuario').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar el usuario', 'error');
        }
    });
}

function guardarUsuario() {
    let id = $('#usuario_id').val();
    let url;
    if (id && !isNaN(id) && parseInt(id) > 0) {
        url = baseUrl + 'usuarios/editar/' + id;
    } else {
        url = baseUrl + 'usuarios/crear';
    }
    let formData = new FormData($('#formUsuario')[0]);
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
                $('#modalUsuario').modal('hide');
                tablaUsuarios.ajax.reload();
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
            Swal.fire('Error', 'No se pudo guardar el usuario', 'error');
        }
    });
}
function cambiarEstado(id) {
    $.ajax({
        url: baseUrl + 'usuarios/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                tablaUsuarios.ajax.reload();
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



// function eliminarUsuario(id) {
//     Swal.fire({
//         title: '¿Está seguro?',
//         text: "Esta acción eliminará el usuario",
//         icon: 'warning',
//         showCancelButton: true,
//         confirmButtonColor: '#3085d6',
//         cancelButtonColor: '#d33',
//         confirmButtonText: 'Sí, eliminar',
//         cancelButtonText: 'Cancelar'
//     }).then((result) => {
//         if (result.isConfirmed) {
//             $.ajax({
//                 url: baseUrl + 'usuarios/eliminar/' + id,
//                 type: 'POST',
//                 data: {
//                     [csrfToken]: csrfHash
//                 },
//                 headers: {
//                     'X-Requested-With': 'XMLHttpRequest'
//                 },
//                 success: function (response) {
//                     if (response.success) {
//                         tablaUsuarios.ajax.reload();
//                         Swal.fire('Eliminado', response.message, 'success');
//                     } else {
//                         Swal.fire('Error', response.message, 'error');
//                     }
//                 },
//                 error: function () {
//                     Swal.fire('Error', 'No se pudo eliminar el usuario', 'error');
//                 }
//             });
//         }
//     });
// }

