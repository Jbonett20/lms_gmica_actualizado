<?php

class Archivo
{
    public static function guardar($archivo, $nombre, $directorio)
    {
        $data = [];
        try {
            if (!is_dir($directorio)) {
                if (!mkdir($directorio, 0755, true)) {
                    throw new Exception('No se pudo crear el directorio ' . $directorio);
                }
            }
            // Verificar si se envió un archivo y si no hubo errores al cargarlo
            if (!isset($archivo['name']) || $archivo['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("No se ha seleccionado ningún archivo o ocurrió un error al cargarlo.");
            }
            // Obtener la información del archivo
            $nombreOriginal = $archivo['name'];
            $tipoArchivo = $archivo['type'];
            $tamanioArchivo = $archivo['size'];
            $archivoTemporal = $archivo['tmp_name'];
            $type = $archivo['type'];
            $extension = $type ==="audio/webm" ? "webm" : pathinfo($nombreOriginal, PATHINFO_EXTENSION);
            $nuevoNombre = $nombre . "." . $extension;
            $rutaDestino = $directorio . "/" . $nuevoNombre;
            if (!move_uploaded_file($archivoTemporal, $rutaDestino)) {
                throw new Exception("Error al mover el archivo al destino.");
            }
            $data["error"] = false;
            $data["message"] = "";
            $data["getQuery"] = "";
            $data["nombre"] = $nuevoNombre;
        } catch (Exception $e) {
            $data["error"] = true;
            $data["message"] = $e->getMessage();
            $data["getQuery"] = "";
        }
        return $data;
    }
}
