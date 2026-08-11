<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "../../../config/init_db.php";
DB::$error_handler = false;
DB::$throw_exception_on_error = true;
class Ciudad{
    public static function crear($data){
        $res = [];
        try {
            // ... (código previo) 
            $idDepartamento = $data[0]['value'];
            $ciudad = $data[1]['value'];
    
            $existeQuery = DB::queryFirstRow("SELECT
                                                *
                                            FROM
                                                ludus_areas a
                                            WHERE
                                                a.area = %s AND
                                                a.zone_id = %i", $ciudad, $idDepartamento);
               // si la ciudad existe en BD
            if ($existeQuery) {
                if ($existeQuery['status_id'] == 1) {
                    $res['mensaje'] = 'La Ciudad ya está Registrada en el Departamento.';
                } else {
                    $res['mensaje'] = 'La Ciudad ya está Registrada pero está Deshabilitada en el Departamento.';
                }
                $res['error'] = true;
                $res['data'] = null;
                $res['icono'] = 'error';
                // Validar si se proporcionaron los datos necesarios
            } else if (!isset($data[0]['value']) || empty($data[0]['value'])) {
                $res['error'] = true;
                $res['mensaje'] = 'Debe Proporcionar el Departamento.';
                $res['data'] = null;
                $res['icono'] = 'error';     
            }
             else {
                // La ciudad no existe, entonces la insertamos
                $resultado = DB::query("INSERT INTO ludus_areas(
                                        area,
                                        zone_id,
                                        date_creation,
                                        status_id
                                    )
                                    VALUES(
                                        %s,
                                        %i,
                                         now(),
                                         1
                                    )", $ciudad, $idDepartamento);
    
                $res['error'] = false;
                $res['mensaje'] = 'Operación Exitosa, Ciudad Agregada al Departamento.';
                $res['data'] = $resultado;
                $res['icono'] = 'success';
            }
    
        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Ha Ocurrido un Error al Ejecutar la Operación.';
            $res['data'] = null;
            $res['icono'] = 'error';
        }
        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        DB::disconnect();
        return $res;
    }
    public static function listarCiudadXDepartamento($departamento){
        $res = [];
        try {
            //code...
            $resultado = DB::query("SELECT area_id, area FROM ludus_areas WHERE zone_id = %s", $departamento);
            $res['error'] = false;
            $res['mensaje'] = 'Operación Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
    public static function listarCiudadAll(){
        $res = [];
        try {
            //code...
            $resultado = DB::query("SELECT
                                            a.area_id,
                                            CONCAT(
                                                r.region,
                                                ' - ',
                                                z.zone,
                                                ' - ',
                                                a.area
                                            ) AS ciudad
                                        FROM
                                            ludus_areas a
                                        INNER JOIN ludus_zone z ON
                                            a.zone_id = z.zone_id
                                        INNER JOIN ludus_region r ON
                                            z.region_id = r.region_id
                                            ORDER BY ciudad");
            $res['error'] = false;
            $res['mensaje'] = 'Operación Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
    public static function editar($data){
        
        $res = [];
        try {
            //code...
            $resultado = DB::query("UPDATE
                                        ludus_areas
                                    SET
                                        area = '{$data['nombCiudad']}',
                                        zone_id = '{$data['selectCiuDept']}'
                                             
                                    WHERE
                                        area_id = '{$data['idCiu']}'
                                    ");
            $res['error'] = false;
            $res['mensaje'] = 'Operación Exitosa';
            $res['data'] = $resultado;
            $res['icono'] = 'success';
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
            $res['icono'] = 'error';
        }
        return $res;
    }

}