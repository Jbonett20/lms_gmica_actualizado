$(function () {
    var oMemTable = $('#TableData').dataTable({
        "bProcessing": true,
        "bServerSide": true,
        "sAjaxSource": "controllers/cargos.php?action=getElementsAjax",
        "sPaginationType": "bootstrap",
        "sDom": "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
        "aaSorting": [[0, "asc"]],
        "sScrollX": "100%",
        "sScrollXInner": "100%",
        "bScrollCollapse": true,
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ Registros por pagina",
            "sZeroRecords": "No hay registros",
            "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando 0 to 0 of 0 registros",
            "sInfoFiltered": "",
            "sEmptyTable": "No hay registros",
            "sSearch": "Buscar",
            "oPaginate": {
                "sNext": "Siguiente",
                "sPrevious": "Anterior",
                "sFirst": "Inicio",
                "sLast": "Fin"
            }
        }
    });
});
$(document).ready(function () {
    // Select Placeholders
    $("#estado").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });

    $("#group_id").select2({
        placeholder: "Seleccione un grupo",
        allowClear: true
    });

    $("#categoria").select2({
        placeholder: "Seleccione una categoria",
        allowClear: true
    });

    $("#escuela").select2({
        placeholder: "Seleccione una escuela",
        allowClear: true
    });

});

$("#formulario_data").submit(function (event) {
    if (valida()) {
        if ($('#opcn').val() == "crear") {
            Operacion('Crear');
        } else if ($('#opcn').val() == "editar") {
            Operacion('Actualizar');
        } else {
            notyfy({
                text: 'No se ha logrado completar la operación',
                type: 'error' // alert|error|success|information|warning|primary|confirm
            });
        }

    }
    event.preventDefault();
});

$("#retornaElemento").click(function () {
    window.location = "cargos.php";
});

function valida() {
    var valid = 0;
    $('#nombre').css("border-color", "#efefef");
    var valid = 0;
    if ($('#nombre').val() == "") {
        $('#nombre').css("border-color", "#b94a48");
        valid = 1;
    }
    if (valid == 0) {
        if (confirm('¿Esta seguro de ejecutar esta instrucción?')) {
            return true;
        } else {
            notyfy({
                text: 'ha cancelado la operación',
                type: 'information' // alert|error|success|information|warning|primary|confirm
            });
            return false;
        }
    } else {
        notyfy({
            text: 'Por favor verifíque la información que esta pendiente',
            type: 'warning' // alert|error|success|information|warning|primary|confirm
        });
    }
}

function Operacion(msg) {
    $.ajax({
        url: 'controllers/cargos.php',
        data: $('#formulario_data').serialize(),
        type: 'post',
        dataType: "json",
        success: function (data) {
            var res0 = data.resultado;
            if (res0 == "SI") {
                notyfy({
                    text: 'La operación ha sido completada satisfactoriamente',
                    type: 'success' // alert|error|success|information|warning|primary|confirm
                });
            } else {
                notyfy({
                    text: 'No se ha logrado ' + msg + ' la información, por favor confirme su conexión y realicela nuevamente',
                    type: 'error' // alert|error|success|information|warning|primary|confirm
                });
            }
        }
    });
}
function ajustarNiveles(id_charges) {
    levelAll(id_charges);
    const modal_level = document.querySelector("#charges_level");
    modal_level.style.display = 'block'; // Mostrar el modal
}

// Ocultar el modal de niveles 
const btnCerrar = document.getElementById('cerrar_modl_level');
btnCerrar.addEventListener('click', () => {
    const modalLevel = document.getElementById('charges_level');
    modalLevel.style.display = 'none';
});

function levelAll(id_cha_level) {
    const datos = {
        opcn: 'listar',
        id_charges: id_cha_level
    };

    $.ajax({
        url: 'controllers/cargos_level.php',
        data: datos,
        type: 'POST',
        dataType: "json",
        success: function (data) {
            const levels = data.levels;
            const cargos = data.charges;
            const modalBody = document.querySelector("#charges_level .modal-body");
            modalBody.innerHTML = '';

            const table = document.createElement('table');
            table.className = 'table table-striped';

            const header = document.createElement('thead');
            header.innerHTML = `
                <tr>
                    <td>Nivel</td>
                    <th>Nombre Personalizado</th>
                </tr>
            `;
            table.appendChild(header);

            const body = document.createElement('tbody');

            if (cargos && cargos.length > 0) {
                cargos.forEach(charge => {
                    const level = levels.find(l => l.level_id === charge.level_id);
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="nivel">${level ? level.level : 'Desconocido'}</td>
                        <td>
                            <input type="text" value="${charge.personalizado}" class="form-control" data-level-id="${charge.level_id}">
                            <input type="hidden" value="${id_cha_level}" class="form-control" data-charge-id="${charge.charge_id}">
                        </td>
                    `;
                    body.appendChild(row);
                });
            } else {
                levels.forEach(level => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="nivel">${level.level}</td>
                        <td>
                            <input type="text" value="" class="form-control" data-level-id="${level.level_id}">
                            <input type="hidden" value="${id_cha_level}" class="form-control" data-charge-id="${level.level_id}">
                        </td>
                    `;
                    body.appendChild(row);
                });
            }

            table.appendChild(body);
            modalBody.appendChild(table);
        },
        error: function (xhr, status, error) {
            console.error('Error en la petición AJAX:', error);
        }
    });
}



document.getElementById('guardar_cambios').addEventListener('click', () => {
    const inputsTexto = document.querySelectorAll('#charges_level .modal-body input[type="text"]');
    const inputsOcultos = document.querySelectorAll('#charges_level .modal-body input[type="hidden"]');
    const cambios = {};

    inputsTexto.forEach((input, index) => {
        const levelId = input.dataset.levelId;
        const hiddenInput = inputsOcultos[index];
        const chargeId = hiddenInput.dataset.chargeId;
        const originalLevelName = document.querySelector(`#charges_level .modal-body tr:nth-child(${index + 1}) td:first-child`).textContent;

        cambios[levelId] = {
            nombrePersonalizado: input.value.trim() === '' ? originalLevelName : input.value,
            idChaLevel: hiddenInput.value,
            nivelId: levelId
        };
    });
    Swal.fire({
        title: '¿Está seguro de que desea guardar los cambios?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#808080',
        cancelButtonColor: '#808080',
        confirmButtonText: 'Sí, guardar cambios',
        cancelButtonText: 'No, cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const datos = {
                opcn: 'establecer',
                data: cambios
            };

            $.ajax({
                url: 'controllers/cargos_level.php',
                data: datos,
                type: 'POST',
                dataType: "json",
                success: function (data) {
                    if (data.status === 'success') {
                        Swal.fire({
                            title: 'Cambios guardados correctamente',
                            icon: 'success',
                            confirmButtonColor: '#808080'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: data.message,
                            icon: 'error',
                            confirmButtonColor: '#808080'
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error en la petición AJAX al guardar cambios:', error);
                    Swal.fire({
                        title: 'Error al guardar los cambios',
                        icon: 'error',
                        confirmButtonColor: '#808080'
                    });
                }
            });

            console.log('Cambios a guardar:', cambios);
        }
    });
});


