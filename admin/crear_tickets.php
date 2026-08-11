<?php include('src/seguridad.php'); ?>
<?php
$location = 'crear_tickets';
?>
<!DOCTYPE html>
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
<head><meta charset="gb18030">
	<?php include('src/tittle.php'); ?>
	<?php include('src/header.php'); ?>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
</head>

<style type="text/css">
.margendiv{
	max-height: 169px;
	min-height: 127px;
    min-width: 322px;
    max-width: 710px;
    border: 1px solid;
    border-radius: 24px;
    margin: 12px;
    padding: 24px;
    padding-top: 22px;
}
input:focus {
  border: 1px solid #ab2b3e !important;
  
}
.ptext{
	text-align: initial;
	font-size: 17px;
	font-weight: 400;
	color: #202124;
	font-family: -webkit-body;
}
.zoom{
        /* Aumentamos la anchura y altura durante 2 segundos */
        transition: width 1s, height 1s, transform 1s;
        -moz-transition: width 1s, height 1s, -moz-transform 1s;
        -webkit-transition: width 1s, height 1s, -webkit-transform 1s;
        -o-transition: width 1s, height 1s,-o-transform 1s;
        z-index: 1000;
    }
.zoom:hover{
        /* tranformamos el elemento al pasar el mouse por encima al doble de
           su tamaño con scale(2). */
        transform : scale(2.5);
        -moz-transform : scale(2.5);      /* Firefox */
        -webkit-transform : scale(2.5);   /* Chrome - Safari */
        -o-transform : scale(2.5);        /* Opera */
        position: relative;
        z-index: 1000;
    }
