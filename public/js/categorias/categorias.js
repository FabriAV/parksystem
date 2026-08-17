var tablaCategorias;
$(document).ready(function () {
    tablaCategorias = $('#tablaCategorias').DataTable({
        ajax: {
            url: baseUrl + 'categorias/getData',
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
              title: 'Nombre Categoria'
            },
            { data: 'precio_parqueo',
              title: 'Precio Parqueo Por Hora'
            },
            { data: 'tolerancia_minutos',
              title: 'Tolerancia Minutos'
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
                        <button onclick="editarCategoria(${data})" class="btn btn-sm" style="background-color: #ffc107; color: #212529;" title="Editar">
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

    window.tablaCategorias = tablaCategorias;

    $('#tablaCategorias tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            tablaCategorias.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('#formCategoria').on('submit', function (e) {
        e.preventDefault();
        guardarCategoria();
    });
});

function abrirModalCrear() {
    $('#modalCategoriaLabel').text('Registrar Categoria');
    $('#formCategoria')[0].reset();
    $('#categoria_id').val('');
    $('#estado').prop('checked', true);
    $('#alertErrores').addClass('d-none');
    $('#modalCategoria').modal('show');
}

function editarCategoria(id) {
    $.ajax({
        url: baseUrl + 'categorias/getCategoriaById/' + id,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                $('#modalCategoriaLabel').text('Editar Categoria');
                $('#categoria_id').val(response.data.id_categoria);
                $('#nombre').val(response.data.nombre);
                $('#precio_parqueo').val(response.data.precio_parqueo);
                $('#tolerancia_minutos').val(response.data.tolerancia_minutos);
                $('#estado').prop('checked', response.data.estado == 1);
                $('#alertErrores').addClass('d-none');
                $('#modalCategoria').modal('show');
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'No se pudo cargar la categoría', 'error');
        }
    });
}

function guardarCategoria() {
    let id = $('#categoria_id').val();
    let url;
    if (id && !isNaN(id) && parseInt(id) > 0) {
        url = baseUrl + 'categorias/editar/' + id;
    } else {
        url = baseUrl + 'categorias/crear';
    }
    let formData = new FormData($('#formCategoria')[0]);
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
                $('#modalCategoria').modal('hide');
                tablaCategorias.ajax.reload();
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
            Swal.fire('Error', 'No se pudo guardar la categoría', 'error');
        }
    });
}
function cambiarEstado(id) {
    $.ajax({
        url: baseUrl + 'categorias/cambiarEstado/' + id,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                tablaCategorias.ajax.reload();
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
