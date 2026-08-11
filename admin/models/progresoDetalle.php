<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
session_start();

class progresCursosUser
{
    public static function progresoCurso($cursoId)
    {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
        $userId = $_SESSION['idUsuario'];
        $DataBase_Acciones = new Database();
        // Obtener información del curso principal 

        $queryCurso = "SELECT c.course_id, c.course, c.type, c.certificado, c.cursoscertificados,score
                                        FROM ludus_courses c 
                                        LEFT JOIN (SELECT m_r.course_id, MAX(tm.date_creation) AS date_creation, AVG(tm.score) AS score 
                                                FROM ludus_modules m_r 
                                                JOIN (SELECT module_id, date_creation, MAX(score) AS score 
                                                        FROM ludus_modules_results_usr 
                                                        WHERE user_id = '$userId' 
                                                        GROUP BY module_id) tm 
                                                ON m_r.module_id = tm.module_id 
                                                GROUP BY m_r.course_id) re 
                                        ON c.course_id = re.course_id 
                                        WHERE c.course_id = $cursoId 
                                        ORDER BY re.date_creation DESC, c.course";
        $cursoData = $DataBase_Acciones->SQL_SelectRows($queryCurso);

        //traemos todos los cursosen general de ese usuario

        $query_sql = "SELECT DISTINCT
						lc.course_id,
						lc.course,
						lc.type,
						lc.date_creation AS fechacreacion,
						lm.module_id,
						lc.newcode,
						COALESCE(MAX(lmr.score), 0) AS score,
						COALESCE(lmr.date_creation, '') AS date_creation,
						cs.cerrado,
						CASE
							WHEN cs.cerrado IN (0,1) THEN 'PROCESO'
							WHEN lmr.module_id IS NULL THEN 'Sin nota'
							WHEN MAX(lmr.score) >= 80 THEN 'GANADO'
							WHEN MAX(lmr.score) < 80 THEN 'PERDIDO'
							ELSE 'PERDIDO'
						END AS status
					FROM ludus_courses lc
					INNER JOIN ludus_charges_courses lcc 
						ON lc.course_id = lcc.course_id
					INNER JOIN (
						SELECT
							course_id,
							MIN(module_id) AS module_id
						FROM ludus_modules
						GROUP BY course_id
					) lm ON lm.course_id = lcc.course_id
					LEFT JOIN (
						SELECT 
							module_id,
							date_creation,
							MAX(score) AS score
						FROM ludus_modules_results_usr
						WHERE user_id = $userId
						GROUP BY module_id, date_creation
					) lmr ON lmr.module_id = lm.module_id
					LEFT JOIN (
						SELECT 
							s.course_id, 
							MAX(s.calificacion_curso) AS cerrado
						FROM ludus_schedule s
						GROUP BY s.course_id
					) cs ON cs.course_id = lc.course_id
					WHERE 1=1
					GROUP BY
						lc.course_id, lc.course, lc.type, lc.date_creation, lm.module_id, lc.newcode, 
						cs.cerrado, lmr.module_id, lmr.date_creation, lcc.charge_course_id
					ORDER BY
						lcc.level_id ASC,
						lc.course,lc.course_id;";

			$TotalCursos = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
			$resultado = [];
			//ahora filtraremos los cursos 

			if (!empty($cursoData) && isset($cursoData['cursoscertificados'])) {
				// Filtrar los cursos donde sean diferentes al cursoId
				$cursosIds = explode(',', $cursoData['cursoscertificados']);

				foreach ($TotalCursos as $key => $value) {
					$cursoIdTotalCursos = $value['course_id'];
					if (in_array($cursoIdTotalCursos, $cursosIds)) {
						$resultado[] = $value;
						}
					}
				}
        return $resultado;
    }
}
