<?php  

include_once('models/menu.php');

$menu = new Menu();
$mostrar = $menu::mdlMenu();

