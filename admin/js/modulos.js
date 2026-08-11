$(function () {
    var oMemTable = $('#TableData').dataTable({
        "bProcessing": true,
        "bServerSide": true,
        "sAjaxSource": "controllers/modulos.php?action=getElementsAjax",
        "sPaginationType": "bootstrap",
        "sDom": "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
        "aaSorting": [[7, "desc"]],
        "sScrollX": "100%",
        "sScrollXInner": "100%",
        "bScrollCollapse": true,
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ Registros por página",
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
    // Evento change para #course_id
    $("#course_id").on('change', function () {
        // Obtener las tres primeras letras de la opción seleccionada
        let selectedOption = $(this).find(":selected").text().substring(0, 3);
        option = '<option value="' + selectedOption + '">' + selectedOption + '</option>';
        $("#type").html(option);
        // Mostrar todas las opciones en #type
        $("#type option").show();

        // Filtrar las opciones en #type según las tres primeras letras
        $("#type option").each(function () {
            var optionText = $(this).text().substring(0, 3);
            $(this).prop("disabled", optionText !== selectedOption);
        });
        guardarInformacion()
        //    // Obtén el elemento select por su ID
        //     let selectElement = document.getElementById('type');

        //     // Obtén todas las opciones dentro del select
        //     let options = selectElement.options;

        //     // Crea un array para almacenar los valores de las opciones
        //     let valuesArray = [];

        //     // Recorre todas las opciones y agrega sus valores al array
        //     for (let i = 0; i < options.length; i++) {
        //         valuesArray.push(options[i].value);
        //     }

        // Ahora, valuesArray contiene los valores de todas las opciones en el select
        //console.log(valuesArray);

        // Ocultar las opciones no seleccionadas
        $("#type option:not(:selected)").hide();

        // Seleccionar la primera opción disponible en #type
        $("#type").val($("#type option:enabled:first").val()).trigger('change.select2');
    });



    // Select Placeholders
    $("#status_id").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
    $("#course_id").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
    $("#type").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
});

$("#formulario_data").submit(function (event) {
    if (valida()) {
        if ($('#opcn').val() == "crear") {
            guardarInformacion();
            Operacion('Crear');

        } else if ($('#opcn').val() == "editar") {
            guardarInformacion();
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
    window.location = "modulos.php";
});

function valida() {
    var valid = 0;
    $('#module').css("border-color", "#efefef");
    $('#duration_time').css("border-color", "#efefef");
    $('#course_id').css("border-color", "#efefef");
    $('#minimum_obtain').css("border-color", "#efefef");

    if ($('#course_id').val() == "") {
        $('#course_id').css("border-color", "#b94a48");
        var select2Choice = document.querySelector('.select2-container .select2-choice');
        select2Choice.style.borderColor = '#b94a48';
        valid = 2;
    }
    if ($('#module').val() == "") {
        $('#module').css("border-color", "#b94a48");
        valid = 1;
    }
    if ($('#duration_time').val() == "") {
        $('#duration_time').css("border-color", "#b94a48");
        valid = 1;
    }
    if ($('#minimum_obtain').val() == "") {
        $('#minimum_obtain').css("border-color", "#b94a48");
        valid = 1;
    }
    if (valid == 0) {
        // Eliminado el confirm
        return true;
    } else {
        SweetAlerMessages("info", "Alerta", "Verifique la información ingresada");
    }

    if (valid == 2) {
        SweetAlerMessages("info", "Alerta", "Seleccione un curso válido");
    }
}


function valida_old() {
    var valid = 0;
    $('#module').css("border-color", "#efefef");
    //$('#code').css( "border-color", "#efefef" );
    $('#duration_time').css("border-color", "#efefef");
    $('#course_id').css("border-color", "#efefef");
    $('#minimum_obtain').css("border-color", "#efefef");
    var valid = 0;
    if ($('#course_id').val() == "") {
        $('#course_id').css("border-color", "#b94a48");
        var select2Choice = document.querySelector('.select2-container .select2-choice');

        // Agregar la regla CSS al estilo del elemento
        select2Choice.style.borderColor = '#b94a48';
        console.log("hola")
        valid = 2;
    }
    if ($('#module').val() == "") {
        $('#module').css("border-color", "#b94a48");
        valid = 1;
    }
    /*if($('#code').val() == ""){
        $('#code').css( "border-color", "#b94a48" );
        valid = 1;
    }*/
    if ($('#duration_time').val() == "") {
        $('#duration_time').css("border-color", "#b94a48");
        valid = 1;
    }
    if ($('#minimum_obtain').val() == "") {
        $('#minimum_obtain').css("border-color", "#b94a48");
        valid = 1;
    }
    if (valid == 0) {
        if (confirm('¿Esta seguro de ejecutar esta instrucción?')) {
            return true;
        } else {
            //notyfy({
            //text: 'ha cancelado la operación',
            //type: 'information' // alert|error|success|information|warning|primary|confirm
            // });
            SweetAlerMessages("info", "Alerta", "Ha cancelada la operacion")
            // Limpiar los campos del formulario
            // $('#formulario_data')[0].reset();
            return false;
        }
    } else {
        //notyfy({
        //text: 'Por favor verifíque la información que esta pendiente',
        //type: 'warning' // alert|error|success|information|warning|primary|confirm
        // });
        SweetAlerMessages("info", "Alerta", "Verifique la informacion ingresada")
        // Limpiar los campos del formulario "Por favor verifíque la información que esta pendiente")
        // Limpiar los campos del formulario
        // $('#formulario_data')[0].reset();
    }

    if (valid == 2) {
        SweetAlerMessages("info", "Alerta", "Seleccione un curso valido")
        // Limpiar los campos del formulario "Por favor verifíque la información que esta pendiente")
        // Limpiar los campos del formulario
        // $('#formulario_data')[0].reset();
    }

}

function Operacion(msg) {
    $.ajax({
        url: 'controllers/modulos.php',
        data: $('#formulario_data').serialize(),
        type: 'post',
        dataType: "json",
        success: function (data) {
            var res0 = data.resultado;
            if (res0 == "SI") {
                //notyfy({
                //text: 'La operación ha sido completada satisfactoriamente',
                //type: 'success' // alert|error|success|information|warning|primary|confirm
                //});
                
                Swal.fire({
                    icon: "success",
                    title: "Modulo completado exitosamente",
                    confirmButtonColor: '#9b9b9b' // Cambia el color aquí
                  }).then(() => {
                   location.reload();
               });
                
                    
        
                // Limpiar los campos del formulario
                $('#formulario_data')[0].reset();
            } else {
                //notyfy({
                // text: 'No se ha logrado '+msg+' la información, por favor confirme su conexión y realicela nuevamente',
                //type: 'error' // alert|error|success|information|warning|primary|confirm
                //});
                //SweetAlerMessages("info", "Alerta", "No se ha logrado '+msg+' la información, por favor confirme su conexión y realicela nuevamente")
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: 'No se ha logrado ' + msg + ' la información, por favor confirme su conexión y realicela nuevamente',
                    confirmButtonColor: '#9b9b9b',
                })
                // Limpiar los campos del formulario
                $('#formulario_data')[0].reset();
            }
        }
    });
}
function SweetAlerMessages(icon, title, message) {
    Swal.fire({ icon: icon, title: title, text: message, confirmButtonColor: '#9b9b9b' })
}
function guardarInformacion() {
    // Obtén el elemento select por su ID
    var selectElement = document.getElementById('type');

    // Quita la propiedad disabled antes de enviar el formulario
    selectElement.disabled = false;
}