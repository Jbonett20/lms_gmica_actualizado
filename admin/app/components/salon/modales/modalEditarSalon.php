<!-- Modal -->
<div class="modal fade" id="modalEditarSalon" data-bs-backdrop="static" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar Salones</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="formEditarSalon">
            <div class="modal-body">
              <div class="row">
              <input type="hidden" id="idSalonEditar" name="idSalonEditar"/>
                <div class="col-md-10">
                      <label class="control-label">País y Ciudad: </label>
                      <div class="form-group">
                          <select class="form-control" id="CiudadEditar" name="CiudadEditar" required>
                            <option></option>
                          </select>
                      </div>
                </div>
                <!-- <div class="col-md-10">
                      <label class="control-label">Departamento: </label>
                      <div class="form-group">
                          <select class="form-control" id="selecEdit" name="selecEdit" required>
                          </select>
                      </div>
                </div>
                  <div class="col-md-10">
                      <label class="control-label">Ciudad: </label>
                      <div class="form-group">
                          <select class="form-control" id="ciudadEdit" name="ciudadEdit" required>
                          </select>
                      </div>
                  </div> -->
                  <div class="col-md-10"> 
                          <label class="control-label">Nombre del Salon: </label>
                          <input type="text" id="editarSalon" name="editarSalon" class="form-control col-md-8" required />
                  </div>
                  <div class="col-md-10">
                        <label class="control-label">Dirección: </label>
                        <input type="text" id="editarDireccion" name="editarDireccion" class="form-control col-md-8" required />
                  </div>
                  <div class="col-md-10">
                        <label class="control-label">Cupo: </label>
                        <input type="number" id="editarCupo" name="editarCupo" class="form-control col-md-8" required />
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