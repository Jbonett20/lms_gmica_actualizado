<!-- Modal -->
<div class="modal fade" id="modPais" data-bs-backdrop="static" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Países</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="formPais">
        <div class="modal-body">
            <div class="row">
                <div class="col-md-10">
                      <label class="control-label">Nombre del País: </label>
                      <input type="text" id="nombrePais" name="nombrePais" class="form-control col-md-8" placeholder="Ingrese el País" required />
                </div>
            </div>
            <div class="row">
                <div class="col-md-10">
                      <label class="control-label">Indicativo del País: </label>
                      <input type="text" id="indicativoPais" name="indicativoPais" class="form-control col-md-8" placeholder="Ingrese el indicativo Ejemplo (+57 para colombia)" required />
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
<!-- modal editar país  -->
<div class="modal fade" id="modalEditarPais" data-bs-backdrop="static" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar Países</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="formEditarPais">
        <div class="modal-body">
            <div class="row">
                <div class="col-md-10">
                      <label class="control-label">Nombre del País: </label>
                      <input type="text" id="editarPais" name="editarPais" class="form-control col-md-8" required />
                      <input type="hidden" id="idPaisEditar" name="idPaisEditar">
                </div>
                 <div class="row">
                <div class="col-md-10">
                      <label class="control-label">Indicativo del País: </label>
                      <input type="text" id="editarindicativoPais" name="editarindicativoPais" class="form-control col-md-8" placeholder="Ingrese el indicativo Ejemplo (+57 para colombia)" required />
                </div>
            </div>
                <div class="col-md-10">
                      <input type="hidden" id="editarIdPais" name="editarIdPais" class="form-control col-md-8" required />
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