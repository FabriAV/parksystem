var tablaPerfilesPermisos;
var tablaPermisos;
var perfilSeleccionado = null;

$(document).ready(function () {
    inicializarTablaPerfilesPermisos();
    inicializarTablaPermisos();

    const primeraFila = $('#tablaPerfilesPermisos tbody tr').first();
    if (primeraFila.length) {
        seleccionarPerfil(primeraFila);
    }
});

function inicializarTablaPerfilesPermisos() {
    tablaPerfilesPermisos = $('#tablaPerfilesPermisos').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json',
            emptyTable: 'No hay perfiles activos'
        },
        paging: false,
        info: false,
        searching: false,
        ordering: false,
        responsive: true
    });

    $('#tablaPerfilesPermisos tbody').on('click', 'tr', function () {
        seleccionarPerfil($(this));
    });
}

function seleccionarPerfil(fila) {
    const idPerfil = fila.data('id-perfil');
    const nombrePerfil = fila.find('td').first().text().trim();

    if (!idPerfil) return;

    $('#tablaPerfilesPermisos tbody tr').removeClass('selected');
    fila.addClass('selected');

    perfilSeleccionado = {
        id: idPerfil,
        nombre: nombrePerfil
    };

    cargarPermisosPorPerfil(idPerfil, nombrePerfil);
}

function inicializarTablaPermisos() {
    tablaPermisos = $('#tablaPermisos').DataTable({
        data: [],
        columns: [
            {
                data: 'nombre',
                render: function (data, type, row) {
                    const cantidad = Array.isArray(row.submodulos)
                        ? row.submodulos.length
                        : 0;

                    return `
                        <span class="font-weight-bold">
                            <i class="fas fa-chevron-right mr-2 icono-detalle"></i>
                            ${escaparHtml(data)}
                        </span>
                        <small class="text-muted ml-1">(${cantidad})</small>
                    `;
                }
            },
            
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json',
            emptyTable: 'Selecciona un perfil para ver sus permisos'
        },
        paging: false,
        info: false,
        searching: false,
        ordering: false,
        responsive: true
    });

    $('#tablaPermisos tbody').on('click', 'tr', function (event) {
        if ($(event.target).closest('.toggle-switch').length) return;

        const filaHtml = $(this).closest('tr');
        const fila = tablaPermisos.row(filaHtml);
        if (!fila.data()) return;

        const icono = filaHtml.find('.icono-detalle');

        if (fila.child.isShown()) {
            fila.child.hide();
            filaHtml.removeClass('shown');
            icono.removeClass('fa-chevron-down').addClass('fa-chevron-right');
        } else {
            fila.child(crearDetalleSubmodulos(fila.data())).show();
            filaHtml.addClass('shown');
            icono.removeClass('fa-chevron-right').addClass('fa-chevron-down');
        }
    });
}

function cargarPermisosPorPerfil(idPerfil, nombrePerfil) {
    $('#nombrePerfilSeleccionado').text(nombrePerfil);

    $.ajax({
        url: baseUrl + 'permisos/getPermisosByPerfil/' + idPerfil,
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (!response.success) {
                tablaPermisos.clear().draw();
                Swal.fire('Error', response.message, 'error');
                return;
            }

            const modulos = Array.isArray(response.modulos)
                ? response.modulos
                : [];
            const submodulos = Array.isArray(response.submodulos)
                ? response.submodulos
                : [];

            modulos.forEach(function (modulo) {
                modulo.submodulos = submodulos.filter(function (submodulo) {
                    return submodulo.id_modulo == modulo.id_modulo;
                });
            });

            tablaPermisos.clear();
            tablaPermisos.rows.add(modulos).draw();
        },
        error: function (xhr) {
            tablaPermisos.clear().draw();
            console.error(xhr.responseText);
            Swal.fire('Error', 'No se pudieron cargar los permisos', 'error');
        }
    });
}

function crearDetalleSubmodulos(modulo) {
    const submodulos = Array.isArray(modulo.submodulos)
        ? modulo.submodulos
        : [];

    if (!submodulos.length) {
        return '<div class="detalle-submodulos text-muted">Este módulo no tiene submódulos.</div>';
    }

    let filas = '';

    submodulos.forEach(function (submodulo) {
        filas += `
            <tr>
                <td>${escaparHtml(submodulo.nombre)}</td>
                <td class="text-center">${crearToggleSubmodulo(submodulo)}</td>
            </tr>
        `;
    });

    return `
        <div class="detalle-submodulos">
            <table class="table table-sm table-borderless">
                <thead>
                    <tr>
                        <th>Submódulo</th>
                        <th class="text-center">Ver</th>
                    </tr>
                </thead>
                <tbody>${filas}</tbody>
            </table>
        </div>
    `;
}

function crearToggleSubmodulo(submodulo) {
    const checked = submodulo.puede_ver == 1 ? 'checked' : '';

    return `
        <label class="toggle-switch mb-0">
            <input type="checkbox" ${checked}
                onchange="cambiarEstadoSubmodulo(${submodulo.id_submodulo})">
            <span class="toggle-slider"></span>
        </label>
    `;
}

function cambiarEstadoSubmodulo(idSubmodulo) {
    if (!perfilSeleccionado) return;

    actualizarPermiso(
        'permisos/cambiarEstadoSubmodulo/'
        + perfilSeleccionado.id + '/'
        + idSubmodulo
    );
}

function actualizarPermiso(ruta) {
    $.ajax({
        url: baseUrl + ruta,
        type: 'POST',
        data: {
            [csrfToken]: csrfHash
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function (response) {
            if (response.success) {
                cargarPermisosPorPerfil(
                    perfilSeleccionado.id,
                    perfilSeleccionado.nombre
                );
                Swal.fire('Éxito', response.message, 'success');
            } else {
                cargarPermisosPorPerfil(
                    perfilSeleccionado.id,
                    perfilSeleccionado.nombre
                );
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function (xhr) {
            cargarPermisosPorPerfil(
                perfilSeleccionado.id,
                perfilSeleccionado.nombre
            );
            console.error(xhr.responseText);
            Swal.fire('Error', 'No se pudo actualizar el permiso', 'error');
        }
    });
}

function escaparHtml(valor) {
    return $('<div>').text(valor ?? '').html();
}
