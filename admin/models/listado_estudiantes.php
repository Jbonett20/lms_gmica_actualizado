<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class datosUsurios
{
    public static function listar()
    {
        include_once('../../config/database.php');
        include_once('../../config/config.php');

        session_start();
        $DataBase_Acciones = new Database();
        $usuario = $_SESSION['idUsuario'];



        $query_sql = "SELECT DISTINCT 
                    *
                FROM 
                   lista_estudiantes 
                WHERE 
                   1
                    GROUP BY listaId
                    ORDER BY fechaCreacion ASC";
        $Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
        unset($DataBase_Acciones);
        return $Rows_config;
    }
    function consultaAllDatosCargos($prof, $status_id)
    {
        if ($prof == "js") {
            include_once('../../config/database.php');
            include_once('../../config/config.php');
        } else {
            include_once('../config/database.php');
            include_once('../config/config.php');
        }
        if ($status_id != '') {
            $status = "c.status_id = '$status_id'";
        } else {
            $status = "c.status_id > 0";
        }
        $query_sql = "SELECT c.charge_id, c.charge
						FROM ludus_charges c
						WHERE $status
						ORDER BY c.charge";
        $DataBase_Class = new Database();
        $Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
        unset($DataBase_Class);
        return $Rows_config;
    }
    function consultaNiveles($prof)
    {
        if ($prof == "js") {
            include_once('../../config/database.php');
            include_once('../../config/config.php');
        } else {
            include_once('../config/database.php');
            include_once('../config/config.php');
        }
        $query_sql = "SELECT c.level_id, c.level
						FROM ludus_level c
						ORDER BY c.level";
        $DataBase_Class = new Database();
        $Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
        unset($DataBase_Class);
        return $Rows_config;
    }
    public static function consultaEstudiantes($chargeId)
    {

        include_once('../../config/database.php');
        include_once('../../config/config.php');

        $query_sql = "SELECT u.user_id,CONCAT(u.first_name,'',u.last_name) as estudiante,ru.rol_id, u.status_id FROM ludus_users u 
                        INNER JOIN ludus_roles_users ru
                        ON u.user_id = ru.user_id
                        INNER JOIN ludus_charges_users chu
                        ON u.user_id = chu.user_id
                        where ru.rol_id= 6 AND chu.charge_id =$chargeId  AND u.status_id=1";
        $DataBase_Class = new Database();
        $Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
        unset($DataBase_Class);
        return $Rows_config;
    }
    public static function crearLista($data)
    {
        include_once('../../config/init_db.php');

        $nombre = $data['name'];
        $estudiantes = $data['estudiantes'];
        $cargos = $data['cargos'];
        $level = $data['level'];
        $status_id = $data['status_id'];

        $exisLista = "SELECT nombre FROM lista_estudiantes where nombre='$nombre'";
        $resultadoNombreLista = DB::queryFirstRow($exisLista);
        if ($resultadoNombreLista) {
            return ['status' => 'error', 'message' => 'Nombre de lista ya existe'];
        }
        $queryLista = "INSERT INTO lista_estudiantes (nombre, status_id, cargos_id, level_id)
                       VALUES ('$nombre', $status_id, $cargos, $level)";

        DB::query($queryLista);

        $listaId = DB::insertId();;

        if ($listaId) {
            foreach ($estudiantes as $estudianteId) {
                $insertEstudiantesQuery = "INSERT INTO estudiantes_lista (listaId, userId) 
                                           VALUES ($listaId, $estudianteId)";
                DB::query($insertEstudiantesQuery);
            }

            return ['status' => 'success', 'message' => 'Lista creada con éxito'];
        } else {
            return ['status' => 'error', 'message' => 'Error al crear la lista'];
        }
    }

    public static function getListaId($listaId)
    {
        include_once('../../config/init_db.php');

        $lista = "SELECT * FROM lista_estudiantes WHERE listaId=$listaId";
        $resultadoLista = DB::queryFirstRow($lista);
        $chargeId = $resultadoLista['cargos_id'];
        $estudiantesQuery = "SELECT u.user_id,CONCAT(u.first_name,'',u.last_name) as estudiante,ru.rol_id, u.status_id FROM ludus_users u 
                        INNER JOIN ludus_roles_users ru
                        ON u.user_id = ru.user_id
                        INNER JOIN ludus_charges_users chu
                        ON u.user_id = chu.user_id
                        where ru.rol_id= 6 AND chu.charge_id =$chargeId  AND u.status_id=1";
        $estudiantes = DB::query($estudiantesQuery);

        $estudiantesListaQuery = "SELECT el.userId
                              FROM estudiantes_lista el
                              WHERE el.listaId = $listaId";
        $estudiantesEnLista = DB::query($estudiantesListaQuery);
        $estudiantesEnListaIds = array_column($estudiantesEnLista, 'userId');

        $trayectoriasQuery = "SELECT c.charge_id, c.charge
                          FROM ludus_charges c
                          WHERE c.charge_id =$chargeId AND c.status_id = 1";
        $trayectorias = DB::query($trayectoriasQuery);

        $nivelesQuery = "SELECT level_id, level FROM ludus_level WHERE  1";
        $niveles = DB::query($nivelesQuery);

        $resultado = [
            'lista' => $resultadoLista,
            'estudiantes' => $estudiantes,
            'estudiantesEnLista' => $estudiantesEnListaIds,
            'trayectorias' => $trayectorias,
            'niveles' => $niveles
        ];

        return $resultado;
    }
    public static function editarLista($data)
    {
        include_once('../../config/init_db.php');

        $lista_Id = $data['listaId'];
        $nombre = $data['name'];
        $estudiantes = $data['estudiantes'];
        $cargos = $data['cargos'];
        $level = $data['level'];
        $status_id = $data['status_id'];




        $deleteListaQuery = "DELETE FROM lista_estudiantes WHERE listaId = $lista_Id";
        DB::query($deleteListaQuery);


        $deleteEstudiantesQuery = "DELETE FROM estudiantes_lista WHERE listaId = $lista_Id";
        DB::query($deleteEstudiantesQuery);


        $queryLista = "INSERT INTO lista_estudiantes (nombre, status_id, cargos_id, level_id)
                   VALUES ('$nombre', $status_id, $cargos, $level)";

        DB::query($queryLista);


        $listaId = DB::insertId();

        if ($listaId) {

            foreach ($estudiantes as $estudianteId) {
                $insertEstudiantesQuery = "INSERT INTO estudiantes_lista (listaId, userId) 
                                       VALUES ($listaId, $estudianteId)";
                DB::query($insertEstudiantesQuery);
            }

            return ['status' => 'success', 'message' => 'Lista actualizada con éxito'];
        } else {
            return ['status' => 'error', 'message' => 'Error al actualizar la lista'];
        }
    }
    public static function getUsuariosPorLista($listaId)
    {
        include_once('../../config/init_db.php');

        // Primero, obtener el nombre de la lista
        $queryNombreLista = "SELECT nombre FROM lista_estudiantes WHERE listaId = $listaId";
        $resultNombreLista = DB::query($queryNombreLista);
        $nombreLista = $resultNombreLista[0]['nombre'];

        // Obtener los usuarios de la lista
        $queryUsuarios = "SELECT 
                u.user_id, 
                u.first_name, 
                u.last_name, 
                u.identification, 
                u.email, 
                u.phone, 
                h.headquarter, 
                d.dealer
              FROM 
                ludus_users u
              INNER JOIN estudiantes_lista el ON u.user_id = el.userId
              LEFT JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
              LEFT JOIN ludus_dealers d ON h.dealer_id = d.dealer_id
              WHERE el.listaId = $listaId";

        $usuarios = DB::query($queryUsuarios);

        return [
            'usuarios' => $usuarios,
            'nombreLista' => $nombreLista
        ];
    }

    public static function eliminarLista($listaId)
    {
        include_once('../../config/init_db.php');
        $deleteEstudiantesQuery = "DELETE FROM estudiantes_lista WHERE listaId = $listaId";
        DB::query($deleteEstudiantesQuery);
        $deleteListaQuery = "DELETE FROM lista_estudiantes WHERE listaId = $listaId";
        DB::query($deleteListaQuery);

        return ['status' => 'success', 'message' => 'Lista eliminada con éxito'];
    }

    public static function buscarListas($scheduleId)
    {
        $response = [];
        if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] > 5) {
            try {

                $ruta = (file_exists('../../config/init_db.php')) ? '../../config/init_db.php' : '../config/init_db.php';
                include_once($ruta);

                $querySchedule = "SELECT GROUP_CONCAT(lch.charge_id) AS charges, lch.level_id 
                                  FROM ludus_charges_courses lch 
                                  WHERE lch.course_id = (
                                      SELECT s.course_id 
                                      FROM ludus_schedule s 
                                      WHERE s.schedule_id = %i
                                  )";
                $resSchedule = DB::queryFirstRow($querySchedule, $scheduleId);

                if (!$resSchedule || empty($resSchedule['charges'])) {
                    return  $response;
                }

                $chargesList = array_map('intval', explode(',', $resSchedule['charges']));

                $levelId = (int)$resSchedule['level_id'];
                $placeholders = implode(',', array_fill(0, count($chargesList), '%i'));

                $query = "SELECT el.userId
                          FROM lista_estudiantes le 
                          INNER JOIN estudiantes_lista el ON le.listaId = el.listaId 
                          WHERE le.level_id = %i 
                          AND le.cargos_id IN ($placeholders)
                          GROUP BY el.userId";

                $params = array_merge([$levelId], $chargesList);
                $datos = DB::queryFirstColumn($query, ...$params);

                $queryInvitados = "SELECT user_id FROM ludus_invitation WHERE schedule_id = %i";
                $invitados = DB::queryFirstColumn($queryInvitados, $scheduleId);

                $invitados = array_map('intval', $invitados);

                $noInvitados = array_values(array_filter($datos, function ($id) use ($invitados) {
                    return !in_array($id, $invitados);
                }));

                $userIdsLista = implode(',', ($noInvitados));
                // verificamos la cantidad de usuarios que por empresa
                $CantUserdDealer = "SELECT h.dealer_id, COUNT(u.user_id) AS cantidad_usuarios FROM ludus_users u 
                                            INNER JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id INNER JOIN ludus_dealers d
                                            ON h.dealer_id = d.dealer_id WHERE u.user_id IN ($userIdsLista) GROUP BY h.dealer_id";
                $resCantUserdDealer = DB::query($CantUserdDealer);

                //verificamos la cantidad de cupos q hay por empresa
                $cuposDealer = "SELECT dealer_id, max_size FROM  ludus_dealer_schedule where schedule_id=$scheduleId GROUP BY dealer_id";
                $resCuposDealer = DB::query($cuposDealer);

                // Convertimos los arrays en estructuras asociativas para facilitar la comparación
                $usuariosPorDealer = [];
                foreach ($resCantUserdDealer as $item) {
                    $usuariosPorDealer[$item['dealer_id']] = (int)$item['cantidad_usuarios'];
                }

                $cuposPorDealer = [];
                foreach ($resCuposDealer as $item) {
                    $cuposPorDealer[$item['dealer_id']] = (int)$item['max_size'];
                }

                // Validamos si algún dealer supera el cupo
                $excedeCupo = false;
                foreach ($usuariosPorDealer as $dealerId => $cantidadUsuarios) {
                    $maxSize = $cuposPorDealer[$dealerId] ?? 0; // Si no hay cupo registrado, asumimos 0
                    if ($cantidadUsuarios > $maxSize) {
                        $excedeCupo = true;
                        break;
                    }
                }

                // Si se excede el cupo en al menos una empresa, se retorna vacío
                if ($excedeCupo) {
                    $response = [];
                } else {
                    $response = $noInvitados;
                }
            } catch (Exception $e) {
                $response = ['status' => 'error', 'message' => $e->getMessage()];
            } catch (MeekroDBException $e) {
                $response = ['status' => 'error', 'message' => $e->getMessage()];
            }
        }


        return $response;
    }
}
