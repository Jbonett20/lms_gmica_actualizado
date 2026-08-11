<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "../../../config/init_db.php";
DB::$error_handler = false;
DB::$throw_exception_on_error = true;
class Departamento{
    public static function listarDepartamentoXPais($id){
        $res = [];
        try {
            DB::$encoding = 'utf8';
            //code...
            $resultado = DB::query("SELECT z.zone, z.zone_id, a.area_id, a.area, s.status, r.region_id FROM ludus_zone z 
                INNER JOIN ludus_areas a ON z.zone_id = a.zone_id
                INNER JOIN ludus_status s ON z.status_id = s.status_id
                INNER JOIN ludus_region r ON z.region_id = r.region_id
                WHERE r.region_id = %i", $id);
            $res['error'] = false;
            $res['mensaje'] = 'Operacion Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
    public static function crear($data){
        $res = []; 
        try {
            //code...
            $departamento = $data[0]['value'];
            $idPais = $data[1]['value'];
            $existe = DB::query("SELECT
                                        *
                                    FROM
                                        ludus_zone z
                                    INNER JOIN ludus_region r ON
                                        z.region_id = r.region_id
                                    WHERE
                                        zone_id = '{$idPais}'");
            if($existe == '{$idPais}'){
                // throw new MeekroDBException("El Departamento se Encuentra Registrado.");
            }
           
            $resultado = DB::query("INSERT INTO ludus_zone(
                                                                zone,
                                                                region_id
                                                            )
                                                            VALUES(
                                                                '{$departamento}',
                                                               '{$idPais}'
                                                            )");
            $res['error'] = false;
            $res['mensaje'] = 'Operacion Exitosa, Departamento Agregado';
            $res['data'] = $resultado;
            $res['icono'] = 'success';
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            // $res['mensaje'] = $e->getMessage();
            // Personalizar el mensaje de error en función de tus necesidades
            if ($existe == $idPais) {
                $res['mensaje'] = 'El Departamento ya se encuentra registrado para este País.';
            } else {
                $res['mensaje'] = 'El Departamento ya se encuentra registrado para este País.';
            }
            $res['data'] = null;
            $res['icono'] = 'error';
        }
        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        DB::disconnect();
        return $res;
    }
    public static function listarDepartamentoXPaisAgrupado($id){
        $res = [];
        try {
            //code...
            $resultado = DB::query("SELECT z.zone_id, z.zone FROM ludus_zone z WHERE region_id = $id");
            $res['error'] = false;
            $res['mensaje'] = 'Operacion Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
    public static function listarCiudadesXDepartamento($idDepartamento) {
        $res = [];
        try {
            $resultado = DB::query("SELECT c.ciudad_id, c.ciudad FROM ludus_ciudad c WHERE departamento_id = %i", $idDepartamento);
            $res['error'] = false;
            $res['mensaje'] = 'Operacion Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
}
