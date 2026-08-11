$(document).ready(function(){
    $("#cargos").select2({
        placeholder: "Seleccione las trayectorias",
        allowClear: true
    });
    $("#type").select2({
        placeholder: "Seleccione el (los) tipos",
        allowClear: true
    });
    $("#cargos_ed").select2({
        placeholder: "Seleccione las trayectorias",
        allowClear: true
    });
    $("#region").select2({
        placeholder: "Seleccione las Pais",
        allowClear: true
    });
    // region select2
    $("#estado").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
});
$( "#form_Crear" ).submit(function( event ) {
    if(valida()){
       return true;
    }else{
        event.preventDefault();
        return false;
    }
   
});

// $( "#form_Editar" ).submit(function( event ) {
//     if(validaEditar()){
//        return true;
//     }else{
//         event.preventDefault();
//         return false;
//     }
    
// });

function valida() {
    var valid = 0;
    var errorMessage = "";

    // Resetear estilos de borde
    $('#title').css("border-color", "#efefef");
    $('#newsletter').css("border-color", "#efefef");
    $('#type').siblings('.select2-container').css("border", "1px solid #efefef"); // Resetear type
    $('#Archivo_new').css("border-color", "#efefef");

    // Obtener el archivo
    var inputFileImage = document.getElementById("Archivo_new");
    var file = inputFileImage.files[0];

    // Validar archivo seleccionado
    if (!file) { 
        $('#Archivo_new').css("border-color", "#808080");
        valid = 1;
        errorMessage = "Por favor, seleccione un archivo antes de continuar.";
    } else if (file.type !== "application/pdf" && file.type !== "application/zip") {
        $('#Archivo_new').css("border-color", "#808080");
        valid = 1;
        errorMessage = "Por favor, seleccione un archivo en formato PDF o ZIP.";
    } else if (file.size > 2500000) {
        $('#Archivo_new').css("border-color", "#808080");
        valid = 1;
        errorMessage = "El tamaño del archivo no debe superar los 2.5 MB.";
    }

    // Mostrar error del archivo, si existe
    if (errorMessage) {
        Swal.fire({
            icon: 'warning',
            title: 'Aviso',
            text: errorMessage,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#9b9b9b'
        });
        return false; // Detener validación adicional
    }

    // Validar título
    if ($('#title').val() == "") {
        $('#title').css("border-color", "#808080");
        valid = 1;
    }
    
    // Validar newsletter
    if ($('#newsletter').val() == "") {
        $('#newsletter').css("border-color", "#808080");
        valid = 1;
    }
    // Validar campo múltiple (type)
    if ($('#type').val() === null || $('#type').val().length === 0) {
        $('#type').siblings('.select2-container').css("border", "1px solid #808080");
        valid = 1;
    }

    // Si no hay errores
    if (valid == 0) {
        Swal.fire({
            icon: 'question',
            title: '¿Está seguro de crear la circular?',
            showCancelButton: true,
            confirmButtonText: 'Sí',
            confirmButtonColor: '#9b9b9b',
            cancelButtonText: 'No',
            cancelButtonColor: '#808080',
            customClass: {
                icon: 'custom-icon-color'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: "success",
                    title: "Operación exitosa",
                    text: "Circular creada exitosamente.",
                    showConfirmButton: false,
                    timer: 1600
                }).then(() => {
                    document.forms[0].submit();
                });
            } else {
                Swal.fire({
                    icon: "info",
                    title: "Operación cancelada",
                    text: "Ha cancelado la operación.",
                    showConfirmButton: false,
                    timer: 1600
                });
            }
        });
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Información incompleta',
            text: 'Por favor, verifique la información que está pendiente.',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#9b9b9b'
        });
    }

    // Prevenir el envío del formulario por defecto
    return false;
}

