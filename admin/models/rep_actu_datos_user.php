<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once(__DIR__ . '/../../config/init_db.php');
DB::$encoding = 'utf8';
class ReporteDatos
{

   public static function getDatos()
{
    try {
        $query ='SELECT DISTINCT lbd.*, u.first_name,u.last_name,u.identification,r.indicativo,r.region,h.headquarter,d.dealer 
                 FROM ludus_banners_users_datos lbd
                INNER JOIN ludus_users u
                ON lbd.usuarioid= u.user_id
                INNER JOIN ludus_region r 
                ON u.pais = r.region_id
                INNER JOIN ludus_headquarters h
                on u.headquarter_id = h.headquarter_id
                INNER JOIN ludus_dealers d 
                ON h.dealer_id = d.dealer_id
                GROUP BY lbd.usuarioid
                ORDER BY  lbd.fechacreacion DESC';
                $result = DB::query($query);
                if (!$result) {
                    return [
                        'success' => false,
                        'message' => 'No se encontraron datos.'
                    ];
                }
                return [
                    'success' => true,
                    'data' => $result
                ];
        

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Error al consultar.',
            'error' => $e->getMessage()
        ];
    }
}
public static function delete($data)
{ 
    try {
        $query = 'DELETE FROM ludus_banners_users_datos WHERE usuarioid = %i AND bannerid = %i';
        $result = DB::query($query, $data['usuarioid'], $data['bannerid']);
        if ($result) {
            return [
                'success' => true,
                'message' => 'Registro eliminado exitosamente.'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'No se pudo eliminar el registro.'
            ];
        }
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Error al eliminar el registro.',
            'error' => $e->getMessage()
        ];
    }
 }
}
