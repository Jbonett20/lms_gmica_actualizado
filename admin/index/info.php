<!-- cambio -->
<style>
	.pagination-btn.active {
		background-color: #808080 !important;
		color: white;
	}

	.pagination-btn:hover {
		background-color: #424242;
		color: #efebeb;
	}

	.team {
		display: flex !important;
		flex-direction: column !important;
	}

	.team li .crt {
		width: 38px;
		height: 38px;
		display: block;
		background-color: #808080 !important;
		color: #fff;
		border-radius: 6px;
		margin-right: 15px;
		font-weight: bold;
	}

	#trayect {
		text-align: center;
	}
	/* estilos para la modal de progreso */
    .modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-contenido {
    background-color: white;
    margin: 10% auto;
    padding: 20px;
    border-radius: 10px;
    width: 50%;
    text-align: center;
}

.cerrar {
    color:rgb(95, 95, 95);
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
#tableprogress{
    margin-left: 10%;
    
}

</style>
<div class="widget widget-heading-simple widget-body-white border-none widget-employees">
	<div class="widget-body padding-none border-none">
		<div class="row">
			<div class="col-md-12 detailsWrapper" style="box-shadow: 1px 1px 10px #888 !important">
				<div class="innerAll">
					<div class="body">
						<!-- <div id="float-whatsapp" style="position:fixed;bottom: 80px;right: 40px; z-index: 99; text-align: center;"> <a href="https://wa.me/573133812821?text=Hola+!!+Estoy+en+el+LMS+Isuzu+y+necesito+ayuda.+Muchas+gracias" target="_blank"> <img src="https://autotrain.com.co/wp-content/themes/sydney-child/img/whatsapp-icon.svg" width="50" height="50"> </a></div> -->
						<div class="row padding">
							<div class="col-md-12">
								<div id="banner-home" class="owl-carousel owl-theme">
									<?php foreach ($listado_BannerTop as $keys => $lbtop) {
										$dealerArray = explode(",", $lbtop['dealers_id']);
										foreach ($dealerArray as $key => $value) {
											if ($value == '') { ?>
												<div class="item">
													<a href="<?php echo ($lbtop['banner_url']); ?>" target="_blank">
														<!--  -->
														<img src="../assets/gallery/banners/<?php echo ($lbtop['file_name']); ?>" alt="<?php echo ($lbtop['banner_name']); ?>" class="img-responsive padding-none border-none" onclick="clickBanner(<?php echo ($lbtop['banner_id']); ?>)" />
													</a>
												</div>
											<?php } elseif ($value == $_SESSION['dealer_id']) { ?>
												<div class="item">
													<a href="<?php echo ($lbtop['banner_url']); ?>" target="_blank">
														<img src="../assets/gallery/banners/<?php echo ($lbtop['file_name']); ?>" alt="<?php echo ($lbtop['banner_name']); ?>" class="img-responsive padding-none border-none" onclick="clickBanner(<?php echo ($lbtop['banner_id']); ?>)" />
													</a>
												</div>
									<?php } //fin if
										} //fin segundo for
									} //fin primer foreach
									?>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="separator bottom"></div>
								<div class="separator bottom"></div>
								<div class="row">
									<!-- esto aqui espara verificar si el usario tiene el rol de profesor -->
                                    <?php
                                     $datoRolTeacher =0;
                                    $rolTeacher = array_filter($_SESSION['id_rol'], function ($rolid) {
                                        return $rolid['rol_id'] == 7;
                                    });
                                    if (!empty($rolTeacher)) {
                                        $datoRolTeacher=1;
                                       
                                    } ?>
                                    <!--  aqui termmina  verificar si el usario tiene el rol de profesor -->
									<input type="hidden" name="userRolid" id="userRolid" value=<?php echo $datoRolTeacher ?>>
									<h5 style="text-align: center;" class="text-uppercase strong text-default lang" key="PROGRAMACION CURSOS CIRCULARES TAREAS Y ACTIVIDADES"><i class="fa fa-calendar text-regular fa-fw"></i> PROGRAMACI&Oacute;N CURSOS, CIRCULARES, TAREAS Y ACTIVIDADES</h5>
									<div data-component>
										<div id="calendar_actual"></div>
									</div>
								</div>
								<div class="separator bottom"></div>
								<div class="separator bottom"></div>

								<div class="separator bottom"></div>
								<div class="separator bottom"></div>
								<div class="row">
									<?php foreach ($listado_BannerCal as $key2 => $lbhis) {
										$hisArray = explode(",", $lbhis['dealers_id']);
										foreach ($hisArray as $key => $valuehis) {
											if ($valuehis == '') { ?>
												<div class="col-md-4" style="box-shadow: 1px 1px 10px #888 !important">
													<a href="<?php echo ($lbhis['banner_url']); ?>" target="_blank"><img src="../assets/gallery/banners/<?php echo ($lbhis['file_name']); ?>" alt="<?php echo ($lbhis['banner_name']); ?>" class="img-responsive padding-none border-none" onclick="clickBanner(<?php echo ($lbhis['banner_id']); ?>)" /></a>
												</div>
											<?php } elseif ($valuehis == $_SESSION['dealer_id']) { ?>
												<div class="col-md-4" style="box-shadow: 1px 1px 10px #888 !important">
													<a href="<?php echo ($lbhis['banner_url']); ?>" target="_blank"><img src="../assets/gallery/banners/<?php echo ($lbhis['file_name']); ?>" alt="<?php echo ($lbhis['banner_name']); ?>" class="img-responsive padding-none border-none" onclick="clickBanner(<?php echo ($lbhis['banner_id']); ?>)" /></a>
												</div>
									<?php	} //fin if
										} //fin segundo foreach
									} //fin primer foreach 
									?>
								</div>
								<div class="row">
									<?php foreach ($listado_BannerHis as $key2 => $lbhis) {
										$hisArray = explode(",", $lbhis['dealers_id']);
										foreach ($hisArray as $key => $valuehis) {
											if ($valuehis == '') { ?>
												<div class="col-md-4" style="box-shadow: 1px 1px 10px #888 !important">
													<a href="<?php echo ($lbhis['banner_url']); ?>" target="_blank"><img src="../assets/gallery/banners/<?php echo ($lbhis['file_name']); ?>" alt="<?php echo ($lbhis['banner_name']); ?>" class="img-responsive padding-none border-none" onclick="clickBanner(<?php echo ($lbhis['banner_id']); ?>)" /></a>
												</div>
											<?php } elseif ($valuehis == $_SESSION['dealer_id']) { ?>
												<div class="col-md-4" style="box-shadow: 1px 1px 10px #888 !important">
													<a href="<?php echo ($lbhis['banner_url']); ?>" target="_blank"><img src="../assets/gallery/banners/<?php echo ($lbhis['file_name']); ?>" alt="<?php echo ($lbhis['banner_name']); ?>" class="img-responsive padding-none border-none" onclick="clickBanner(<?php echo ($lbhis['banner_id']); ?>)" /></a>
												</div>
									<?php	} //fin if
										} //fin segundo foreach
									} //fin primer foreach 
									?>
								</div>

							</div>

							<div class="col-md-6" style="margin-top: 30px;">
								<div class="row">

									<?php $hasRole6 = false;
									foreach ($_SESSION['id_rol'] as $rol) {
										if ($rol['rol_id'] == 6) {
											$hasRole6 = true;
											break;
										}
									}

									// Incluye el archivo solo si el rol 6 está presente
									if ($hasRole6) {
										include('./app/Card/aviso_act.php');
									} ?>
									<div class="separator bottom"></div>
									<table class="display table table-striped table-condensed table-primary table-vertical-center" style="margin-bottom: 0;">
										<thead>
											<tr>
												<th colspan="4" style="width: 25%;" class="center">MIS CURSOS</th>
											</tr>
											<tr>
												<th style="text-align: center;">CURSO</th>
												<th style="width: 2%;" class="center">TIPO</th>
												<th style="width: 2%;" class="center">ACTIVIDADES</th>
												<th style="width: 1%;" class="center">ESTADO</th>
											</tr>
										</thead>
										<tbody id="bodyMisCursos"></tbody>
									</table>

								</div>
								<div class="separator bottom"></div>
								<div id="paginationControls"  style="display: none;">
									<div class="row">
										<div class="col-12">
											<label for="cant-regi" style="margin-right: 10%;">Cantidad de cursos: (<span id="cant-regi"></span>)</label>
											<button id="prevPage" class="btn btn-secondary btn-xs btn-mini">Anterior</button>
											<span id="pageInfo"></span>
											<button id="nextPage" class="btn btn-secondary btn-xs btn-mini">Siguiente</button>
										</div>
									</div>
								</div>

								<hr style="margin: 15px 0; border: 1px solid #646464; background: #646464;">
								<div class="row">
									<div class="col-md-12">
										<div class="row">
											<h5 class="text-uppercase strong text-default lang" key="Mis Trayectorias" id="trayect"><i class="fa fa-briefcase text-regular fa-fw"></i> Mis Trayectorias </h5>

										</div>
									</div>
									<!-- <div class="col-md-6">
										<div class="col-md-4">
											<a href="ver_perfil.php"><img id="ImgUsuario" src="../assets/images/usuarios/<?php echo ($data_user['image']); ?>" style="width: 80px;" alt="<?php echo ($data_user['first_name'] . ' ' . $data_user['last_name']); ?>" /></a>
										</div>
										<div class="col-md-8">
											<a href="ver_perfil.php"><strong class="text-secundary"><?php echo ($data_user['first_name'] . ' ' . $data_user['last_name']); ?></strong></a><br />
											<?php echo ($data_user['headquarter']); ?><br />
											<?php echo ($data_user['email']); ?><br />
											 <img src="../assets/images/wall/CHEVROLET_ng.png" width="60px" alt="concesionario" /> 
										</div>
									</div> -->

								</div>
								<div class="row">
									<ul class="team">
										<?php
										$cant_ele = 1;
										//print_r($charge_user);
										foreach ($charge_user as $key => $Data_Charges) { ?>
											<li>
												<span class="crt"><?php echo $cant_ele; ?></span>
												<span class="strong lang text-default" key="<?php echo ($Data_Charges['charge']); ?>"><?php echo ($Data_Charges['charge']); ?></span>
												<span class="muted"><a href="trayectoria.php?charge=<?php echo ($Data_Charges['charge_id']); ?>" target="_blank" class="lang text-secundary" key="<?php echo ($Data_Charges['charge']); ?>"><?php echo ($Data_Charges['charge']); ?></a></span>
											</li>
										<?php
											$cant_ele++;
										} ?>
									</ul>
								</div>
								<div class="row">
									<div class="widget widget-heading-simple widget-body-white margin-none border-none">
										<!-- <div class="widget-head" style="padding-left: 15px;">
									<h4 class="heading glyphicons list"><i></i> </h4>
								</div> -->

									</div>
								</div>
							</div>
						</div>
						<div class="separator bottom"></div>

					</div>
				</div>
			</div>
		</div>
		<div class="row">
            <div class="widget-body margin-none border-none">
                <div style="text-align: center;">
                    <span style="text-align: center;" class="text-uppercase strong text-primary lang"
                        key="Mis Cursos">
                        Mis Cursos Certificados
                    </span>
                    <p>En esta sección, puedes ver los cursos que generan certificados. Si deseas explorar otros cursos, puedes visitar tu perfil haciendo clic aqui <a href="ver_perfil.php?id=<?php echo @$_SESSION['idUsuario']; ?>"><img style="width: 20px;" src="../assets/enlace-click.png" alt="Perfil"></a> </p>
                </div>
                <table id=""
                    class="display table table-striped table-condensed table-primary table-vertical-center"
                    style="width: 100%; margin-top: 20px;">
					<thead>
                        <tr>
                            <th class="center tbl_certificiado" key="codigo">c&Oacute;digo</th>
                            <th class="center tbl_certificiado lang" key="Nombre">Nombre</th>
                            <th class="center tbl_certificiado" key="Tipo">Tipo</th>
                            <th class="center tbl_certificiado" key="Nota">Nota</th>
                            <th class="center tbl_certificiado" key="Progreso">Progreso</th>
                            <th class="center tbl_certificiado" key="Ver progreso">Ver progreso</th>
                            <th class="center tbl_certificiado" key="Constancia">Constancia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datosCursosCertificadosUsuario as $key => $value) { ?>

                            <tr style="text-align: center;">
                                <td class="strong center"><?php echo $value["newcode"]; ?></td>
                                <td><?php echo $value["course"]; ?></td>
                                <td><?php echo $value["type"]; ?></td>
                                <td><?php echo !empty($value["nota"]["promedio_notafinal"]) ? $value["nota"]["promedio_notafinal"] : 0; ?></td>
                                <td>
                                    <?php
                                    echo !empty(@$value["nota"]["aprobados"])
                                        ? @$value["nota"]["aprobados"] . "/" . @$value["nota"]["totalcursos"]
                                        : "0/" . @$value["nota"]["totalcursos"];
                                    ?>
                                </td>
                                <td>
                                   
                               <button onclick="verProgresoCursos(<?php echo $value['course_id'] ?>)"><i class="fa fa-chart-bar" style="cursor: pointer;"  ></i></button> 
                                
                                </td>
                                <td class="center">
                                    <?php if ($value["nota"]["promedio_notafinal"] >= 80) { ?>
                                        <a
                                            href="constancia.php?course_id=<?php echo $value['course_id']; ?>&date=<?php echo @$value['nota']['date_creation']; ?>&schedule=<?php echo (!empty($value['nota']['schedule_id'])) ? $value['nota']['schedule_id'] : 'NULL'; ?>"
                                            target="_blank"
                                            style="cursor: pointer;">
                                            <img style="width: 30px;" src="../assets/logocertificado.png" alt="">
                                        </a>
                                    <?php } else { ?>
                                        No disponible
                                    <?php } ?>

                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
	</div>
</div>
<!-- Modal -->
<div id="modalProgreso" class="modal">
    <div class="modal-contenido">
        <span class="cerrar" onclick="cerrarModal()">&times;</span>
        <div id="modalContent"></div>
    </div>
</div>