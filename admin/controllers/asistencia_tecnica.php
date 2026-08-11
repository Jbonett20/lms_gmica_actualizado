<?php
//require_once("../src/security.php");
@session_start();
// $_SESSION['idUsuario'] = '16384';
// print_r($_POST);
$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/asistencia_tecnica.php');
            /*print_r( $_POST);*/
            switch ($_POST['opcn']) {

                case 'init':
                    $datos = Asistencia::getChat();
                    $list_chat = '';
                    foreach ($datos as $key => $value) {

                        //@session_start();
                        $right = $_SESSION['idUsuario'] == $value['creator'] ? 'right' : '';
                        $list_chat .= '<!-- Message to the right -->
                        <div class="direct-chat-msg '.$right.'">
                          <div class="direct-chat-info clearfix">
                            <span class="direct-chat-name pull-right">'.$value['first_name'].' '.$value['last_name'].'</span>
                            <span class="direct-chat-timestamp pull-left">'.substr($value['creation'], 10).'</span>
                          </div>
                          <!-- /.direct-chat-info -->
                          <img class="direct-chat-img" src="../../assets/images/usuarios/'.$value['image'].'" alt="message user image"><!-- /.direct-chat-img -->
                          <div class="direct-chat-text">
                          '.$value['message'].'
                          </div>
                          <!-- /.direct-chat-text -->
                        </div>';
                    }

                    $datos['list_chat'] = $list_chat;
                    echo json_encode( $datos );
                break;
                case 'insertar':
                    $datos = Asistencia::insertarChat( $_POST );
                    echo json_encode( $datos );
                    break;
                case 'cerrar_ticket':
                    $datos = Asistencia::cerrar_ticket( $_POST );
                    echo json_encode( $datos );
                    break;
                case 'subir_archivos':
                    $ruta = '../asistencia_tecnica/files/'.$_FILES['archivo']['name'];
                    if ( move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta) ) {
                          $json['error'] = false;
                          $json['msj'] = 'archivo enviado correctamente';
                          $json['ruta'] = $ruta;
                      } else {
                          $json['error'] = true;
                          $json['msj'] = 'No se pudo enviar el archivo';
                      }
                      echo json_encode($json);
                  break;
            }// fin switch $_POST['accion']

            break; // fin case POST

        case 'GET':
            /**/
        break;// fin case GET

    } // Fin switch $method
 ?>