</style>
<body class="document-body ">

	<!-- Main Container Fluid -->
	<div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
		<!-- Sidebar menu & content wrapper -->
		<div id="wrapper">
			<?php include('src/menu.php'); ?>
			<!-- Contenido proyectos -->
			<div id="content">
				<?php include('src/top_nav_bar.php'); ?>
				<ul class="breadcrumb">
					<li>Usted est&aacute; en: </li>
					<li><a href="../admin/" class="glyphicons group"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/crear_tickets.php">Tickets</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
						<!-- heading -->
					<!-- <div class="innerB">
						<h2 class="margin-none pull-left">Tickets</h2>
						          <div class="clearfix"></div>-->
					</div> 
					<div class="widget widget-heading-simple widget-body-white">
							
							<div class="row">
								<div class="col-md-4" style="padding: 18px;text-align: center;">
								    	<h2 class="margin-none pull-left" style="font-size: 42px;">Tickets</h2>
								   </div>
								<div class="col-md-4" style="text-align: center;">
										 <img src="https://autotrain.com.co/AG/img/LogoAutoTrain-1.png" alt="AutoTrain" style="width: 80%">
								</div>
								<div class="col-md-4" style="text-align: center;">
										 <img src="../template/login/images/logoLudus.png" alt="AutoTrain" style="width: 17%">
								</div>
								    
							</div>	


							  <!-- // Cuerpo de trabajo -->
					<div class="widget-body">
						
						<div id="DIV1" style="display: none">
							<div class="row">
										<div class="col-md-6" style="text-align: end;padding-bottom: 16px;">
											<p style="font-size: 16px;text-align: center;">Elija la plataforma por el cual va generar el tickets:</p></div>
										<div class="col-md-6" style="text-align: end; padding-bottom: 26px;">
											<button type="bottom" id="atras" style="background: white; color: rgb(0, 0, 0); border: 2px solid rgb(197, 47, 43); border-radius: 69px; padding: 0px 15px; font-size: 24px; margin-bottom: 3px;">Atrás</button>
										</div>
									</div>
						  <form id="frm_tickets">

								<div class="row">
							    		<div class="col-md-6" style="padding: 1%">
							    			<!-- Group -->
											<div class="form-group">
												<label class="col-md-2 control-label" for="schedule_id" style="padding-top:8px;">Plataforma:</label>
												<div class="col-md-10">
													<select style="width: 100%;" id="plataforma_id" name="plataforma_id"></select>
												</div>
										    </div>
											<!-- // Group END -->
							    		</div>
							    		<div class="col-md-6" id="color_fondo" style="background: white;text-align: center;">
							    			<img id="img_plataforma" style="width: 30%">
							    		</div>

							    </div>


								<div class="row" style="margin-top: 16px;">
							    		<div class="col-md-1"></div>
							    		<div class="col-md-6">
							    			<div class="col-md-6">
							    				<span style="text-transform: uppercase;color: black">descripción del problema</span>
							    			</div> 
							    			<div class="col-md-6">
							    			<div class="form-group has-feedback">
						                      <div class="form-group">
						                            <label>Adjuntar Imagen</label>
						                             <input accept="image/*" name="file-photo" id="file-photo" type="file" />
						                        </div>
						                    </div>
							    			</div>
							    			<textarea name="mensaje" style="width: 712px;height: 317px;margin: 0px;border: 2px solid; color: black" required></textarea>

							    			
							    			<div class="col-md-9" style="text-align: center;margin-top:20px"><input class="btn btn-danger" type="submit" name="enviar" value="enviar"></div>
							    		
							    
							    		</div>

							    		<div class="col-md-5" style="overflow-y: scroll;height: 340px;background-color: #ffffff82;margin-top: 55px;">
							    			<img id="photo" style="width:100%;" />
							    		</div>
							    </div>

							    
							</form>	
						</div><!-- // DIV 1 -->
						
						<div id="DIV2" >
							<div class="row">
								<div class="col-md-12" style="text-align: end; padding-bottom: 26px;">
									<button type="bottom" id="add_tickets" style="background: white; color: rgb(0, 0, 0); border: 2px solid rgb(197, 47, 43); border-radius: 69px; padding: 0px 15px; font-size: 24px; margin-bottom: 3px;">Generar Ticket</button>
								</div>
							</div>
				      		<div class="row">
								<table class="table table-hover" id="tabla_info">
									<thead>
										<tr>
											<th>Tickets_id</th>
											<th>Fecha de creacion</th>
											<th>Cedula</th>
											<th>Nombre y apellido</th>
											<!-- <th>Perfil</th> -->
											<th>Plataforma</th>
											<th>Fecha de solución</th>
											<th>Estado</th>
											<th>Ver Respuesta</th>
											<!-- <th>Descripcion</th> -->
											<!-- <th>Imagen</th> -->
											<!-- <th>Fecha de Solucion</th>
											<th>Responsable</th>
											<th>Datos</th> -->
											<!-- <th>Solucion</th> -->
											<!-- <th>Solucion Imagen</th> -->
										</tr>
									</thead>
									<tbody>
										
									</tbody>
								</table>
			   				 </div>
				        </div>
							   	
				     </div><!-- // trabajo -->
      <!-- // modal ver -->
			<div id="modal_editar" class="modal fade" role="dialog" >
              <div class="modal-dialog modal-lg" style="">
                <div class="modal-content" style="margin-top: 50px;">
                 <div class="modal-header">
                       <button type="button" class="close" data-dismiss="modal" style="top: 0px !important">&times;</button>
                  </div>
                  <div class="modal-body">
					    <div class="contenedor" >
					    	<div class="row" style="text-align: center; padding-bottom: 20px;">
					    		<span class="col-md-12" id="msj" style="color: #a70000;text-transform: uppercase;"></span>
					    	</div>
					    	<div class="row">
					    		
					            <div class="col-md-6">
					                <div id="generated"></div>
					            </div>
					             <div class="col-md-6">
					                <div id="response"></div>
					                <div id="response2">
					                	<div id="formulario">
					                		
					                	</div>
					                </div>
					            </div>
					        </div>
					    </div>
				     </div>

                       

                      <div class="modal-footer">
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                      </div>
                </div>
              </div>
            </div>



				</div><!-- // widget-body-->
					

						<!-- // END Nuevo ROW-->
						<div class="separator bottom"></div>
						<div class="separator bottom"></div>
						<!-- // END contenido interno -->
			    </div>
			<!-- // END inner -->
			</div>
			<!-- // END Contenido proyectos -->
		</div>
		<div class="clearfix"></div>
		<!-- // Sidebar menu & content wrapper END -->
		<?php include('src/footer.php'); ?>
	</div>
	<!-- // Main Container Fluid END -->
	<?php include('src/global.php'); ?>
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js" type="text/javascript" ></script>
	<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js" type="text/javascript" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" type="text/javascript" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" type="text/javascript" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js" type="text/javascript" ></script>
	<script src="js/crear_tickets.js"></script>
	</body>
</html>