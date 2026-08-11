<?php


if(isset($_POST)){
    include_once('../models/rep_general.php');
    
    $dealers = RepGeneralesClass::consultaDealerXpais($_POST['countries']);
    echo json_encode($dealers);
}




unset($Generales_Class);