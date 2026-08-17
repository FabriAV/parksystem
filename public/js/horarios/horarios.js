var tablaPeriodos;
var tablaHorarios;
var periodoSeleccionado = null;

$(document).ready(function () {
    inicializarTablaPeriodos();
    inicializarTablaHorarios();

    $('#formPeriodo').on('submit', function (e) {
        e.preventDefault();
        guardarPeriodo();
    });

    $('#formHorario').on('submit', function (e) {
        e.preventDefault();
        guardarHorario();
    });
});

function inicializarTablaPeriodos() {
    tablaPeriodos = $('#tablaPeriodos').DataTable({
        ajax: {
            url: baseUrl + 'periodos/getData',
            type: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            data: { [csrfToken]: csrfHash },
            dataSrc: 'data'
        },
        columns: [
            { data: 'nombre_periodo', title: 'Período' },
            {
                data: 'creado_el',
                title: 'Fecha de creación',
                className: 'text-center',
                render: data => data ? new Date(data).toLocaleDateString('es-ES') : ''
            },
            {
                data: 'acciones',
                title: 'Acciones',
                className: 'text-center',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    const disabled = row.editable ? '' : 'disabled';
                    const title = row.editable ? 'Editar' : 'Período finalizado';
                    return `<button type="button" ${disabled}
                        onclick="event.stopPropagation(); editarPeriodo(${data})"
                        class="btn btn-sm" style="background:#ffc107;color:#212529" title="${title}">
                        <i class="fas fa-pencil-alt"></i></button>`;
                }
            }
        ],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json' },
        responsive: true,
        order: [[0, 'desc']]
    });

    $('#tablaPeriodos tbody').on('click', 'tr', function () {
        const periodo = tablaPeriodos.row(this).data();
        if (!periodo) return;

        tablaPeriodos.$('tr.selected').removeClass('selected');
        $(this).addClass('selected');

        periodoSeleccionado = {
            id: periodo.id_periodo,
            nombre: periodo.nombre_periodo,
            editable: periodo.editable === true || periodo.editable == 1
        };

        $('#btnNuevoHorario').prop('disabled', !periodoSeleccionado.editable);
        cargarHorariosPorPeriodo(periodoSeleccionado.id, periodoSeleccionado.nombre);
    });
}

function inicializarTablaHorarios() {
    tablaHorarios = $('#tablaHorarios').DataTable({
        data: [],
        columns: [
            { data: 'tipo_horario_nombre', title: 'Tipo de horario' },
            { data: 'nombre_completo', title: 'Usuario' },
            { data: 'hora_inicio', title: 'Hora de inicio', className: 'text-center' },
            { data: 'hora_final', title: 'Hora final', className: 'text-center' },
            {
                data: 'acciones',
                title: 'Acciones',
                className: 'text-center',
                orderable: false,
                searchable: false,
                render: function (data) {
                    const editable = periodoSeleccionado && periodoSeleccionado.editable;
                    const disabled = editable ? '' : 'disabled';
                    const title = editable ? 'Editar' : 'Período finalizado';
                    return `<button type="button" ${disabled}
                        onclick="event.stopPropagation(); editarHorario(${data})"
                        class="btn btn-sm" style="background:#ffc107;color:#212529" title="${title}">
                        <i class="fas fa-pencil-alt"></i></button>`;
                }
            }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json',
            emptyTable: 'Este período no tiene horarios registrados'
        },
        responsive: true,
        order: [[2, 'asc']]
    });
}

function cargarHorariosPorPeriodo(idPeriodo, nombrePeriodo) {
    $('#nombrePeriodoSeleccionado').text(nombrePeriodo);

    $.ajax({
        url: baseUrl + 'horarios/getHorarioByPeriodo/' + idPeriodo,
        type: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (response) {
            const datos = response.success && Array.isArray(response.data) ? response.data : [];
            tablaHorarios.clear().rows.add(datos).draw();
        },
        error: function (xhr) {
            tablaHorarios.clear().draw();
            console.error(xhr.responseText);
            Swal.fire('Error', 'No se pudieron cargar los horarios', 'error');
        }
    });
}

function abrirModalPeriodo() {
    $('#modalPeriodoLabel').text('Registrar Período');
    $('#formPeriodo')[0].reset();
    $('#periodo_id').val('');
    $('#alertErroresPeriodo').addClass('d-none').html('');
    $('#modalPeriodo').modal('show');
}

