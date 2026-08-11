<?php
if(isset($_POST)){
  include_once('../models/getCursoVct.php');
  
  $response = Cursos::Index($_POST['course_id']);


    echo json_encode($response);
  


 


}

