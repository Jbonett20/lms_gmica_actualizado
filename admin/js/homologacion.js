$(document).ready(function () {
    cargarUsuarios();
    cargarHomologados();

    $('#selectUsuarios').select2({
        placeholder: "Seleccione uno o varios usuarios",
        allowClear: true,
        width: 'resolve'  // <- Esto respeta el ancho del contenedor padre
    });
});

// Variable global para guardar todos los usuarios
let todosLosUsuarios = [];

function cargarUsuarios() {
    let params = new URLSearchParams(window.location.search);
    let courseId = params.get('id');
    $.ajax({
        url: 'controllers/homologacion.php',
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: 'listarUsuarios',
                id: courseId,
         }
    })
        .done(function (data) {
            console.log(data, "Usuarios cargados");
            
            // Guardar todos los usuarios globalmente
            todosLosUsuarios = data;
            
            var $select = $('#selectUsuarios');
            let selectPais = $('#selectPais');
            selectPais.empty();
            $select.empty();

            if (data.length === 0) {
                $select.append('<option value="" disabled>No hay usuarios disponibles</option>');
            } else {
                // Obtener países únicos de los usuarios disponibles
                let paisesUnicos = {};
                data.forEach(function (usuario) {
                    if (!paisesUnicos[usuario.pais]) {
                        paisesUnicos[usuario.pais] = usuario.region;
                    }
                });
                
                // Agregar opción "Todos" al select de países
                selectPais.append('<option value="todos">Todos los países</option>');
                
                // Agregar solo los países que tienen usuarios
                Object.keys(paisesUnicos).forEach(function(pais) {
                    selectPais.append('<option value="' + pais + '">' + paisesUnicos[pais] + '</option>');
                });
                
                // Cargar todos los usuarios inicialmente
                cargarUsuariosFiltrados('todos');
            }

            $select.trigger('change');
        })
        .fail(function () {
            console.error("Error al cargar los usuarios.");
        });
}

// Función para cargar usuarios filtrados por país
function cargarUsuariosFiltrados(paisSeleccionado) {
    let $select = $('#selectUsuarios');
    
    // Destruir Select2 temporalmente
    $select.select2('destroy');
    
    // Limpiar opciones
    $select.empty();
    
    // Filtrar y agregar usuarios
    let usuariosFiltrados = todosLosUsuarios.filter(function(usuario) {
        return paisSeleccionado === 'todos' || usuario.pais == paisSeleccionado;
    });
    
    usuariosFiltrados.forEach(function (usuario) {
        $select.append('<option value="' + usuario.user_id + '" data-pais="' + usuario.pais + '">' + usuario.first_name + ' ' + usuario.last_name + ' - ' + usuario.region + '</option>');
    });
    
    // Reinicializar Select2
    $select.select2({
        placeholder: "Seleccione uno o varios usuarios",
        allowClear: true,
        width: 'resolve'
    });
}

// Evento para filtrar usuarios por país
$('#selectPais').on('change', function() {
    let paisSeleccionado = $(this).val();
    cargarUsuariosFiltrados(paisSeleccionado);
});

function cargarHomologados() {
    let params = new URLSearchParams(window.location.search);
    let courseId = params.get('id');

    $.ajax({
        url: 'controllers/homologacion.php',
        type: 'POST',
        dataType: 'json',
        data: {
            id: courseId,
            opcn: 'listarHomologados'
        },
        success: function (response) {
            const tbody = $('#TableData tbody');
            tbody.empty(); // Limpia la tabla antes de llenar

            if (response.length === 0) {
                tbody.append('<tr><td colspan="3" class="text-center">No hay datos</td></tr>');
            } else {
                response.forEach(function (item) {
                    const row = `
                                <tr>
                                    <td class="text-center">${item.nombre}</td>
                                    <td class="text-center">${item.identification}</td>
                                    <td class="text-center">${item.email}</td>
                                </tr>`;
                    tbody.append(row);
                });
            }
        },
        error: function (xhr, status, error) {
            console.error("Error en AJAX:", error);
        }
    });
}


$('#btnEnviarUsuarios').on('click', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const invitation_id = urlParams.get('id');
    const usuarios = $('#selectUsuarios').val();

    if (!invitation_id || usuarios.length === 0) {
        alert("Faltan datos: ID o usuarios.");
        return;
    }

    $.ajax({
        url: 'controllers/homologacion.php',
        method: 'POST',
        data: {
            opcn: 'asignarUsuariosAModulo',
            invitation_id: invitation_id,
            usuarios: usuarios
        },
        success: function (response) {
            const res = JSON.parse(response);
            alert(res.mensaje);
            cargarHomologados();
        },
        error: function () {
            alert("Error al enviar los datos.");
        }
    });
});

// $(function() {
//     var oMemTable = $('#TableData').dataTable({
//         "bProcessing": true,
//         "bServerSide": true,
//         "sAjaxSource": "controllers/homologacion.php?action=getElementsAjax",
//         "sPaginationType": "bootstrap",
//         "sDom": "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
//         "aaSorting": [[ 8, "desc" ]],
//         "sScrollX": "100%",
//         "sScrollXInner": "100%",
//         "bScrollCollapse": true,
//         "oLanguage": {
//             "sLengthMenu": "Mostrando _MENU_ Registros por página",
//             "sZeroRecords": "No hay registros",
//             "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
//             "sInfoEmpty": "Mostrando 0 to 0 of 0 registros",
//             "sInfoFiltered": "",
//             "sEmptyTable": "No hay registros",
//             "sSearch": "Buscar",
//             "oPaginate":{
//                 "sNext" : "Siguiente",
//                 "sPrevious" : "Anterior",
//                 "sFirst" : "Inicio",
//                 "sLast" : "Fin"
//             }
//         }
//     });
// });