<?php
if(isset($_GET["activity_schedule_id"])){
	include('./models/tipoCurso.php');
    $infCurso = CursoAll::listar($_GET["activity_schedule_id"]);
}
?>