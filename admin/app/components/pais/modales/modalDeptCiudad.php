<!-- Modal -->
<div class="modal fade" id="modalDepCiu" data-bs-backdrop="static" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ciudad</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="formEditarCiuDep">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-10">
              <div class="form-group">
                <!-- inicio select departamento -->
                <label class="control-label">Departamento: </label>
                <select class="form-control" id="selectCiuDept" name="selectCiuDept">
                </select>
                <!-- fin select departamento -->
              </div>  
            </div>
              <div class="col-md-10">
                  <div class="form-group">
                  <label class="control-label">Ciudad: </label>
                    <input type="text" id="nombCiudad" name="nombCiudad" class="form-control" placeholder="Ingrese la Ciudad" required />
                    <input type="hidden" id="idNombPais" name="idNombPais" class="form-control"  />
                    <input type="hidden" id="idCiu" name="idCiu" class="form-control" />
                    <input type="hidden" id="idDep" name="idDep" class="form-control" />
                  </div>     
              </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-secondary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>