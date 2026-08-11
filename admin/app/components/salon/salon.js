import Crud from "../../helpers/js/Crud.js"
import { Toas } from "../../helpers/js/Toas.js"
document.addEventListener("DOMContentLoaded",function(e){
    e.preventDefault()
    mdlListar()
    setTimeout(buscador, 3000)
})
function mdlListar(){
    let crud = new Crud("app/controllers/Salon.php?opc=init")
        crud.consultar((res)=>{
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
                        <li><a class="dropdown-item" id="btnSalonEditor" href="#" data-id="${el.living_id}">Editar Salones</a></li>
                    </ul>
                    </div>
                    <!-- fin menu desplegable -->
                    <div class="card-content">
                        <!-- Contenido de la tarjeta -->
                        <h5 class="card-title">${el.living.toUpperCase()}</h5>
                        <div class="card-title mt-3">
                        <p>DIRECCIÓN</p>
                        <ul style="margin-left: 30px;">
                        <li>PAÍS: <strong>${el.region.toUpperCase()}</strong></li>
                        <li>DEP: <strong>${el.zone.toUpperCase()}</strong></li>
                        <li>CIU: <strong>${el.area.toUpperCase()}</strong></li>
                        <li>DIR: <strong>${el.address.toUpperCase()}</strong></li>
                        <li>CUPO: <strong>${el.vacant}</strong></li>
                        </ul><br/>
                        </div>
                    </div>
                    </div>
                </div>`
            });
            
        $('#cardSalones').html(card)
    })
}
function ctrGetById(idSalon){
    let crud = new Crud(`app/controllers/Salon.php?living_id=${idSalon}&&opc=ctrGetById`)
    crud.consultar((res)=>{
        const{data,error} = res
        if(!error){
            const { living, address, vacant,city_id, living_id} = data
            document.getElementById("idSalonEditar").value = living_id
            $("#CiudadEditar").val(city_id).trigger("change");
            document.getElementById("editarSalon").value = living
            document.getElementById("editarDireccion").value = address
            document.getElementById("editarCupo").value = vacant
        }         
    })
}
$('body').on('click', '#btnAgregarSalon', function(){
    document.getElementById('formSalon').reset()
    listarCiudadesAll();
   // Ajustar la posición vertical del modal
  $('#modalSalon').on('shown.bs.modal', function () {
    $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
  });
  $('#modalSalon').modal('show');
})
$('body').on('click', '#btnSalonEditor', function(){
    let idSalon = $(this).data('id')
    listarCiudadesAll();
    ctrGetById(idSalon)
    // Ajustar la posición vertical del modal
  $('#modalEditarSalon').on('shown.bs.modal', function () {
    $(this).css('top', '24%'); // Puedes ajustar el valor para modificar la posición
  });
  $('#modalEditarSalon').modal('show');
 })   
$('body').on('submit', '#formSalon', function(e){
    e.preventDefault();
    let salon = $('#formSalon').serializeArray();
    let crud = new Crud('app/controllers/Salon.php');
    crud.crear(salon, (res) => {
        const { error, icono, mensaje } = res;
        Toas(icono, "Alerta", mensaje)
        if (!error) {
            mdlListar();
            $('#modalSalon').modal('hide');
        }
    });
});
$('body').on('submit', '#formEditarSalon', function(e){
    e.preventDefault()
    let Salon = $('#formEditarSalon').serializeArray()
    let datosForm = {}
    Salon.forEach(el => {
        datosForm[el.name] = el.value
    });
    let crud = new Crud('app/controllers/Salon.php')
    crud.editar(datosForm,(res)=>{
        if(!res.error){ 
            mdlListar()
            $('#modalEditarSalon').modal('hide')
        }
    })
})
function listarCiudadesAll() {
    let crud = new Crud('app/controllers/Ciudad.php')
    crud.listar((res)=>{
        let option = '';
        res.data.forEach(el => {
           option += `<option value="${el.area_id}">${el.ciudad.toUpperCase()}</option>`        
        });
    $('#CiudadEditar').html(`<option></option>${option}`)
    $('#ciudad').html(`<option></option>${option}`)
    $(['#CiudadEditar','#ciudad']).select2({
        placeholder: "Seleccione una opción",
        allowClear: true,
      });
    }) 
}
$('body').on('change', '#tipoCurso', function(e){
   let tipo = document.getElementById('tipoCurso').value
   document.getElementById('direccion').value = (tipo == 1) ? '' : 'Virtual'
   document.getElementById('direccion').readOnly = (tipo == 1) ? false : true
})
function buscador() {
  let busqueda = $('#busqueda'),
      tarjetas = $('.card');

  $(busqueda).keyup(function(){
    // Convertimos a mayúsculas el texto ingresado
    this.value = this.value.toUpperCase();

    // Ocultamos todas las tarjetas al inicio de cada búsqueda
    $(tarjetas).hide();

    // Obtenemos el texto ingresado en el campo de búsqueda
    let txt = $(this).val();

    // Si el campo de búsqueda no está vacío, mostramos las tarjetas que coinciden
    if (txt !== '') {
      $(tarjetas).each(function() {
        // Obtenemos el título de la tarjeta y lo convertimos a mayúsculas para comparar
        let titulo = $(this).find('.card-title').text().toUpperCase();
        if (titulo.indexOf(txt) > -1) {
          $(this).show();
        }
      });
    } else {
        $('.card').show()
    }
  });
}
