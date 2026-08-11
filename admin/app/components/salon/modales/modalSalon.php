<!-- Modal -->
<div class="modal fade" id="modalSalon" data-bs-backdrop="static" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Salones</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="formSalon">
        <div class="modal-body">
            <!-- imput inicio -->
            <div class="row">
                <div class="col-md-10">
                      <label class="control-label">Tipo Curso: </label>
                      <div class="form-group">
                          <select class="form-control" id="tipoCurso" name="tipoCurso"  required>
                            <option value="">Seleccione un opción</option>
                            <option value="1">Presencial</option>
                            <option value="0">Virtual</option>
                          </select>
                      </div>
                </div>
                <div class="col-md-10">
                      <label class="control-label">País y Ciudad: </label>
                      <div class="form-group">
                          <select class="form-control" id="ciudad" name="ciudad">
                            <option></option>
                          </select>
                      </div>
                </div>
                <div class="col-md-10">
                      <label class="control-label">Nombre del Salon: </label>
                      <input type="text" id="salon" name="salon" class="form-control " placeholder="Ingrese el Salon" required />
                </div>
                <div class="col-md-10">
                    <label class="control-label">Dirección: </label>
                    <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Ingrese la Dirección" required />
                </div>
                <div class="col-md-10">
                    <label class="control-label">Cupo: </label>
                    <input type="number" id="cupo" name="cupo" class="form-control " placeholder="Ingrese la Cantidad Disponible" required />
                </div>
            </div>
          <!-- imput final -->
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-secondary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>