function validaEditar() {
    var valid = 0;
    var errorMessage = "";

    // Resetear estilos de borde
    $('#title_ed').css("border-color", "#efefef");
    $('#newsletter_ed').css("border-color", "#efefef");
    

    // Validar título
    if ($('#title_ed').val() == "") {
        $('#title_ed').css("border-color", "#808080");
        valid = 1;
    }

    // Validar newsletter
    if ($('#newsletter_ed').val() == "") {
        $('#newsletter_ed').css("border-color", "#808080");
        valid = 1;
    }

     // Obtener el archivo (solo si se agrega)
     var inputFileImage = document.getElementById("Archivo_new");
     var file = inputFileImage.files[0];
 
     if (file) { 
         // Validar tipo de archivo
         if (file.type !== "application/pdf" && file.type !== "application/zip") {
             $('#Archivo_new').css("border-color", "#808080");
             valid = 1;
             errorMessage = "Por favor, seleccione un archivo en formato PDF o ZIP.";
         }
         // Validar tamaño de archivo
         else if (file.size > 2500000) {
             $('#Archivo_new').css("border-color", "#808080");
             valid = 1;
             errorMessage = "El tamaño del archivo no debe superar los 2.5 MB.";
         }
     }
 
     // Mostrar error del archivo, si existe
     if (errorMessage) {
         Swal.fire({
             icon: 'warning',
             title: 'Aviso',
             text: errorMessage,
             confirmButtonText: 'Aceptar',
             confirmButtonColor: '#9b9b9b'
         });
         return false; // Detener validación adicional
     }
 
     // Si no hay errores
     if (valid == 0) {
         return true; // La validación es exitosa
     } else {
         Swal.fire({
             icon: 'warning',
             title: 'Información incompleta',
             text: 'Por favor, verifique la información que está pendiente.',
             confirmButtonText: 'Aceptar',
             confirmButtonColor: '#9b9b9b'
         });
         return false; // Falló la validación
     }
 }

$("#form_Editar").submit(function(event) {
    event.preventDefault(); // Prevenir el envío predeterminado del formulario

    if (validaEditar()) {
        Swal.fire({
            icon: 'question',
            title: '¿Está seguro de guardar los cambios?',
            showCancelButton: true,
            confirmButtonText: 'Sí',
            confirmButtonColor: '#9b9b9b',
            cancelButtonText: 'No',
            cancelButtonColor: '#808080'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: "success",
                    title: "Operación exitosa",
                    text: "Los cambios fueron guardados exitosamente.",
                    showConfirmButton: false,
                    timer: 1600
                }).then(() => {
                    // Envía el formulario después de confirmar
                    $("#form_Editar")[0].submit();
                });
            } else {
                Swal.fire({
                    icon: "info",
                    title: "Operación cancelada",
                    text: "No se realizaron cambios.",
                    showConfirmButton: false,
                    timer: 1600
                });
            }
        });
    }
});


function valida_old(){
    var valid = 0;
    $('#title').css( "border-color", "#efefef" );
    $('#newsletter').css( "border-color", "#efefef" );
    $('#Archivo_new').css( "border-color", "#efefef" );
    var inputFileImage = document.getElementById("Archivo_new");
    var file = inputFileImage.files[0];
    if(file!= undefined){
        if(file.type == "application/pdf" || file.type == "application/zip"){
            if(file.size>2500000){
                $('#Archivo_new').css( "border-color", "#808080" );
                valid = 1;
                notyfy({
                    text: 'Por favor verifíque la información que esta pendiente: Hay problemas con el archivo',
                    type: 'warning' // alert|error|success|information|warning|primary|confirm
                });
            }
        }else{
            $('#Archivo_new').css( "border-color", "#808080" );
            valid = 1;
            notyfy({
                    text: 'Por favor verifíque la información que esta pendiente: Hay problemas con el archivo',
                    type: 'warning' // alert|error|success|information|warning|primary|confirm
                });
        }
    }
    if($('#title').val() == ""){
        $('#title').css( "border-color", "#808080" );
        valid = 1;
    }
    if($('#newsletter').val() == ""){
        $('#newsletter').css( "border-color", "#808080" );
        valid = 1;
    }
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
