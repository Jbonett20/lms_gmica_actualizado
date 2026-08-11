<?php
//print_r( $_GET['txtbuscar']);

if(isset($_POST['opcn'])){

  if($_POST['opcn']=="like"){
    include_once('../models/biblioteca.php');
    $multimedias_Class = new Libraries();
    $resultado = $multimedias_Class->CrearLike($_POST['id']);

    $json = array();
    if($resultado>0){
      $json = array('error' => false, 'likes' => $resultado);
    }else{
      $json = array('error' => true);
    }
    echo json_encode($json);
  }elseif($_POST['opcn']=="views"){
    include_once('../models/biblioteca.php');
    $multimedias_Class = new Libraries();
    $resultado = $multimedias_Class->crearView($_POST['id']);
    $json = array();
    if($resultado>0){
      $json = array('error' => false, 'views' => $resultado);
    }else{
      $json = array('error' => true);
    }
    echo json_encode($json);
  }elseif($_POST['opcn']=="consultar_biblioteca") {
    include_once('../models/biblioteca.php');
        $multimedias_Class= new Libraries();
        $resultado = $multimedias_Class->consultar_biblioteca();
        //print_r($resultado);return;
        // $json = array();
        // if ($resultado>0) {
        //   $json = array('erro' => false,'consultar_biblioteca'=>$resultado);
        // }else{
        //   $json = array('error' => true, );
        // }
      echo  json_encode($resultado);
  }elseif($_POST['opcn']=="mostrar_botones") {
    include_once('../models/biblioteca.php');
        $multimedias_Class= new Libraries();
        $resultado = $multimedias_Class->mostrar_botones();
       
      echo  json_encode($resultado);
  }

}elseif(isset($_GET['txtbuscar']) ) {
  
    include_once('models/biblioteca.php');
     $multimedias_Class = new Libraries();
     $archivos = $multimedias_Class->buscar($_GET['txtbuscar']);
     unset($biblioteca_Class);
     
  }else{
    include_once('models/biblioteca.php');
    $multimedias_Class = new Libraries();
    $_GET['specialty_id'] = isset($_GET['specialty_id']) ? $_GET['specialty_id']: 4 ; 
    $archivos = $multimedias_Class->getLibrary($_GET['specialty_id']);
   
    unset($biblioteca_Class);
}

