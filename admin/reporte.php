<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  
    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">


  
    <title>AutoTrain</title>
  </head>
  <body>
     <div class="contenedor" style="padding-bottom: 50px" >

            <div class="row">
              <div class="col-md-12" style="text-align: center;">
                 <img src="https://autotrain.com.co/AG/img/LogoAutoTrain-1.png" style="width:50%"> 
              </div>
            </div>

           <div class="contenido">

                <div class="row">
                     <div class="col-md-1"></div> 
                    <div class="col-md-10 col-xs-10  col-xl-10 col-sm-10 col-lg-10 " >
                          <table class="table table-hover" id="tabla_reporte">
                              <thead>
                                <tr>
                                  <th>Tickets_id</th>
                                  <th>Fecha de creación</th>
                                  <th>Cedula</th>
                                  <th>Nombre y apellido</th>
                                  <th>Descripción ticket</th> 
                                  <th>imagen ticket</th> 
                                  <th>Plataforma</th>
                                  <th>Estado</th>

                                  <th>Responsable</th>
                                  <th>Solución ticket</th> 
                                  <th>Imagen de solucion</th> 
                                  <th>Fecha de solución</th>
                                  <th>Tiempo de respuesta</th>
                                  
                                </tr>
                              </thead>
                              <tbody>
                               
                              </tbody>
                          </table>
                    </div>
                    <div class="col-md-1"></div>
                  
                  </div>
                        
           </div><!-- /content --> 
          
  </div><!-- /.contenedor -->

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js" type="text/javascript" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" type="text/javascript" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" type="text/javascript" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js" type="text/javascript" ></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js" type="text/javascript" ></script>
    <script src="http://momentjs.com/downloads/moment.min.js"></script>




    <script src="js/reporte.js?rand=<?php echo md5(time());?>"></script>
  </body>
</html>