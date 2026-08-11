import Crud from "../../helpers/js/Crud.js"

function listarCiudadXDepartamento(departamento){
    let crud = new Crud(`app/controllers/Ciudad.php?id=${departamento}`)
    crud.listar((res)=>{
        let option = '';
        res.data.forEach(el => {
           option += `<option value="${el.area_id}">${el.area.toUpperCase()}</option>`        
        });
    $('#ciudad').html(`<option></option>${option}`)
    $('#ciudad').select2({
        placeholder: "Seleccione una Ciudad",
        allowClear: true,
      });
    })
}
export { listarCiudadXDepartamento }