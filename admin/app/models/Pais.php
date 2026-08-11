<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "../../../config/init_db.php";
DB::$error_handler = false;
DB::$throw_exception_on_error = true;
class Pais{
    public static function listar(){
        $res = [];
        try {
            //code...
            $resultado = DB::query("SELECT r.region, r.img, r.region_id AS id_pais FROM ludus_region r");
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
    public static function crear($data){


    $res = [];

    try {

        $pais = $data[0]['pais'];
        $indicativo = $data[1]['indicativo'];

        $existe = DB::queryFirstRow(
            "SELECT * FROM ludus_region WHERE region = %s",
            $pais
        );

        if($existe){
            throw new MeekroDBException("Este País ya Existe.");
        }

        $resultado = DB::query(
            "INSERT INTO ludus_region(
                region,
                indicativo,
                status_id
            ) VALUES(
                %s,
                %s,
                %i
            )",
            $pais,
            $indicativo,
            1
        );

        $res['error'] = false;
        $res['mensaje'] = 'País Creado Exitosamente';
        $res['data'] = $resultado;
        $res['icono'] = 'success';

    } catch (MeekroDBException $e) {

        $res['error'] = true;
        $res['mensaje'] = $e->getMessage();
        $res['data'] = null;
        $res['icono'] = 'error';
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;

    DB::disconnect();

    return $res;
}
    public static function consultarPaisXId($idPais){
        $res = [];
        
        try {
            //code...
            $resultado = DB::queryFirstRow("SELECT region, region_id, indicativo FROM ludus_region WHERE region_id = %i", $idPais);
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

    $name = $data['editarPais'];
    $idPaisEditar = $data['idPaisEditar'];
    $indicativo = $data['editarindicativoPais'];

    try {

        $resultado = DB::query(
            "UPDATE ludus_region
             SET
                region = %s,
                indicativo = %s
             WHERE
                region_id = %i",
            $name,
            $indicativo,
            $idPaisEditar
        );

        $res['error'] = false;
        $res['mensaje'] = 'Operación Exitosa';
        $res['data'] = $resultado;

    } catch (MeekroDBException $e) {

        $res['error'] = true;
        $res['mensaje'] = $e->getMessage();
        $res['data'] = null;
    }

    return $res;
}
}
