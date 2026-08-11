(function (){
    
    $(document).ready(function () {
        module_result_usr_id = $('#module_result_usr_id').html();
    // Verificar y limpiar el contenido inicial del textarea
    var textarea = document.getElementById('comentarios');
    textarea.value = textarea.value.trim(); // Eliminar espacios iniciales y finales
    
    textarea.addEventListener('click', function() {
        // Si el contenido está vacío, coloca el cursor al inicio
        if (this.value.trim() === '') {
            this.selectionStart = 0;
            this.selectionEnd = 0;
        }
    });

    textarea.addEventListener('input', function() {
        // Eliminar espacios en blanco iniciales mientras el usuario escribe
        this.value = this.value.replace(/^\s+/, '');
    });
});
    
    $('#frm').submit(async function (e) { 
        e.preventDefault();
        if(module_result_usr_id == 0){
            // alert('No puedes subir esta actividad, comunicate con el administrador');
            Swal.fire({
                icon: 'error',
                title: 'Acceso denegado',
                text: 'No puedes subir esta actividad, comunícate con el administrador.',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#9b9b9b'
            });
        
            return false;
        }
        var comentarios = $('#comentarios').val().trim(); // Usar el valor limpio
        if (comentarios === '') { 
            // alert('Por favor, ingresa un comentario antes de enviar la actividad.');
            Swal.fire({
                icon: 'warning',
                title: 'Por favor, ingresa un comentario antes de enviar la actividad.',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#9b9b9b'
            });
            return false;
        }
        var formData = new FormData();
        formData.append("opcn", "responder_actividad");
        formData.append("comentarios", comentarios);
        formData.append("module_result_usr_id", module_result_usr_id);
        if( $('#archivo_actual').length ){
            formData.append("archivo_actual", $('#archivo_actual').data('archivo_actual'));
        }
        
        var archivo = document.getElementById("adjunto");
        var adjuntosRequeridos = document.getElementById("adjuntosRequeridos");

        
    
            if (adjuntosRequeridos != 0 && archivo.files[0] === undefined) {
            
             
                const result = await Swal.fire({
                    title: 'No has adjuntado ningún archivo a esta actividad.',
                    text: '¿Desea continuar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, continuar',
                    confirmButtonColor: '#9b9b9b',
                    cancelButtonText: 'Cancelar',
                    cancelButtonColor: '#FF0000'
                });
            
                if (!result.isConfirmed) {
                    return false;
                }
            
            } else if (archivo.files[0] !== undefined) {
                const file = archivo.files[0];
                const validTypes = [
                    'application/pdf',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                    'image/jpeg', 'image/png', 'image/gif'
                ];
            
                if (!validTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Archivo no permitido',
                        text: 'Por favor, sube un archivo PDF, Word, Excel, PowerPoint o imagen.',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#9b9b9b'
                    });
                    return false;
                }
            
                formData.append("adjunto", file);
            }
            
            
        // } else if (archivo.files[0] !== undefined) {
        //     formData.append("adjunto", archivo.files[0]);
        // }
         
        $('.btn').attr('disabled', true);
        $('#animacion').toggle();
        $.ajax({
            url: 'controllers/op_actividades.php',
            type: "post",
            dataType: "json",
            data: formData,
            cache: false,
            contentType: false,
            processData: false
        })
        .done(function(data) {
            $('#animacion').toggle();
            if (data.error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.msj,
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#9b9b9b'

                });
                $('.btn').attr('disabled', false);
            } else {
                Swal.fire({
                    icon: 'success',
                    title: data.msj,
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#9b9b9b'
                }).then(() => {
                    location.reload(); // Recarga la misma página
                });
            }
        });
        

            // .done(function(data){
            //     $('#animacion').toggle();
            //     if(data.error){
            //         notyfy({
            //             text: data.msj,
            //             type: 'error' // alert|error|success|information|warning|primary|confirm
            //         });
            //         $('.btn').attr('disabled', false);
            //     }else{
            //         alert(data.msj)
            //         window.location="index.php";
            //     }
    
            // });
    });
    const textarea = document.getElementById('comentarios');

    textarea.addEventListener('click', function() {
        // Verificar si el contenido está vacío
        if (this.value.trim() === '') {
            this.selectionStart = 0; // Posicionar el cursor al inicio si está vacío
            this.selectionEnd = 0;
        }
        // De lo contrario, permite que el cursor se coloque donde el usuario clickee
    });

    // Opcional: Remover espacios en blanco al inicio si el campo está vacío
    textarea.addEventListener('input', function() {
        if (this.value.trim() === '') {
            this.value = ''; // Limpiar espacios en blanco extra
        }
    });
})();