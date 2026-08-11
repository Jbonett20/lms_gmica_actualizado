//importar todo el archivo Crud de la carpeta helpers
import Crud from "../../helpers/js/Crud.js"
import { Toas } from "../../helpers/js/Toas.js"
//importar la función listarDepartamentoXPais a la ruta indicada
import { listarDepartamentosXPais } from "../departamento/departamento.js"
//lo primero que se ejecuta
document.addEventListener("DOMContentLoaded",function(e){
    e.preventDefault()
    listarPais()
})
    function listarPais(){
        let crud = new Crud('app/controllers/Pais.php')
        crud.listar((res)=>{
            let card = '';
            res.data.forEach(el => {
                card += `<div class="col-md-4">
                <div class="card">
                    <!-- inicio menu desplegable -->
                    <div class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color: gray;"">
                            <!-- inicio icono hamburguesa -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-justify" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M2 12.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
                        </svg>
                        <!-- fin icono hamburguesa -->
                    <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><a class="dropdown-item" id="btnDepartamento" href="#" data-id="${el.id_pais}">Crear Departamento</a></li>
                        <li><a class="dropdown-item" id="btnCiudad" data-id="${el.id_pais}" href="#">Crear Ciudad</a></li>
                        <li><a class="dropdown-item" id="btnEditarPais" data-id="${el.id_pais}" href="#">Editar País</a></li>
                    </ul>
                    </div>
                    <!-- fin menu desplegable -->
                    <div class="card-content">
                        <!-- Contenido de la tarjeta -->
                        <!--centrar h1 e img-->
                        <div class="text-center">
                            <h1>${el.region.toUpperCase()}</h1>
                            <div class="mt-3">
                                <img src="imgCardPais/${el.img}" alt="banderaPaíses">
                            </div>
                        </div>
                        <!-- inicio botón detalles -->
                        <div class="d-grid gap-2 d-md-block">
                        <button type="button" class="btn btn-light" id="btnDetalle" data-id="${el.id_pais}">Detalles</button>
                        </div>
                        <!-- fin botón detalles -->
                    </div>
                    </div>
                </div>`        
            });
        $('#card').html(card)
        })
    }
    function listarPaisSelect(){
        let crud = new Crud('app/controllers/Pais.php')
        crud.listar((res)=>{
            let option = '';
            res.data.forEach(el => {
               option += `<option value="${el.id_pais}">${el.region.toUpperCase()}</option>`        
            });
        $('#pais').html(`<option></option>${option}`)
        $('#pais').select2({
            placeholder: "Seleccione un País",
            allowClear: true,
          });
        })
    }
    function consultarPais(idPais){
        let crud = new Crud(`app/controllers/Pais.php?region_id=${idPais}`)
        crud.consultar((res)=>{
            const {data,error} = res
            if(!error){
                console.log(data)
                const { region, region_id, indicativo} = data
                document.getElementById("idPaisEditar").value = region_id
                document.getElementById("editarPais").value = region
                document.getElementById("editarindicativoPais").value = indicativo
            }      
        })
    }
    $('body').on('click', '#btnDetalle', function(){
        let idPais = $(this).data('id')
        listarDepartamentosXPais(idPais, 'tabla')
         // Ajustar la posición vertical del modal
         $('#modDetalles').on('shown.bs.modal', function () {
            $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
          });
          $('#modDetalles').modal('show')
    })
    $('body').on('click', '#btnAgregarPais', function(){
        document.getElementById('formPais').reset();
        // Ajustar la posición vertical del modal
        $('#modPais').on('shown.bs.modal', function () {
          $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
        });
        $('#modPais').modal('show')
    })
    $('body').on('click', '#btnEditarPais', function(){
        let idPais = $(this).data('id')
        consultarPais(idPais)
         // Ajustar la posición vertical del modal
         $('#modalEditarPais').on('shown.bs.modal', function () {
            $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
          });
          $('#modalEditarPais').modal('show')
    })
    $('body').on('click', '#btnDepartamento', function(){
          document.getElementById('formDepar').reset();
          let idPais = $(this).data('id')
        document.getElementById('idPais').value = idPais;
        let ocultarInput = document.getElementById('idPais')
        ocultarInput.style.display = 'none';
         // Ajustar la posición vertical del modal
         $('#modalDep').on('shown.bs.modal', function () {
            $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
          });
          $('#modalDep').modal('show')
    })
    $('body').on('click', '#btnCiudad', function(){
          document.getElementById('formCiu').reset();
          let idPais = $(this).data('id')
        listarDepartamentosXPais(idPais, 'select')
         // Ajustar la posición vertical del modal
         $('#modalCiu').on('shown.bs.modal', function () {
            $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
          });
          $('#modalCiu').modal('show')
    })
    $('body').on('submit', '#formPais', function(e){
        e.preventDefault()
        let  datos=[];
        let pais = document.getElementById("nombrePais").value;
        let indicativo = document.getElementById("indicativoPais").value;
        datos.push({pais: pais});
        datos.push({indicativo: indicativo});
        let crud = new Crud('app/controllers/Pais.php')
        //llamar el metodo crear de la instancia crud.js pasando pais como argumento
        crud.crear(datos,(res)=>{
            const {error, icono, mensaje} = res
            Toas(icono, "Alerta", mensaje)
            if(!error){
            listarPais()
            $('#modPais').modal('hide')
            }          
        })
    })
    $('body').on('submit', '#formDepar', function(e){
        e.preventDefault()
        let departamento = $('#formDepar').serializeArray();
        //let departamento = document.getElementById("nombreDep").value;
        let crud = new Crud('app/controllers/Departamento.php')
         //llamar el método crear de la instancia crud.js pasando departamento como argumento
         crud.crear(departamento,(res)=>{
            const {error, icono, mensaje} = res
            Toas(icono, "Alerta", mensaje)
            if(!error){
                $('#modalDep').modal('hide')
            }          
        })
    })
    $('body').on('submit', '#formCiu', function(e){
        e.preventDefault()
        let ciudad = $('#formCiu').serializeArray();
        let crud = new Crud('app/controllers/Ciudad.php')
        //llamar el método crear de la instancia crud.js pasando departamento como argumento
           crud.crear(ciudad,(res)=>{
                const {error, icono, mensaje} = res
                Toas(icono, "Alerta", mensaje)
                if(!error){
                    $('#modalCiu').modal('hide')
                }          
            })
    })
    $('body').on('submit', '#formEditarPais', function(e){

    e.preventDefault();

    let formData = $(this).serializeArray();

    let pais = {};

    formData.forEach(item => {
        pais[item.name] = item.value;
    });

    pais.indicativo = document.getElementById("editarindicativoPais").value;

    let crud = new Crud('app/controllers/Pais.php');

    crud.editar(pais, (res) => {

        if(!res.error){

            listarPais();

            $('#modalEditarPais').modal('hide');
        }
    });

});
    // inicio acción para el botón activo inactivo
    
    // Script para manejar el clic en el botón de edición
    $(document).on('click', '.btn-edit', function() {
      // Obtener el valor actual del atributo data-status
      var status = $(this).data('status');
  
      // Cambiar el valor del atributo data-status entre 0 y 1
      status = status === 0 ? 1 : 0;
  
      // Actualizar el valor del atributo data-status en el botón
      $(this).data('status', status);
  
      // Actualizar el contenido del botón (opcional)
      $(this).html(
        `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
          <!-- Icono del botón -->
        </svg> Status: ${status === 1 ? 'Inactivo' : 'Activo'}`
      );
  
      // Aquí puedes agregar la lógica para enviar el cambio de estado al servidor si es necesario
      // Por ejemplo, mediante una llamada AJAX o un formulario.
      
  
      // También, puedes realizar cualquier otra acción que necesites con el nuevo estado.
    });
  
  
    // final acción para el botón activo inactivo 

    export { listarDepartamentosXPais, listarPaisSelect  }  
