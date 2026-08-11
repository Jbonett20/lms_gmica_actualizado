<?php
if(isset($_POST['opcn'])){
  include_once('../models/encuestas_pendientes.php');
  $obj = new Encuestas_pendientes();
if($_POST['opcn']=="guardarEncuesta"){
    $resultado = $obj->guardarEncuesta_mfr( $_POST );
    echo json_encode($resultado);
  }
}

