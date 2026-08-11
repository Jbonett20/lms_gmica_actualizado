import { SweeAlert } from "../helpers/js/SweeAlert.js";

$(document).ready(function () {
    $("#sel_estudiantes").select2({
        placeholder: "Seleccione estudiantes",
        allowClear: true
    });
    $("#level").select2({
        placeholder: "Seleccione un nivel",
        allowClear: true
    });
    listar()
    document.getElementById('crearLista').addEventListener('click', (event) => {
        event.preventDefault();
        crearLista();
    });
    $('#cargos').on('change', listadoUsuarios);
    $('#cargos_edit').on('change', listadoUsuarios);

});
function listar() {
    $.ajax({
        type: "GET",
        url: "controllers/listado_estudiantes.php",
        data: {
            opcn: "listar"
        },
        dataType: "json",
        success: function (response) {
            console.log(response, 'jorge')
            pintartabla(response)
        },
        error: function (xhr, status, error) {
            console.error('Error al obtener los datos:', error);
            alert('Ocurrió un error al cargar los datos. Por favor, inténtelo de nuevo más tarde.');
        }
    });

    function pintartabla(datos) {
        let count = datos.length;
        let cant_registro = document.getElementById('totalRegistro');
        cant_registro.textContent = `Total de registros: ${count}`;

        const transformedData = datos.map(item => {
            return {
                nombre: item.nombre,
                fecha: item.fechaCreacion,
                estado: item.status_id == 1 ? 'Activa' : 'Inactiva',
                listaId: item.listaId
            };
        });


        if ($.fn.dataTable.isDataTable('#TableCurso')) {
            let table = $('#TableCurso').DataTable();
            table.clear();
            table.rows.add(transformedData);
            table.draw();
        } else {
            $('#TableCurso').DataTable({
                data: transformedData,
                orderCellsTop: true,
                fixedHeader: true,
                columns: [
                    { data: 'nombre', title: 'LISTA' },
                    { data: 'fecha', title: 'FECHA CREACION' },
                    { data: 'estado', title: 'ESTADO' },
                    {
                        data: null, title: 'OPCIONES',
                        render: function (data, type, row) {
                            return `<button class="btn  fa fa-user usuarios" style="border-radius:5px; background-color:#808080 !important" data-id="${row.listaId}" title="Ver alumnos de la lista"></button>
                                    <button class="btn btn-success fa fa-edit editar" style="border-radius:5px;" data-id="${row.listaId}" title="Editar lista"></button>
                                    <button class="btn btn-success fa fa-times eliminar" style="border-radius:5px;" data-id="${row.listaId}" title="Eliminar lista"></button>`;
                        }
                    }
                ],
                pageLength: 10,
                lengthChange: false,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
                }
            });
        }

        $(document).on('click', '.usuarios', function () {
            let listaId = $(this).data('id');
            usuarios(listaId);
        });

        $(document).on('click', '.editar', function () {
            let listaId = $(this).data('id');
            getLista(listaId);
        });

        $(document).on('click', '.eliminar', function () {
            let listaId = $(this).data('id');
            eliminar(listaId);
        });
    }




}
function crearLista() {
    // Verificar si la validación pasa
    if (validate()) {
        let form_lista = document.getElementById('form_lista');
        let formData = new FormData(form_lista);

        formData.append('opcn', 'crear');
        $.ajax({
            type: "POST",
            url: "controllers/listado_estudiantes.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                const { status, message } = response;
                if (status == 'error') {
                    SweeAlert("error", status, message)
                    return
                }
                  SweeAlert("success", status, message)
                   
                    $('#Modalprogress_bar').modal('hide');
                    form_lista.reset();
                    listar();
       
            },
            error: function (xhr, status, error) {
                console.error('Error al enviar los datos:', error);
                alert('Ocurrió un error al crear la lista. Inténtelo de nuevo.');
            }
        });
    }
}


// Función de validación
function validate() {
    let name = document.getElementById("name").value;
    let estudiantes = document.getElementById("sel_estudiantes").selectedOptions;

    if (name.trim() === "") {
        alert("Por favor, llene el campo Nombre.");
        return false;
    }

    if (estudiantes.length === 0) {
        alert("Por favor, seleccione al menos un estudiante.");
        return false;
    }

    return true;
}



async function getLista(listaId) {
    try {

        let response = await fetch("controllers/listado_estudiantes.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                opcn: 'getListas',
                listaId: listaId
            })
        });
        if (!response.ok) {
            throw new Error('Error al obtener los datos de la lista.');
        }

        const data = await response.json();

        if (data && data.lista) {
            const lista = data.lista;
            document.getElementById("lista_id").value = lista.listaId;
            document.getElementById("name_edit").value = lista.nombre;
            const estudiantesSelect = document.getElementById("sel_estudiantes_edit");
            estudiantesSelect.innerHTML = '';
            data.estudiantes.forEach(est => {
                let option = new Option(est.estudiante, est.user_id);


                if (data.estudiantesEnLista.includes(est.user_id)) {
                    option.selected = true;
                }

                estudiantesSelect.appendChild(option);
            });

            $('#sel_estudiantes_edit').select2({
                placeholder: "Selecciona estudiantes",
                allowClear: true
            });

            const trayectoriasSelect = document.getElementById("cargos_edit");
            trayectoriasSelect.innerHTML = '';
            data.trayectorias.forEach(trayectoria => {
                let option = new Option(trayectoria.charge, trayectoria.charge_id);
                trayectoriasSelect.appendChild(option);
            });


            $('#cargos_edit').val(lista.cargos_id).trigger('change');

            const nivelesSelect = document.getElementById("level_edit");
            nivelesSelect.innerHTML = '';
            data.niveles.forEach(nivel => {
                let option = new Option(nivel.level, nivel.level_id);
                nivelesSelect.appendChild(option);
            });
            $('#level_edit').val(lista.level_id).trigger('change');

            const estado = document.getElementById("status_id_edit");
            estado.value = lista.status_id;


            $('#ModalEditLista').modal('show');

        } else {
            throw new Error('Datos de la lista no encontrados.');
        }

    } catch (error) {
        console.error('Error en la edición:', error);
        alert('Ocurrió un error al cargar los detalles para la edición.');
    }
}

