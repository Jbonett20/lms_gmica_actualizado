$(function() {
    $('#TableData').dataTable({
        "bProcessing": true,
        "bServerSide": true,
        "sAjaxSource": "controllers/estructuras.php?action=getElementsAjax",
        "sPaginationType": "bootstrap",
        "sDom": "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
        "aaSorting": [[ 5, "desc" ]],
        "sScrollX": "100%",
        "sScrollXInner": "100%",
        "bScrollCollapse": true,
        "bAutoWidth": false,
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ Registros por pagina",
            "sZeroRecords": "No hay registros",
            "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando 0 to 0 of 0 registros",
            "sInfoFiltered": "",
            "sEmptyTable": "No hay registros",
            "sSearch": "Buscar",
            "oPaginate":{
                "sNext" : "Siguiente",
                "sPrevious" : "Anterior",
                "sFirst" : "Inicio",
                "sLast" : "Fin"
            }
        }
    });
});
$(document).ready(function(){
    // Select Placeholders
    $("#status_id").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
    $("#course_id").select2({
        placeholder: "Seleccione un curso",
        allowClear: true
    });
    $("#charge_id").select2({
        placeholder: "Seleccione un cargo",
        allowClear: true
    });
    $("#level_id").select2({
        placeholder: "Seleccione un nivel",
        allowClear: true
    });
});

$( "#formulario_data" ).submit(function( event ) {
    if(valida()){
        if($('#opcn').val()=="crear"){
            Operacion('Crear');
        }else if($('#opcn').val()=="editar"){
            Operacion('Actualizar');
        }else{
            notyfy({
                text: 'No se ha logrado completar la operación',
                type: 'error' // alert|error|success|information|warning|primary|confirm
            });
        }
        
    }
    event.preventDefault();
});

$("#retornaElemento").click(function() {
    window.location="estructuras.php";
});

function valida(){
    var valid = 0;
    if(valid == 0){
        if(confirm('¿Esta seguro de ejecutar esta instrucción?')){
            return true;
        }else{
            notyfy({
                text: 'ha cancelado la operación',
                type: 'information' // alert|error|success|information|warning|primary|confirm
            });
            return false;
        }
    }else{
        notyfy({
            text: 'Por favor verifíque la información que esta pendiente',
            type: 'warning' // alert|error|success|information|warning|primary|confirm
        });
    }
}

function Operacion(msg){
    $.ajax({ url: 'controllers/estructuras.php',
        data: $('#formulario_data').serialize(),
        type: 'post',
        dataType: "json",
        success: function(data) {
            var res0 = data.resultado;
            if(res0 == "SI"){
                //notyfy({
                    //text: 'La operación ha sido completada satisfactoriamente',
                    //type: 'success' // alert|error|success|information|warning|primary|confirm
                //});
                SweetAlerMessages("success", "Exito", "Trayectoria creada correctamente")
                // Redirigir a la página deseada después de completar la operación
                window.location.href = 'estructuras.php';

            }else{
                //notyfy({
                    //text: 'No se ha logrado '+msg+' la información, por favor confirme su conexión y realicela nuevamente',
                    //type: 'error' // alert|error|success|information|warning|primary|confirm
                //});
                SweetAlerMessages("info", "Alerta", "No se ha logrado '+msg+' la información, por favor confirme su conexión y realicela nuevamente")
            }
        }
    });
}
function SweetAlerMessages(icon, title, message) { 
    Swal.fire({ icon: icon, title: title, text: message,  confirmButtonColor: '#3085d6' })
}