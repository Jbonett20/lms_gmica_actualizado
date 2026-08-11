<?php
include('../config/config.php');
@session_start();
if (isset($_SESSION['NameUsuario'])) {
  if (isset($_SESSION['url_solicitada']) and !strpos($_SESSION['url_solicitada'], 'login')) {
    header("location: " . $_SESSION['url_solicitada']);
  } else {
    header("location: ../admin/");
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('src/tittle.php'); ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--===============================================================================================-->
  <link rel="icon" type="image/png" href="../template/login/images/faviconAutotrain.png" />
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/bootstrap/css/bootstrap.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/animate/animate.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/css-hamburgers/hamburgers.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/animsition/css/animsition.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/select2/select2.min.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/vendor/daterangepicker/daterangepicker.css">
  <!--===============================================================================================-->
  <link rel="stylesheet" type="text/css" href="../template/login/css/util.css">
  <link rel="stylesheet" type="text/css" href="../template/login/css/main.css">
  <!--===============================================================================================-->
  <!-- SweetAlert2 -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
  <!-- Toastr -->
  <link rel='stylesheet' href=' https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css'>
  
  <!-- Estilos personalizados para modal y loader -->
  <style>
    /* Modal personalizado */
    .custom-modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      animation: fadeIn 0.3s ease;
    }
    
    .custom-modal.show {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .modal-content {
      background-color: #fefefe;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
      max-width: 400px;
      width: 90%;
      text-align: center;
      animation: slideIn 0.3s ease;
    }
    
    .modal-icon {
      font-size: 60px;
      margin-bottom: 20px;
    }
    
    .modal-icon.success { color: #28a745; }
    .modal-icon.error { color: #dc3545; }
    .modal-icon.warning { color: #ffc107; }
    .modal-icon.info { color: #17a2b8; }
    
    .modal-title {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 15px;
      color: #333;
    }
    
    .modal-message {
      font-size: 16px;
      color: #666;
      margin-bottom: 25px;
      line-height: 1.5;
    }
    
    .modal-btn {
      background-color: #2572a8;
      color: white;
      border: none;
      padding: 12px 30px;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .modal-btn:hover {
      background-color: #1d5a87;
      transform: translateY(-2px);
    }
    
    /* Loader */
    .loader-overlay {
      display: none;
      position: fixed;
      z-index: 10000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.7);
      align-items: center;
      justify-content: center;
    }
    
    .loader-overlay.show {
      display: flex;
    }
    
    .loader {
      border: 5px solid #f3f3f3;
      border-top: 5px solid #2572a8;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      animation: spin 1s linear infinite;
    }
    
    .loader-text {
      color: white;
      font-size: 18px;
      margin-top: 20px;
      text-align: center;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    /* Spinner en el botón */
    .btn-spinner {
      display: inline-block;
      width: 18px;
      height: 18px;
      border: 3px solid rgba(255, 255, 255, 0.3);
      border-top: 3px solid #ffffff;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
      margin-right: 10px;
      vertical-align: middle;
    }
    
    .login100-form-btn.loading {
      pointer-events: none;
      opacity: 0.9;
    }
    
    /* Animación de puntos suspensivos */
    .loading-dots::after {
      content: '';
      animation: dots 1.5s steps(4, end) infinite;
    }
    
    @keyframes dots {
      0%, 20% { content: ''; }
      40% { content: '.'; }
      60% { content: '..'; }
      80%, 100% { content: '...'; }
    }
  </style>

</head>
<style type="text/css">
  /*responsive*/
  @media only screen and (min-device-width : 768px) and (max-device-width : 1024px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  @media only screen and (min-device-width : 375px) and (max-device-width : 667px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  @media only screen and (min-device-width : 414px) and (max-device-width : 736px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  @media only screen and (min-device-width : 320px) and (max-device-width : 568px) {
    .wrap-login100 {
      margin-left: 0px;
    }
  }

  select:focus,
  input:focus {
    outline: none;
  }

  select option {
    color: black !important;
  }

  select option:hover {
    background: red !important;
  }

  /*the container must be positioned relative:*/
  .custom-select {
    position: relative;
    font-family: Arial;
    background: transparent;
  }

  .custom-select select {
    display: none;
    /*hide original SELECT element:*/
  }

  .select-selected {
    background-color: #04a9bf;
  }

  /*style the arrow inside the select element:*/
  .select-selected:after {
    position: absolute;
    content: "";
    top: 14px;
    right: 10px;
    width: 0;
    height: 0;
    border: 6px solid transparent;
    border-color: #fff transparent transparent transparent;
  }

  /*point the arrow upwards when the select box is open (active):*/
  .select-selected.select-arrow-active:after {
    border-color: transparent transparent #fff transparent;
    top: 7px;
  }

  /*style the items (options), including the selected item:*/
  .select-items div,
  .select-selected {
    color: #ffffff;
    padding: 8px 16px;
    border: 1px solid transparent;
    border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
    cursor: pointer;
    user-select: none;
    background: transparent;
  }

  /*style items (options):*/
  .select-items {
    position: absolute;
    background-color: #04a9bf;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 99;
  }

  /*hide the items when the select box is closed:*/
  .select-hide {
    display: none;
  }

  .select-items div:hover,
  .same-as-selected {
    background-color: rgba(0, 0, 0, 0.1);
  }

  .contacto {
    color: white;
  }

  .contenedor-multilenguaje {
    display: flex;
    justify-content: space-evenly;
    align-items: center;
    flex-direction: column;
    color: #fff;
    height: 100px
  }

  .contenedor-multilenguaje h1 {
    font-family: futura;
    font-size: 16px;
    line-height: 1.7;
    color: #ffffff;
    text-transform: uppercase;
    text-shadow: 0 0 7px #0a0a0a;
  }

  .contenedor-flags {
    width: 150px;
    display: flex;
    justify-content: space-evenly;
    align-items: center;
  }

  .img-flag {
    width: 40px;
    cursor: pointer;
    border-radius: 5px;
    /* border: 1px solid; */
  }

  .img-active {
    border: 2px solid #ffffff;
  }

  .login100-form {
    width: 100%;
    margin-left: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }

  .login100-form-title {
    display: flex;
    justify-content: center;
    padding: 0px;
    margin-bottom: 30px;
  }

  .login100-form-title>img {
    width: 80%;
    border-radius: 15px;
  }
</style>

<body>

  <div class="limiter">
    <div class="container-login100" style="background-image: url('../template/login/images/bg-01.jpg');">
      <div class="wrap-login100" style="padding: 2rem;">
        <div class="row" style="align-items: center; justify-content: center;">
          <span class="login100-form-title">
            <img src='../template/login/images/Logo.png'>
          </span>
        </div>

        <!-- FORMULARIO DE LOGIN -->
        <form action="controllers/usuarios.php" method="post" name="login" id="login" class="login100-form validate-form p-t-5">
          <!-- Mensaje de error oculto por defecto -->
          <?php if (isset($_SESSION['errorLogin']) && $_SESSION['errorLogin'] === "ErrorPresentado") { ?>
            <div id="msj-error" style="color: red;">No estás registrado o las credenciales son incorrectas.</div>
            <br>
          <?php }
          unset($_SESSION['errorLogin']); ?>
          <div style="width: 80%;">
            <div class="wrap-input100 validate-input" data-validate="Enter username">
              <input class="input100" type="text" name="username" id="username" placeholder="Usuario" autocomplete="off" required="">
              <span class="focus-input100" data-placeholder="&#xe82a;"></span>
            </div>
            <br>
            <div class="wrap-input100 validate-input" data-validate="Enter password">
              <input class="input100" type="password" name="password" id="password" placeholder="Contraseña" autocomplete="off" required="">
              <span class="focus-input100" data-placeholder="&#xe80f;"></span>
            </div>
            <br>
                        <div class="wrap-input100 validate-input" id="otp-container" style="display: none;">
              <input class="input100" type="text" name="otp" id="otp" placeholder="Código OTP" autocomplete="off" maxlength="6" pattern="[0-9]{6}">
              <span class="focus-input100" data-placeholder="&#xf023;"></span>
            </div>
            <!-- Selección del medio para recibir el código OTP -->
            <div id="method-container" style="display: none; text-align: center; margin-top: 10px;">
              <p style="color: #fff; margin-bottom: 10px;">¿Cómo desea recibir su código de verificación?</p>
              <div id="method-email-info" style="display: none; margin-bottom: 8px;"></div>
              <button type="button" id="btn-method-email" class="login100-form-btn" style="margin-bottom: 8px;">
                <i class="fa fa-envelope"></i> Enviar por correo electrónico
              </button>
              <br>
              <div id="method-phone-info" style="display: none; margin-bottom: 8px;"></div>
              <button type="button" id="btn-method-phone" class="login100-form-btn">
                <i class="fa fa-phone"></i> Enviar por SMS / Teléfono
              </button>
            </div>
            <input type="hidden" name="opcn" id="opcn" value="login">
            <input type="hidden" name="medio" id="medio" value="">
            <div class="contenedor-multilenguaje">
              <h1 class="lang" key="idioma">LANGUAGE</h1>
              <div class="contenedor-flags">
                <img class="img-flag img-active" src="../assets/images/us.svg" data-lenguage="en" alt="EN">
                <img class="img-flag" src="../assets/images/es.svg" data-lenguage="es" alt="ES">
              </div>
            </div>
            <div class="container-login100-form-btn m-t-32">
              <button type="submit" id="btn-submit" class="login100-form-btn lang" key="ingreso">
                Ingresar
              </button>
            </div>
            <br>
            <!--  <div style="text-align-last: center;">
              <a id="btn-registrarme" class="lang" style="color: white;" href="" key="login">Registrarme</a>
            </div> -->
          </div>

        </form>
        <!-- FINAL FORMULARIO DE LOGIN -->

        <!-- FORMULARIO DE REGISTRO -->
        <form action="controllers/usuarios.php" style="display: none;" method="post" name="frm-registrarme" id="frm-registrarme" class="login100-form validate-form p-b-33 p-t-5">

          <div class="wrap-input100">
            <input class="input100" type="text" name="identification" id="identification" placeholder="Identificación" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe822;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="text" name="first_name" id="first_name" placeholder="Nombres" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe82a;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="text" name="last_name" id="last_name" placeholder="Apellidos" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe82a;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="email" name="email" id="email" placeholder="Correo" autocomplete="off" required>
            <span class="focus-input100" data-placeholder="&#xe818;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="text" name="mobile_phone" id="mobile_phone" placeholder="Teléfono" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe830;"></span>
          </div>
          <div class="wrap-input100">
            <input class="input100" type="date" name="date_birthday" id="date_birthday" placeholder="Fecha de nacimiento" autocomplete="off" required="">
            <span class="focus-input100" data-placeholder="&#xe844;"></span>
          </div>
          <div class="wrap-input100 custom-select">
            <select name="gender" id="gender" class="input100 required" style="background-color: transparent; border: 0px solid;">
              <option value="">Genero</option>
              <option value="1">Masculino</option>
              <option value="2">Femenino</option>
            </select>
          </div>
          <div class="wrap-input100 custom-select">
            <select name="pais" id="pais" class="input100 required" style="background-color: transparent; border: 0px solid;" required>
              <option value="">País</option>
              <option value="Colombia">Colombia</option>
              <option value="Costa Rica">Costa Rica</option>
              <option value="Venezuela">Venezuela</option>
              <option value="Chile">Chile</option>
              <option value="Perú">Perú</option>
              <option value="Ecuador">Ecuador</option>
              <option value="Brasil">Brasil</option>
              <option value="Argentina">Argentina</option>
              <option value="Bolivia">Bolivia</option>
              <option value="Paraguay">Paraguay</option>
            </select>
          </div>
          <br>

          <div class="form-check">
            <input style="margin-left: 0px;" type="checkbox" class="form-check-input" id="treatment_policy" name="treatment_policy" required>
            <label style="color: white;" class="form-check-label" for="exampleCheck1">Aceptar <a style="color: #04a9bf; text-decoration:underline;" href="politica_datos.html" target="_blank">Política
                de tratamiento</a> de datos</label>
          </div>
          <input type="hidden" name="opcn" value="registrarme">
          <div class="container-login100-form-btn m-t-32">
            <button id="registrarme" class="login100-form-btn">
              Registrarme
            </button>
          </div>
          <br>
          <div style="text-align-last: center;"><a id="btn-ingresar" style="color: white;" href="">Ingresar</a>
          </div>
        </form>
        <!-- FINAL FORMULARIO DE REGISTRO -->

      </div>
    </div>
  </div>

  <!--   <div id="float-whatsapp" style="position:fixed; bottom:80px; right:40px; z-index: 999999; text-align: center;"> <a href="https://wa.me/573133812821?text=Hola%21+Estoy+en+el+LMS+Isuzu+y+necesito+ayuda.+Muchas+Gracias" target="_blank"> <img src="https://autotrain.com.co/wp-content/themes/sydney-child/img/whatsapp-icon.svg" width="40" height="40"> </a>
      <p>Soporte</p>
    </div> -->

  <div id="dropDownSelect1"></div>

  <!--===============================================================================================-->
  <script src="../template/login/vendor/jquery/jquery-3.2.1.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/animsition/js/animsition.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/bootstrap/js/popper.js"></script>
  <script src="../template/login/vendor/bootstrap/js/bootstrap.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/select2/select2.min.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/daterangepicker/moment.min.js"></script>
  <script src="../template/login/vendor/daterangepicker/daterangepicker.js"></script>
  <!--===============================================================================================-->
  <script src="../template/login/vendor/countdowntime/countdowntime.js"></script>
  <!--===============================================================================================-->
  <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
  <!--===============================================================================================-->

  <!-- Ligin sales contect -->
  <script src="js/loginSalescontest.js"></script>

  <script src="../template/login/js/main.js"></script>

  <script src="../template/login/js/new_login.js?v<?php echo md5(time()); ?>" type="module"></script>

  <script>
    var x, i, j, selElmnt, a, b, c;
    /*look for any elements with the class "custom-select":*/
    x = document.getElementsByClassName("custom-select");
    for (i = 0; i < x.length; i++) {
      selElmnt = x[i].getElementsByTagName("select")[0];
      /*for each element, create a new DIV that will act as the selected item:*/
      a = document.createElement("DIV");
      a.setAttribute("class", "select-selected");
      a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
      x[i].appendChild(a);
      /*for each element, create a new DIV that will contain the option list:*/
      b = document.createElement("DIV");
      b.setAttribute("class", "select-items select-hide");
      for (j = 1; j < selElmnt.length; j++) {
        /*for each option in the original select element,
        create a new DIV that will act as an option item:*/
        c = document.createElement("DIV");
        c.innerHTML = selElmnt.options[j].innerHTML;
        c.addEventListener("click", function(e) {
          /*when an item is clicked, update the original select box,
          and the selected item:*/
          var y, i, k, s, h;
          s = this.parentNode.parentNode.getElementsByTagName("select")[0];
          h = this.parentNode.previousSibling;
          for (i = 0; i < s.length; i++) {
            if (s.options[i].innerHTML == this.innerHTML) {
              s.selectedIndex = i;
              h.innerHTML = this.innerHTML;
              y = this.parentNode.getElementsByClassName("same-as-selected");
              for (k = 0; k < y.length; k++) {
                y[k].removeAttribute("class");
              }
              this.setAttribute("class", "same-as-selected");
              break;
            }
          }
          h.click();
        });
        b.appendChild(c);
      }
      x[i].appendChild(b);
      a.addEventListener("click", function(e) {
        /*when the select box is clicked, close any other select boxes,
        and open/close the current select box:*/
        e.stopPropagation();
        closeAllSelect(this);
        this.nextSibling.classList.toggle("select-hide");
        this.classList.toggle("select-arrow-active");
      });
    }

    function closeAllSelect(elmnt) {
      /*a function that will close all select boxes in the document,
      except the current select box:*/
      var x, y, i, arrNo = [];
      x = document.getElementsByClassName("select-items");
      y = document.getElementsByClassName("select-selected");
      for (i = 0; i < y.length; i++) {
        if (elmnt == y[i]) {
          arrNo.push(i)
        } else {
          y[i].classList.remove("select-arrow-active");
        }
      }
      for (i = 0; i < x.length; i++) {
        if (arrNo.indexOf(i)) {
          x[i].classList.add("select-hide");
        }
      }
    }
    /*if the user clicks anywhere outside the select box,
    then close all select boxes:*/
    document.addEventListener("click", closeAllSelect);
    // la funcion de googleTranslateElementInit es para traduccion y el setTimeout oculta la barra que tapa el menú
    function googleTranslateElementInit() {
      new google.translate.TranslateElement({
        pageLanguage: 'es',
        includedLanguages: 'es,ca,eu,gl,en,fr,it,pt,de',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        gaTrack: true
      }, 'google_translate_element');
    }
  </script>
  <!-- Creamos la variable para el multilenguaje -->
  <script>
    localStorage.setItem("lang", "en");
  </script>
  <script src="multilenguaje/multilenguaje.js"></script>

  <!-- sweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
  <script src=" https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  
  <!-- Modal personalizado -->
  <div id="customModal" class="custom-modal">
    <div class="modal-content">
      <div id="modalIcon" class="modal-icon"></div>
      <h2 id="modalTitle" class="modal-title"></h2>
      <p id="modalMessage" class="modal-message"></p>
      <button id="modalBtn" class="modal-btn">Aceptar</button>
    </div>
  </div>
  
  <!-- Loader -->
  <div id="loaderOverlay" class="loader-overlay">
    <div>
      <div class="loader"></div>
      <div class="loader-text" id="loaderText">Procesando...</div>
    </div>
  </div>
  
</body>
<footer style="background-color: #45484a; height: 5rem; display: flex; justify-content: space-between; align-items: center;">
  <div>
    <img src="../template/login/images/chile.png" style="width: 25px; margin: 3px;">
    <img src="../template/login/images/colombia.png" style="width: 25px; margin: 3px;">
    <img src="../template/login/images/paraguay.png" style="width: 25px; margin: 3px;">
    <img src="../template/login/images/uruguay.png" style="width: 25px; margin: 3px;">
    <img src="../template/login/images/peru.png" style="width: 25px; margin: 3px;">
    <img src="../template/login/images/bolivia.png" style="width: 25px; margin: 3px;">
  </div>
  <div>
    <a href="https://gmicaintelligence.com/entrenamiento" target="_blank">
      <img src="../template/login/images/LogoAutoTrain.png" style="width: 250px;">
    </a>
  </div>
</footer>


</html>
