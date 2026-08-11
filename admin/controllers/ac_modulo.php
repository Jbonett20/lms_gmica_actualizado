<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Función auxiliar para eliminar directorios recursivamente
function eliminarDirectorio($dir)
{
  if (!file_exists($dir)) {
    return true;
  }

  if (!is_dir($dir)) {
    return unlink($dir);
  }

  foreach (scandir($dir) as $item) {
    if ($item == '.' || $item == '..') {
      continue;
    }

    if (!eliminarDirectorio($dir . DIRECTORY_SEPARATOR . $item)) {
      return false;
    }
  }

  return rmdir($dir);
}

if (isset($_POST['opcn'])) {
  include_once('../models/ac_modulo.php');
  $partes = parse_url($_SERVER['HTTP_REFERER']);
  parse_str($partes['query'], $vars);
  $_POST['module_id'] = $vars['id'];

  $obj = new Ac_modulo();
  if ($_POST['opcn'] == 'crear') {
    include_once('../src/funciones_globales.php');
    include_once('../../config/init_db.php');
    DB::$error_handler = false;
    DB::$throw_exception_on_error = true;
    $resultado = [];
    try {

      DB::startTransaction();
      $valida = $obj->valida_actividades($_POST, true);
      if ($valida['error']) {
        throw new Exception($valida["msj"]);
      }

      $adjunto = '';

      // Verificar si es un tipo WBT (Actividad WBT o Evaluacion WBT)
      $esWBT = ($_POST['tipo'] == 'Actividad WBT' || $_POST['tipo'] == 'Evaluacion WBT');

      if (isset($_FILES["adjunto"])) {
        $ruta = '../../assets/actividades/';
        $tmp_name = $_FILES["adjunto"]["tmp_name"];
        $image = $_FILES['adjunto']['name'];
        $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        // Si es WBT, procesar el archivo ZIP
        if ($esWBT) {
          // Validar que sea un archivo ZIP
          if ($extension != 'zip') {
            throw new Exception('Para actividades WBT el archivo debe ser .zip');
          }

          // Generar nombre aleatorio para la carpeta
          $carpetaWBT = 'couser' . uniqid() . '_' . time();
          $rutaCarpeta = $ruta . $carpetaWBT;

          // Crear la carpeta
          if (!mkdir($rutaCarpeta, 0755, true)) {
            throw new Exception('Error al crear la carpeta para el contenido WBT');
          }

          // Extraer el contenido del ZIP
          $zip = new ZipArchive;
          if ($zip->open($tmp_name) === TRUE) {
            $zip->extractTo($rutaCarpeta);
            $zip->close();

            // --- BUSCAR EL ARCHIVO DE INICIO EN EL MANIFIESTO ---
            $manifest_path = $rutaCarpeta . '/imsmanifest.xml';
            $archivo_inicio = 'index.html'; // Valor por defecto

            if (file_exists($manifest_path)) {
              $xml = simplexml_load_file($manifest_path);
              // SCORM guarda el archivo principal en el primer recurso con href
              if (isset($xml->resources->resource[0]['href'])) {
                $archivo_inicio = (string)$xml->resources->resource[0]['href'];
              }
            }

            // Guardar el archivo de inicio en la sesión POST para almacenarlo en BD
            $_POST['archivo_inicio'] = $archivo_inicio;

            // El adjunto es el nombre de la carpeta creada
            $adjunto = $carpetaWBT;
          } else {
            // Si falla la extracción, eliminar la carpeta creada
            eliminarDirectorio($rutaCarpeta);
            throw new Exception('Error al extraer el archivo ZIP');
          }
        } else {
          // Para tipos no-WBT, usar el método normal
          $iniciales = 'autoTrain_actividad_';
          $adjunto = Funciones::renombrar_y_subir_archivo($ruta, $tmp_name, $image, $iniciales, '');
        }
      } elseif ($esWBT) {
        // Si es WBT y no hay archivo, lanzar error
        throw new Exception('Para actividades WBT es obligatorio adjuntar un archivo .zip');
      }

      $_POST['review_id'] = ($_POST['tipo'] != 'Evaluacion' &&
        $_POST['tipo'] != 'Evaluacion Final' &&
        $_POST['tipo'] != 'Evaluacion Diagnostico') ? 0 : $_POST['review_id'];

      $_POST['adjunto'] = $adjunto;

      if ($_POST['tipo'] === 'Evaluacion Diagnostico') {
        $_POST['porcentaje'] = "0";
        $_POST['orden'] = "0";
      }
      http_response_code(200);
      $resultado = $obj->crearActividades($_POST);
      DB::commit();
    } catch (Exception $e) {
      DB::rollback();
      http_response_code(400);
      $resultado["message"] = $e->getMessage();
      $resultado["error_type"] = get_class($e);
    }

    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    echo json_encode($resultado);
    exit;
  } elseif ($_POST['opcn'] == 'borrar') {
    $adjunto = $obj->getActividad($_POST);
    if ($adjunto != '') {
      if (unlink('../../assets/actividades/' . $adjunto)) {
        $data = $obj->borrar($_POST);
      }
    } else {
      $data = $obj->borrar($_POST);
    }
    echo json_encode($data);
  } elseif ($_POST['opcn'] == 'cargar_editar') {
    $adjunto = $obj->pinta_edit($_POST);
    echo json_encode($adjunto);
  } elseif ($_POST['opcn'] == 'editar') {
    include_once('../src/funciones_globales.php');

    $adjunto = '';

    // Verificar si es un tipo WBT (Actividad WBT o Evaluacion WBT)
    $esWBT = ($_POST['tipo'] == 'Actividad WBT' || $_POST['tipo'] == 'Evaluacion WBT');

    if (isset($_FILES["adjunto1"])) {
      $ruta = '../../assets/actividades/';
      $tmp_name = $_FILES["adjunto1"]["tmp_name"];
      $image = $_FILES['adjunto1']['name'];
      $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

      // Si es WBT, procesar el archivo ZIP
      if ($esWBT) {
        // Validar que sea un archivo ZIP
        if ($extension != 'zip') {
          $result = ['error' => true, 'msj' => 'Para actividades WBT el archivo debe ser .zip'];
          echo json_encode($result);
          exit;
        }

        // Generar nombre aleatorio para la carpeta
        $carpetaWBT = 'couser' . uniqid() . '_' . time();
        $rutaCarpeta = $ruta . $carpetaWBT;

        // Crear la carpeta
        if (!mkdir($rutaCarpeta, 0755, true)) {
          $result = ['error' => true, 'msj' => 'Error al crear la carpeta para el contenido WBT'];
          echo json_encode($result);
          exit;
        }

        // Extraer el contenido del ZIP
        $zip = new ZipArchive;
        if ($zip->open($tmp_name) === TRUE) {
          $zip->extractTo($rutaCarpeta);
          $zip->close();

          // --- BUSCAR EL ARCHIVO DE INICIO EN EL MANIFIESTO ---
          $manifest_path = $rutaCarpeta . '/imsmanifest.xml';
          $archivo_inicio = 'index.html'; // Valor por defecto

          if (file_exists($manifest_path)) {
            $xml = simplexml_load_file($manifest_path);
            // SCORM guarda el archivo principal en el primer recurso con href
            if (isset($xml->resources->resource[0]['href'])) {
              $archivo_inicio = (string)$xml->resources->resource[0]['href'];
            }
          }

          // Guardar el archivo de inicio en la sesión POST para almacenarlo en BD
          $_POST['archivo_inicio'] = $archivo_inicio;

          // El adjunto es el nombre de la carpeta creada
          $adjunto = $carpetaWBT;
        } else {
          // Si falla la extracción, eliminar la carpeta creada
          eliminarDirectorio($rutaCarpeta);
          $result = ['error' => true, 'msj' => 'Error al extraer el archivo ZIP'];
          echo json_encode($result);
          exit;
        }
      } else {
        // Para tipos no-WBT, usar el método normal
        $iniciales = 'autoTrain_actividad_';
        $adjunto = Funciones::renombrar_y_subir_archivo($ruta, $tmp_name, $image, $iniciales, '');
      }
    }
    /* print_r($_POST); */
    $_POST['review_id'] = ($_POST['tipo'] != 'Evaluacion' && $_POST['tipo'] != 'Evaluacion Final') ? 0 : $_POST['review_id'];
    $_POST['adjunto1'] = $adjunto;
    $result = $obj->editar($_POST);
    echo json_encode($result);
  } elseif ($_POST['opcn'] == 'captipo') {

    $result = $obj->captipo($_POST);
    echo json_encode($result);
  }
  die();
}
if (isset($_GET['opcn'])) {
  include_once('models/ac_modulo.php');
  if (isset($_GET['id'])) {
    $obj = new Ac_modulo();
    $datos = $obj->getActividades($_GET['id']);
  }
  unset($obj);
  $json_data = json_encode($datos);
}
