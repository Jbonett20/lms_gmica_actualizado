<style>
	/* Añadir borde al slider */
	.slider {
		border: 2px solid;
		/* Cambia este valor para el color de borde */
		border-radius: 6px;
		/* Hace que el borde sea redondeado */
		padding: 4px;
		/* Añade un poco de padding para que el borde no toque el slider */
	}

	.cli {
		color: #04a9bf;
	}
</style>
<?php include('src/seguridad_in.php'); ?>
<div class="widget widget-tabs widget-tabs-gray">
	<div class="widget-head">
		<ul>
			<?php
			$idCharges_Auto = "";
			if (isset($_GET['id'])) {
				$idUser_Tray = $_GET['id'];
			} else {
				$idUser_Tray = $_SESSION['idUsuario'];
			}

			$cant_ele = 1;
			foreach ($filteredResults as $key => $Data_Charges) { ?>
				<li <?php if ($cant_ele == 1) { ?>class="active" <?php } ?>><a href="#search-trayectoria<?php echo $cant_ele; ?>" data-toggle="tab"><?php echo $Data_Charges['charge']; ?></a></li>
			<?php
				$cant_ele++;
			} ?>
			<li><a style="display:none" href="#search-autodirigidos" data-toggle="tab" class="lang" key="Autodirigidos">Autodirigidos</a></li>
			<!-- <li><a href="#search-sintrayectoria" data-toggle="tab" class="lang" key="Todos">Todos</a></li> -->
		</ul>
	</div>
	<div class="widget-body">
		<div class="tab-content">
			<?php
			$cant_ele = 1;
			/*          echo '<pre>';
			print_r($filteredResults);
			echo '</pre>';    */

			foreach ($filteredResults as $key => $Data_Charges) {
				$idCharge_Tray = $Data_Charges['charge_id'];
				$idCharges_Auto .= $idCharge_Tray . ",";
			?>
				<div class="tab-pane <?php if ($cant_ele == 1) { ?>active<?php } ?>" id="search-trayectoria<?php echo $cant_ele; ?>">
					<div class="widget widget-heading-simple widget-body-simple text-right">
						<form class="input-group">
							<input type="text" class="form-control lang" key="Buscar curso en esta trayectoria" placeholder="Buscar curso en esta trayectoria ... " />
							<span class="input-group-btn"><button type="submit" class="btn btn-inverse lang" key="Buscar">Buscar</button></span>
						</form>
					</div>
					<?php include('controllers/det_trayectoria.php'); ?>
					<?php
					// Inicializa las cantidades a 0
					$cant_Oro_Pos = 0;
					$cant_Oro_Tom = 0;
					$cant_Diamante_Tom = 0;
					$cant_Diamante_Pos = 0;
					$cant_Plata_Pos = 0;
					$cant_Plata_Tom = 0;
					$cant_Bronce_Pos = 0;
					$cant_Bronce_Tom = 0;
					$cant_Comun_Pos = 0;
					$cant_Comun_Tom = 0;
					if (!empty($registros_cant)) {
						foreach ($registros_cant as $DataTom) {
							if ($DataTom['level_id'] == "1") {
								$cant_Oro_Tom = $DataTom['cantidad'];
							} elseif ($DataTom['level_id'] == "2") {
								$cant_Plata_Tom = $DataTom['cantidad'];
							} elseif ($DataTom['level_id'] == "3") {
								$cant_Bronce_Tom = $DataTom['cantidad'];
							} elseif ($DataTom['level_id'] == "4") {
								$cant_Comun_Tom = $DataTom['cantidad'];
							}
						}
					}

					if (!empty($registros_clas)) {
						foreach ($registros_clas as $DataPos) {
							if ($DataPos['level_id'] == "1") {
								$cant_Oro_Pos = $DataPos['cantidad'];
							} elseif ($DataPos['level_id'] == "2") {
								$cant_Plata_Pos = $DataPos['cantidad'];
							} elseif ($DataPos['level_id'] == "3") {
								$cant_Bronce_Pos = $DataPos['cantidad'];
							} elseif ($DataPos['level_id'] == "4") {
								$cant_Comun_Pos = $DataPos['cantidad'];
							} elseif ($DataPos['level_id'] == "5") {
								$cant_Diamante_Pos = $DataPos['cantidad'];
							}
						}
					}



					// Inicializa las variables de porcentaje a 0
					$data_slide_oro = 0;
					$data_slide_diamante = 0;
					$data_slide_plata = 0;
					$data_slide_bronce = 0;
					$data_slide_comun = 0;

					// Calcula los porcentajes solo si las cantidades son válidas
					if ($cant_Oro_Pos > 0 && $cant_Oro_Tom > 0) {
						if ($cant_Oro_Pos >= $cant_Oro_Tom) {
							$data_slide_oro = round(($cant_Oro_Tom / $cant_Oro_Pos) * 100, 0);
						}
					}
					if ($cant_Diamante_Pos > 0 && $cant_Diamante_Tom > 0) {
						if ($cant_Diamante_Pos >= $cant_Diamante_Tom) {
							$data_slide_diamante = round(($cant_Diamante_Tom / $cant_Diamante_Pos) * 100, 0);
						}
					}
					if ($cant_Plata_Pos > 0 && $cant_Plata_Tom > 0) {
						if ($cant_Plata_Pos >= $cant_Plata_Tom) {
							$data_slide_plata = round(($cant_Plata_Tom / $cant_Plata_Pos) * 100, 0);
						}
					}
					if ($cant_Bronce_Pos > 0 && $cant_Bronce_Tom > 0) {
						if ($cant_Bronce_Pos >= $cant_Bronce_Tom) {
							$data_slide_bronce = round(($cant_Bronce_Tom / $cant_Bronce_Pos) * 100, 0);
						}
					}
					if ($cant_Comun_Pos > 0 && $cant_Comun_Tom > 0) {
						if ($cant_Comun_Pos >= $cant_Comun_Tom) {
							$data_slide_comun = round(($cant_Comun_Tom / $cant_Comun_Pos) * 100, 0);
						}
					}

					// Suma total de cantidades
					$data_total_Tom = $cant_Oro_Tom + $cant_Plata_Tom + $cant_Bronce_Tom + $cant_Comun_Tom;
					$data_total_Pos = $cant_Oro_Pos + $cant_Plata_Pos + $cant_Bronce_Pos + $cant_Comun_Pos;

					// Calcula el avance total
					$avanceTray = 0;
					if ($data_total_Pos > 0) {
						$avanceTray = round(($data_total_Tom / $data_total_Pos) * 100, 0);
					}

					?>
					<div class="widget widget-heading-simple widget-body-white margin-none">
						<div class="widget-body" style="width:100%">
							<div class="row" style="width:100%">
								<h3><?php echo $Data_Charges['charge'] ?></h1>
									<div class="col-md-1 col- center"></div>
									<div class="col-md-2 col-2 center">
										<div class="row">
											<img src="../assets/images/distinciones/nivel1.png" style="width: 100px;" alt="nivel1"><br>
										</div>
										<div class="row nivel-click" data-charge-id="<?php echo $idCharge_Tray; ?>" data-replacement-name="NIVEL 1" data-perfil-id="nivel1">
											<?php
											$replacementName = 'NIVEL 1';
											$filteredResults = array_filter($charge_user_perfil, function ($item) use ($Data_Charges, $replacementName) {
												return $item['charge'] === $Data_Charges['charge'] && strtolower($item['nombre_original']) === strtolower($replacementName);
											});
											$firstLevelName = '';
											if (!empty($filteredResults)) {
												$firstResult = reset($filteredResults);
												$firstLevelName = strtoupper($firstResult['level_name']);
											}
											echo '<strong class="text-warning lang" key="Nivel 1" style="cursor:pointer" >' . htmlspecialchars($firstLevelName) . '</strong><br>'; ?>

											<?php echo ($cant_Comun_Tom . '/' . $cant_Comun_Pos); ?>
										</div>
										<div class="row">
											<div class="slider-range-min row form-horizontal">
												<div class="col-md-12" style="padding-top: 9px;">
													<div class="slider slider-default" data-slide="<?php echo ($data_slide_comun); ?>"></div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-2 col-2 center">
										<div class="row">
											<input type="hidden" value="<?php echo ($avanceTray); ?>" name="ResTray<?php echo ($idCharge_Tray); ?>" id="ResTray<?php echo ($idCharge_Tray); ?>">
											<input type="hidden" value="<?php echo ($data_total_Tom); ?>" name="CursosAprobados<?php echo ($idCharge_Tray); ?>" id="CursosAprobados<?php echo ($idCharge_Tray); ?>">
											<img src="../assets/images/distinciones/nivel2.png" style="width: 100px;" alt="nivel2"><br>
										</div>
										<div class="row nivel-click" data-charge-id="<?php echo $idCharge_Tray; ?>" data-replacement-name="NIVEL 2" data-perfil-id="nivel2">
											<?php
											$replacementName = 'NIVEL 2';
											$filteredResults = array_filter($charge_user_perfil, function ($item) use ($Data_Charges, $replacementName) {
												return $item['charge'] === $Data_Charges['charge'] && strtolower($item['nombre_original']) === strtolower($replacementName);
											});
											$firstLevelName = '';
											if (!empty($filteredResults)) {
												$firstResult = reset($filteredResults);
												$firstLevelName = strtoupper($firstResult['level_name']);
											}
											echo '<strong class="text-warning lang" key="Nivel 2" style="cursor:pointer;">' . htmlspecialchars($firstLevelName) . '</strong><br>'; ?>
											<?php echo ($cant_Bronce_Tom . '/' . $cant_Bronce_Pos); ?>
										</div>
										<div class="row">
											<div class="slider-range-min row form-horizontal">
												<div class="col-md-12" style="padding-top: 9px;">
													<div class="slider slider-default" data-slide="<?php echo ($data_slide_bronce); ?>"></div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-2 col-2 center">
										<div class="row">
											<img src="../assets/images/distinciones/nivel3.png" style="width: 100px;" alt="nivel3"><br>
										</div>
										<div class="row nivel-click" data-charge-id="<?php echo $idCharge_Tray; ?>" data-replacement-name="NIVEL 3" data-perfil-id="nivel3">
											<?php
											$replacementName = 'NIVEL 3';
											$filteredResults = array_filter($charge_user_perfil, function ($item) use ($Data_Charges, $replacementName) {
												return $item['charge'] === $Data_Charges['charge'] && strtolower($item['nombre_original']) === strtolower($replacementName);
											});
											$firstLevelName = '';
											if (!empty($filteredResults)) {
												$firstResult = reset($filteredResults);
												$firstLevelName = strtoupper($firstResult['level_name']);
											}
											echo '<strong class="text-warning lang" key="Nivel 3" style="cursor:pointer;">' . htmlspecialchars($firstLevelName) . '</strong><br>'; ?>
											<?php echo ($cant_Plata_Tom . '/' . $cant_Plata_Pos); ?>
										</div>
										<div class="row">
											<div class="slider-range-min row form-horizontal">
												<div class="col-md-12" style="padding-top: 9px;">
													<div class="slider slider-default" data-slide="<?php echo ($data_slide_plata); ?>"></div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-2 col-2 center">
										<div class="row">
											<img src="../assets/images/distinciones/nivel4.png" style="width: 100px;" alt="nivel4"><br>
										</div>
										<div class="row nivel-click" data-charge-id="<?php echo $idCharge_Tray; ?>" data-replacement-name="NIVEL 4" data-perfil-id="nivel4">
											<?php
											$replacementName = 'NIVEL 4';
											$filteredResults = array_filter($charge_user_perfil, function ($item) use ($Data_Charges, $replacementName) {
												return $item['charge'] === $Data_Charges['charge'] && strtolower($item['nombre_original']) === strtolower($replacementName);
											});
											$firstLevelName = '';
											if (!empty($filteredResults)) {
												$firstResult = reset($filteredResults);
												$firstLevelName = strtoupper($firstResult['level_name']);
											}
											echo '<strong class="text-warning lang" key="Nivel 4"  style="cursor:pointer;">' . htmlspecialchars($firstLevelName) . '</strong><br>'; ?>
											<?php echo ($cant_Oro_Tom . '/' . $cant_Oro_Pos); ?>
										</div>
										<div class="row">
											<div class="slider-range-min row form-horizontal">
												<div class="col-md-12" style="padding-top: 9px;">
													<div class="slider slider-default" data-slide="<?php echo ($data_slide_oro); ?>"></div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-2 col-2 center">
										<div class="row">
											<img src="../assets/images/distinciones/nivel5.png" style="width: 100px;" alt="nivel5"><br>
										</div>
										<div class="row nivel-click" data-charge-id="<?php echo $idCharge_Tray; ?>" data-replacement-name="NIVEL 5" data-perfil-id="nivel5">
											<?php
											$replacementName = 'NIVEL 5';
											$filteredResults = array_filter($charge_user_perfil, function ($item) use ($Data_Charges, $replacementName) {
												return $item['charge'] === $Data_Charges['charge'] && strtolower($item['nombre_original']) === strtolower($replacementName);
											});
											$firstLevelName = '';
											if (!empty($filteredResults)) {
												$firstResult = reset($filteredResults);
												$firstLevelName = strtoupper($firstResult['level_name']);
											}
											echo '<strong class="text-warning lang" key="Nivel 5"  style="cursor:pointer;">' . htmlspecialchars($firstLevelName) . '</strong><br>'; ?>
											<?php echo ($cant_Diamante_Tom . '/' . $cant_Diamante_Pos); ?>
										</div>
										<div class="row">
											<div class="slider-range-min row form-horizontal">
												<div class="col-md-12" style="padding-top: 9px;">
													<div class="slider slider-default" data-slide="<?php echo ($data_slide_diamante); ?>"></div>
												</div>
											</div>
										</div>
									</div>

							</div>
						</div>
					</div>
					<div class="widget widget-heading-simple widget-body-white margin-none">
						<div class="widget-body">
							<h5 class="text-uppercase strong separator bottom lang" key="Cursos">Cursos (<?php echo ($Data_Charges['charge']); ?>)</h5>
							<?php
							include('ver_perfil/det_trayectoria.php');
							?>
						</div>
					</div>
				</div>
			<?php
				$cant_ele++;
			} ?>
			<div class="tab-pane" id="search-autodirigidos">
				<div class="widget widget-heading-simple widget-body-simple text-right">
					<form class="input-group">
						<input type="text" class="form-control" placeholder="Buscar curso autodirigido ... " />
						<span class="input-group-btn"><button type="submit" class="btn btn-inverse">Buscar</button></span>
					</form>
				</div>
				<div class="widget widget-heading-simple widget-body-white margin-none">
					<div class="widget-body">
						<div class="row">
							<div class="col-md-12 center">
								<div class="row">
									<img src="../assets/images/distinciones/master.png" style="width: 70px;" alt="Oro"><br>
								</div>
							</div>
						</div>
						<h5 class="text-uppercase strong separator bottom lang" key="Cursos autodirigidos">Cursos autodirigidos</h5>
						<?php
						$idCharges_Auto .= "0";
						include('ver_perfil/det_autodirigidos.php');
						?>
					</div>
				</div>
			</div>
			<div class="tab-pane" id="search-sintrayectoria">
				<div class="widget widget-heading-simple widget-body-simple text-right">
					<form class="input-group">
						<input type="text" class="form-control" placeholder="Buscar curso autodirigido ... " />
						<span class="input-group-btn"><button type="submit" class="btn btn-inverse lang" key="Buscar">Buscar</button></span>
					</form>
				</div>
				<div class="widget widget-heading-simple widget-body-white margin-none">
					<div class="widget-body">
						<div class="row">
							<div class="col-md-12 center">
								<div class="row">
									<!-- <img src="../assets/images/distinciones/master.png" style="width: 70px;" alt="Oro"><br> -->
								</div>
							</div>
						</div>
						<h5 class="text-uppercase strong separator bottom lang" key="Cursos Sin trayectoria">Todos los Cursos</h5>
						<?php
						$idCharges_Auto .= "0";
						include('ver_perfil/det_sintrayectoria.php');
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>