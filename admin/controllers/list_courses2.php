<?php
if(isset($_POST['opcn'])){
  include_once('../models/list_courses2.php');
  $multimedias_Class = new Libraries();
  switch ($_POST['opcn']) {
    case 'consultarcursos':
              $en_proceso = $multimedias_Class->consulta_CA_Inscrito($_POST['specialty_id']); // Consultar todos los cursos a los que está incrito de a cuerdo a la especialidad
              $finalizados = $multimedias_Class->consulta_CA_Finalizado_S($_POST['specialty_id']); //Cursos que ha finalizado y quiere repasar de acuerdo a la especialidad
              $disponible = $multimedias_Class->consulta_CA_Disponible($_POST['specialty_id']); //Cursos que tiene disponibles para inscripción, de acuerdo a la especialidad
              if(is_array($en_proceso) and is_array($finalizados) and is_array($disponible)){
                  $datos_listos = ['error' => false, 'en_proceso' => $en_proceso, 'disponible' => $disponible, 'finalizados' => $finalizados, 'token' => md5("GMAcademy"), '_valSco' => md5("GMColmotores")];
              }else{
                   $datos_listos = ['error' => true, 'mensaje' => $en_proceso];
              }
              echo json_encode($datos_listos);
          break;

          case 'buscar':
              $encontrados = $multimedias_Class->buscar_curso($_POST['texto_buscar']); //Cursos que tiene disponibles para inscripción, de acuerdo a la especialidad
              if(is_array($encontrados)){
                  $datos_listos = ['error' => false, 'encontrados' => $encontrados, 'token' => md5("GMAcademy"), '_valSco' => md5("GMColmotores")];
              }else{
                   $datos_listos = ['error' => true, 'mensaje' => $encontrados];
              }
              echo json_encode($datos_listos);
          break;

        return false; // en switch
       }
}
unset($biblioteca_Class);
