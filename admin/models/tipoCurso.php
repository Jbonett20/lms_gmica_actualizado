<?php
Class CursoAll {
	public static function listar($id){
       
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = (" SELECT
    lma.tipo,
    lc.type AS tipocursos,
	lc.course_id,
	ls.schedule_id
FROM
    ludus_activities_schedule las
INNER JOIN ludus_modules_activities lma ON
    las.activity_id = lma.activity_id
INNER JOIN ludus_schedule ls ON
    las.schedule_id = ls.schedule_id
INNER JOIN ludus_courses lc ON
    ls.course_id = lc.course_id
WHERE
    las.activity_schedule_id = $id");
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config[0];
	}
}
