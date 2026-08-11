<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
Class Cursos_pro {
public static function listarCursos(){
    include_once('../../config/database.php');
    include_once('../../config/config.php');
    $DataBase_Acciones = new Database();
    session_start();
    $usuario =$_SESSION['idUsuario'];
    $rolId = $_SESSION['id_rol'][0]['rol_id'];
    $where = 'AND 1';
    ($rolId == 1) ? $where : $where = "AND ls.teacher_id = '$usuario'";
    $query_sql = "SELECT 
    ls.*,
    c.course_id,
    c.course,
    c.type AS course_type,
    m.module_id,
    m.module,
    m.type,
    CASE 
        WHEN ls.finalizado = 1 AND ls.calificado = 1 THEN 'Calificado'
        ELSE 'Activo'
    END AS estado,
    CASE 
        WHEN ls.finalizado = 1 AND ls.calificado = 1 THEN '#808080'
        ELSE '#fff'
    END AS color
FROM 
    ludus_schedule ls
    INNER JOIN ludus_courses c ON ls.course_id = c.course_id
    INNER JOIN ludus_modules m ON ls.module_id = m.module_id  
WHERE 
    ls.status_id = 1 AND ls.finalizado=1
    AND c.status_id = 1 AND m.status_id = 1 $where";

$DataBase_Acciones = new Database();
$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
unset($DataBase_Acciones);
return $Rows_config;
}
}