function editarPeriodo(id) {
    $.ajax({
        url: baseUrl + 'periodos/getPeriodoById/' + id,
        type: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (response) {
            if (!response.success) return Swal.fire('Error', response.message, 'error');
            if (!response.data.editable) {
                return Swal.fire('Información', 'No se puede editar un período pasado', 'info');
            }
            $('#modalPeriodoLabel').text('Editar Período');
            $('#periodo_id').val(response.data.id_periodo);
            $('#periodo').val(response.data.periodo);
            $('#alertErroresPeriodo').addClass('d-none').html('');
            $('#modalPeriodo').modal('show');
        },
        error: () => Swal.fire('Error', 'No se pudo cargar el período', 'error')
    });
}

function guardarPeriodo() {
    const id = $('#periodo_id').val();
    const url = id && parseInt(id) > 0 ? baseUrl + 'periodos/editar/' + id : baseUrl + 'periodos/crear';
    const formData = new FormData($('#formPeriodo')[0]);
    formData.append(csrfToken, csrfHash);

    enviarFormulario(url, formData, 'alertErroresPeriodo', function (response) {
        $('#modalPeriodo').modal('hide');
        tablaPeriodos.ajax.reload(null, false);
        Swal.fire('Éxito', response.message, 'success');
    }, 'No se pudo guardar el período');
}

function abrirModalHorario() {
    if (!periodoSeleccionado || !periodoSeleccionado.editable) {
        return Swal.fire('Información', 'Selecciona un período actual o futuro', 'info');
    }
    $('#modalHorarioLabel').text('Registrar Horario');
    $('#formHorario')[0].reset();
    $('#horario_id').val('');
    $('#horario_periodo_id').val(periodoSeleccionado.id);
    $('#modalNombrePeriodo').text(periodoSeleccionado.nombre);
    $('#alertErroresHorario').addClass('d-none').html('');
    $('#modalHorario').modal('show');
}

function editarHorario(id) {
    if (!periodoSeleccionado || !periodoSeleccionado.editable) return;
    $.ajax({
        url: baseUrl + 'horarios/getHorarioById/' + id,
        type: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (response) {
            if (!response.success) return Swal.fire('Error', response.message, 'error');
            const horario = response.data;
            $('#modalHorarioLabel').text('Editar Horario');
            $('#horario_id').val(horario.id_horario);
            $('#horario_periodo_id').val(horario.id_periodo);
            $('#modalNombrePeriodo').text(periodoSeleccionado.nombre);
            $('#idTipoHorario').val(horario.id_tipo_horario);
            $('#idUsuarioHorario').val(horario.id_usuario);
            $('#horaInicio').val((horario.hora_inicio || '').substring(0, 5));
            $('#horaFinal').val((horario.hora_final || '').substring(0, 5));
            $('#alertErroresHorario').addClass('d-none').html('');
            $('#modalHorario').modal('show');
        },
        error: () => Swal.fire('Error', 'No se pudo cargar el horario', 'error')
    });
}

function guardarHorario() {
    if (!periodoSeleccionado || !periodoSeleccionado.editable) return;
    const id = $('#horario_id').val();
    const url = id && parseInt(id) > 0 ? baseUrl + 'horarios/editar/' + id : baseUrl + 'horarios/crear';
    const formData = new FormData($('#formHorario')[0]);
    formData.set('id_periodo', periodoSeleccionado.id);
    formData.append(csrfToken, csrfHash);

    enviarFormulario(url, formData, 'alertErroresHorario', function (response) {
        $('#modalHorario').modal('hide');
        cargarHorariosPorPeriodo(periodoSeleccionado.id, periodoSeleccionado.nombre);
        Swal.fire('Éxito', response.message, 'success');
    }, 'No se pudo guardar el horario');
}

function enviarFormulario(url, formData, idAlerta, alCompletar, mensajeError) {
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (response) {
            if (response.success) return alCompletar(response);
            if (response.errors) return mostrarErrores(idAlerta, response.errors);
            Swal.fire('Error', response.message || mensajeError, 'error');
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire('Error', mensajeError, 'error');
        }
    });
}

function mostrarErrores(idAlerta, errors) {
    let contenido = '<ul class="mb-0">';
    for (const campo in errors) contenido += '<li>' + errors[campo] + '</li>';
    contenido += '</ul>';
    $('#' + idAlerta).html(contenido).removeClass('d-none');
}
