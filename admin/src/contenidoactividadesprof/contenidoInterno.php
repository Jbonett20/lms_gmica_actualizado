
<div class="widget widget-heading-simple widget-body-gray">
    <div class="widget-body">
        <form method="post" id="frm_sesiones">
        <div class="row">
            <div class="col-md-6">
            <div class="row">
                <div class="col-md-6">
                <!-- Group -->
                <div class="form-group">
                    <label class="col-md-4 control-label lang" key="Fecha Inicial">Fecha Inicial:</label>
                    <div class="col-md-8">
                    <div class="input-group date">
                        <input class="form-control" type="text" id="fecha_inicial" name="fecha_inicial"
                        placeholder="Fecha Inicial" autocomplete="off" required />
                        <span class="input-group-addon"><i class="fa fa-th"></i></span>
                    </div>
                    </div>
                </div>
                <!-- // Group END -->
                </div>
                <div class="col-md-6">
                <!-- Group -->
                <div class="form-group">
                    <label class="col-md-4 control-label lang" key="Fecha Final">Fecha Final:</label>
                    <div class="col-md-8">
                    <div class="input-group date">
                        <input class="form-control" type="text" id="fecha_final" name="fecha_final"
                        placeholder="Fecha Final" autocomplete="off" required />
                        <span class="input-group-addon"><i class="fa fa-th"></i></span>
                    </div>
                    </div>
                </div>
                <!-- // Group END -->
                </div>
            </div>
            </div>
            <div class="col-md-6">
            <button type="submit" class="btn btn-success lang" key="Consultar sesiones"><i
                class="fa fa-check-circle"></i> Consultar sesiones</button>
            </div>
        </div>
        </form>
        <br>
        <form method="post" id="frm_actividades">
        <div class="row">
            <div class="col-md-10">
            <!-- Group -->
            <div class="form-group">
                <label class="col-md-2 control-label lang" for="schedule_id" style="padding-top:8px;"
                key="Sesión a Calificar">Sesión a Calificar:</label>
                <div class="col-md-10">
                <select style="width: 100%;" id="schedule_id" name="schedule_id">
                    <?php foreach ($cursos as $key => $value) { ?>
                    <option value="<?php echo $value['schedule_id'] ?>">
                    <?php echo 'Sesión: ' . $value['schedule_id'] . ' - Modulo: ' . $value['module'] . ' - Curso: ' . $value['course'] ?>
                    </option>
                    <?php } ?>
                </select>
                </div>
            </div>
            <!-- // Group END -->
            <a href=""></a>
            </div>
            <div class="col-md-2 center">
            <button id="btn_consultar_actividades" type="submit" class="btn btn-success lang"
                key="Consultar actividades"><i class="fa fa-check-circle"></i> Consultar actividades</button>
            </div>
        </div>
        </form>
    </div>
    </div>

    <div class="widget widget-heading-simple widget-body-white" id="ResultadosSesiones">
    <!-- Widget heading -->
    <div class="widget-head">
        <!-- <h4 class="heading glyphicons list"><i></i> <strong>Información:</strong> 8787</h4> -->
    </div>
    <table id="tabla"
        class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
        <!-- Table heading -->
        <thead>
        <tr>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 15%;" class="lang" key="ACTIVIDAD">ACTIVIDAD</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 10%;" class="lang" key="FECHA ENTREGA">FECHA ENTREGA</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 5%;"class="lang" key="TIPO">TIPO</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 5%;"class="lang" key="PORCENTAJE">PORCENTAJE</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 10%;"class="lang" key="IDENTIFICACIÓN">IDENTIFICACIÓN</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 15%;"class="lang" key="ALUMNO">ALUMNO</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" class="lang" key="ADJUNTO">ADJUNTO</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 7%;" class="lang" key="ESTADO">ESTADO</th>
            <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 5%;" class="lang" key="th_resultado">RESULTADO</th>
        </tr>
        </thead>
        <!-- // Table heading END -->
        <tbody>
        </tbody>
    </table>
    <button class="btn btn-success lang" id="btn-calificar" key="Calificar"><i class="fa fa-check-circle"></i>
        Calificar</button>
        <button class="btn btn-success lang" id="btn-terminar" key="terminar"><i class="fa fa-check-circle"></i>
        Finalizar Curso</button>
    </div>

    <!-- Nuevo ROW-->
    <!-- Modal -->
    <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title lang" key="Comentario">Comentario</h4>
        </div>
        <div class="modal-body">
            <textarea style="width: 100%;" id="comemtario_modal" rows="10"></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger lang" data-dismiss="modal" key="Guardar">Guardar</button>
        </div>
        </div>

    </div>
</div>
<!-- // END Nuevo ROW-->
<div class="separator bottom"></div>
          