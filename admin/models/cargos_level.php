<?php

class charges_level
{

    public static function listar($id)
    {
        include_once('../../config/init_db.php');
        @session_start();
        DB::$encoding = 'utf8';
        $level = "SELECT * FROM ludus_level l ORDER BY l.level ASC";
        $res = DB::query($level);
        $charges_level = "SELECT
        lcl.id_charges_level,
        lcl.charge_id,
        lcl.level_id,
        l.level,
        lcl.personalizado
        FROM
        ludus_charges_level lcl
        INNER JOIN ludus_level l ON
        lcl.level_id = l.level_id
        WHERE
        lcl.charge_id = $id
        ORDER BY
        l.level ASC";
        $char_lev = DB::query($charges_level);
        $result = [
            'levels' => $res,
            'charges' => []
        ];

        if (!empty($char_lev)) {
            foreach ($char_lev as $charge) {
                $result['charges'][] = $charge;
            }
        }
        return $result;
    }

    public static function establecer($data)
    {
        include_once('../../config/init_db.php');
        @session_start();
        DB::$encoding = 'utf8';

        // Obtener todos los nombres personalizados existentes para los charge_ids
        $chargeIds = array_column($data, 'idChaLevel');
        $personalizadosQuery = "SELECT charge_id, personalizado FROM ludus_charges_level 
                                WHERE charge_id IN (" . implode(',', array_map('intval', $chargeIds)) . ")";
        $existingPersonalizados = DB::query($personalizadosQuery);

        // Organizar los personalizados por charge_id
        $personalizadosPorChargeId = [];
        foreach ($existingPersonalizados as $row) {
            $personalizadosPorChargeId[$row['charge_id']][] = $row['personalizado'];
        }

        foreach ($data as $levelId => $info) {
            $nombrePersonalizado = strtoupper(trim($info['nombrePersonalizado']));
            $chargeid = $info['idChaLevel'];
            $nivelId = $info['nivelId'];

            // Verificar si el nombre personalizado ya existe para el mismo charge_id
            if (isset($personalizadosPorChargeId[$chargeid])) {
                if (in_array($nombrePersonalizado, $personalizadosPorChargeId[$chargeid])) {
                    // Si estamos actualizando un registro y el nombre ya existe, seguimos
                    $existingQuery = "SELECT id_charges_level FROM ludus_charges_level 
                                      WHERE level_id = $nivelId AND charge_id = $chargeid";
                    $existing = DB::query($existingQuery);

                    if (!empty($existing)) {
                        // Actualizar registro existente
                        $updateQuery = "UPDATE ludus_charges_level SET personalizado = '$nombrePersonalizado' 
                                        WHERE level_id = $nivelId AND charge_id = $chargeid";
                        DB::query($updateQuery);
                    } else {
                        // Insertar nuevo registro si no existe
                        $insertQuery = "INSERT INTO ludus_charges_level (charge_id, level_id, personalizado) 
                                        VALUES ($chargeid, $nivelId, '$nombrePersonalizado')";
                        DB::query($insertQuery);
                    }
                    continue; // Continuar al siguiente registro
                }
            }

            // Si no hay duplicados, insertar o actualizar como corresponde
            $existingQuery = "SELECT id_charges_level FROM ludus_charges_level 
                              WHERE level_id = $nivelId AND charge_id = $chargeid";
            $existing = DB::query($existingQuery);

            if (!empty($existing)) {
                // Actualizar registro existente
                $updateQuery = "UPDATE ludus_charges_level SET personalizado = '$nombrePersonalizado' 
                                WHERE level_id = $nivelId AND charge_id = $chargeid";
                DB::query($updateQuery);
            } else {
                // Insertar nuevo registro
                $insertQuery = "INSERT INTO ludus_charges_level (charge_id, level_id, personalizado) 
                                VALUES ($chargeid, $nivelId, '$nombrePersonalizado')";
                DB::query($insertQuery);
            }
        }

        return ['status' => 'success', 'message' => 'Cambios guardados correctamente.'];
    }
}
