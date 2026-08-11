<?php

$menu = true;
include('controllers/trayectoria.php');
$invitado = Fcn_TieneRolValue(15);
include('controllers/menu.php'); ?>

<ul class="topnav pull-left">
  <?php foreach ($mostrar as $key => $value) { ?>
  <li class="dropdown dd-1" style="z-index: 2000;">
    <a data-toggle="dropdown" class="lang dropdown-toggle <?php echo $value['icono']; ?> "
      key="<?php echo $value['menu']; ?>">
      <i id="icon-submenu-top"></i><?php echo $value['menu']; ?> <span class="<?php if (!empty($value['subMenu'])) {
																		echo ('caret');
																	} ?>"></span></a>
    <?php if (!empty($value['subMenu'])) { ?>
    <ul class="dropdown-menu pull-left" style="z-index: 9999;">
      <?php foreach ($value['subMenu'] as $key2 => $value2) { ?>
      <li class="dropdown <?php if (!empty($value2['subMenu'])) {
												echo 'submenu';
											} ?> <?php if ($location == 'home') { ?><?php } ?>"><a href="<?php echo $value2['target']; ?>"
          class="<?php echo $value2['icono']; ?> sub-lang"
          key="<?php echo $value2['menu']; ?>"><i id="icon-submenu-top"></i><?php echo $value2['menu']; ?></a>
        <ul class="dropdown-menu submenu-show submenu-hide pull-right">
          <?php if (!empty($value2['subMenu'])) {
									foreach ($value2['subMenu'] as $key3 => $value3) { ?>
          <li><a href="<?php echo $value3['target']; ?>"
              class="<?php echo $value3['icono']; ?>"><i></i><?php echo $value3['menu']; ?></a></li>
          <?php }
								} ?>

        </ul>
      </li>
      <?php } ?>
    </ul>
    <?php } ?>
  </li>
  <?php } ?>

  <?php
	$opciones = [
		'cost' => 12,
	];
	$nombre 		= $_SESSION["NameUsuario"];
	$identificacion = $_SESSION["identification"];
	$email 			= $_SESSION["eMailUsuario"];
	$img 			= $_SESSION["imagen"];
	$hash 			= "C0ntr0lS9l9s/202o*Auto_7ra1n" . $identificacion . "" . date("Y-m-d");
	$token 			= password_hash($hash, PASSWORD_BCRYPT, $opciones);
	?>
  <!-- <?php foreach ($_SESSION['id_rol'] as $key => $value) { ?>

		<?php if ($value['rol_id'] == 1) { ?>

			<!-- //servidor https://autotrain.com.co/Tickets/admin/
					https://localhost/home/Tickets/admin/
			   -->
  <!--<li class="dropdown"><a href="https://autotrain.com.co/Tickets/admin/ingreso.php?token=<?php echo $token; ?>&nombre=<?php echo $nombre; ?>&identificacion=<?php echo $identificacion; ?>&email=<?php echo $email; ?>&img=<?php echo $img; ?>&plataforma_id=4&rol_id=1" class="glyphicons conversation" target="_blank"><i> </i>Tickets Reply</a></li>-->

  <?php } elseif ($value['rol_id'] == 2) { ?>
  <!--<li class="dropdown"><a href="https://autotrain.com.co/Tickets/admin/ingreso.php?token=<?php echo $token; ?>&nombre=<?php echo $nombre; ?>&identificacion=<?php echo $identificacion; ?>&email=<?php echo $email; ?>&img=<?php echo $img; ?>&plataforma_id=4&rol_id=2" class="glyphicons conversation" target="_blank"><i> </i>Crear Tickets</a></li>-->
  <?php } ?>

  <?php  } ?>
  <!-- <select id="idioma">
    <option value="es">Espa���ol</option>
    <option value="en">English</option>
  </select> -->
  <div class="contenedor-flags">
    <img class="img-flag" id="lenguage-en" src="../assets/images/us.svg" data-lenguage="en" alt="EN">
    <img class="img-flag" id="lenguage-es" src="../assets/images/es.svg" data-lenguage="es" alt="ES">
  </div>
  <!-- este li con identificador  "google_translate_element" hace parte del traductor de google-->
  <!-- <li><div id="google_translate_element" class="google"></div></li>  -->
</ul>