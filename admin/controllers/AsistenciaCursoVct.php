<?php
if(isset($_POST)){
  include_once('../models/AsistenciaCursoVct.php');
  
   $response = Cursos::TomarAsistencia($_POST['scheduleId']);  

    echo json_encode($response);
   


}

