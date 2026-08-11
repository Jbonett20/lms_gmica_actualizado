<!-- Modal -->
<div class="modal fade" id="modalDep" data-bs-backdrop="static" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Departamento</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="formDepar" >
        <div class="modal-body">
          <!-- input inicio -->
            <div class="row">
                  <div class="col-md-10">
                    <label class="control-label">Nombre el Departamento: </label>
                    <input type="text" id="nombreDep" name="nombreDep" class="form-control col-md-8" placeholder="Ingrese del Departamento" required />
                    <input type="text" id="idPais" name="idPais" class="form-control col-md-8"/>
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