document.getElementById('guardarLista_edit').addEventListener('click', (event) => {
    event.preventDefault();
    ActualizarLista();
});

function ActualizarLista() {
    // Verificar si la validación pasa
    if (validate_edit()) {
        let form_lista = document.getElementById('form_lista_edit');
        let formData = new FormData(form_lista);

        formData.append('opcn', 'editar');
        $.ajax({
            type: "POST",
            url: "controllers/listado_estudiantes.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                const { status, message } = response;
                if (status == 'error') {
                    SweeAlert("error", status, message)
                    return
                }
                 
                SweeAlert("success", status, message)
                    $('#ModalEditLista').modal('hide');
                   
                    form_lista.reset();
                    listar();
             
            },
            error: function (xhr, status, error) {
                console.error('Error al enviar los datos:', error);
                alert('Ocurrió un error al actualizar la lista. Inténtelo de nuevo.');
            }
        });
    }
}

// Función de validación
function validate_edit() {
    let name = document.getElementById("name_edit").value;
    let estudiantes = document.getElementById("sel_estudiantes_edit").selectedOptions;

    if (name.trim() === "") {
        alert("Por favor, llene el campo Nombre.");
        return false;
    }

    if (estudiantes.length === 0) {
        alert("Por favor, seleccione al menos un estudiante.");
        return false;
    }

    return true;
}
function usuarios(listaId) {
    $.ajax({
        type: "POST",
        url: "controllers/listado_estudiantes.php",
        data: {
            opcn: "getUsuariosPorLista",
            listaId: listaId
        },
        dataType: "json",
        success: function(response) {
            mostrarUsuariosModal(response.usuarios, response.nombreLista);
            console.log(response, 'usuarios');
        },
        error: function(xhr, status, error) {
            console.error('Error al obtener los usuarios:', error);
            alert('Ocurrió un error al cargar los usuarios. Por favor, inténtelo de nuevo.');
        }
    });
}


function mostrarUsuariosModal(usuarios, nombreLista) {
    const modalBody = $('#usuariosModal .table-body'); 
    modalBody.empty(); 

    const modalTitle = $('#usuariosModalLabel');
    console.log(`Cambiando el título del modal a: Lista de Usuarios - ${nombreLista}`); 
    modalTitle.text(`Lista de Usuarios - ${nombreLista}`);

    usuarios.forEach(usuario => {
        const userRow = `
            <tr>
                <td>${usuario.first_name} ${usuario.last_name}</td>
                <td>${usuario.identification}</td>
                <td>${usuario.email}</td>
                <td>${usuario.phone}</td>
                <td>${usuario.headquarter}</td>
                <td>${usuario.dealer}</td>
            </tr>
        `;
        modalBody.append(userRow); 
    });

    $('#usuariosModal').modal('show');
}
function eliminar(listaId) {
    // Confirmar eliminación
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡Esta acción no se puede deshacer!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: "#9b9b9b", 
        cancelButtonColor: "#FF0000",
        didOpen: () => {
         
            const swalIcon = document.querySelector('.swal2-icon.swal2-warning');
            if (swalIcon) {
                swalIcon.style.color = '#808080';
                swalIcon.style.borderColor = '#808080';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: "controllers/listado_estudiantes.php",
                data: {
                    opcn: "eliminar",  
                    listaId: listaId   
                },
                success: function (response) {
                    const { status, message } = response;
                    if (status === 'error') {
                        SweeAlert("error", status, message);
                    } else {
                        
                        SweeAlert("success", status, message)
                        listar(); 
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error al eliminar la lista:', error);
                    alert('Ocurrió un error al eliminar la lista. Inténtelo de nuevo.');
                }
            });
        }
    });
}

function listadoUsuarios() {
    let chargeId = document.getElementById('cargos').value;
    let estudiantes = document.getElementById('sel_estudiantes');
    estudiantes.innerHTML = '';
    $('#sel_estudiantes').val(null).trigger('change');

    if (!chargeId) return; 

    $.ajax({
        type: "POST",
        url: "controllers/listado_estudiantes.php",
        data: {
            opcn: "estudiantesCharges",  
            chargeId: chargeId
        },
        dataType: "json",
        success: function (response) {
            if (Array.isArray(response)) {
                response.forEach(element => {
                    let option = document.createElement("option");
                    option.value = element.user_id;
                    option.text = element.estudiante;
                    estudiantes.appendChild(option);
                });
            } else {
                console.warn("Respuesta inesperada del servidor:", response);
            }
        },
        error: function (xhr, status, error) {
            console.error('Error al cargar estudiantes:', error);
            alert('Ocurrió un error al cargar los estudiantes. Inténtelo de nuevo.');
        }
    });
}



