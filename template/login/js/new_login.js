/* import { SweeAlert } from "../../../admin/helpers/js/SweeAlert"; */
$("#btn-registrarme").click(function (e) {
  e.preventDefault();
  $("#login").css("display", "none");
  $("#frm-registrarme").fadeIn();
});

$("#btn-ingresar").click(function (e) {
  e.preventDefault();
  $("#frm-registrarme").css("display", "none");
  $("#login").fadeIn();
});

$("#registrarme").click(function (e) {
  e.preventDefault();
  var data = new FormData();
  var other_data = $("#frm-registrarme").serializeArray();
  $.each(other_data, function (key, input) {
    data.append(input.name, input.value);
  });

  if ($("#identification").val() == "") {
    toastr.error("Por escribe tu numero de identificación");
    return false;
  }
  if ($("#first_name").val() == "") {
    toastr.error("Por favor escribe tus nombres");
  }
  if ($("#last_name").val() == "") {
    toastr.error("Por favor escribe tus apellidos");
    return false;
  }
  if ($("#email").val() == "") {
    toastr.error("Por favor escribe tu email");
    return false;
  }
  if ($("#mobile_phone").val() == "") {
    toastr.error("Por favor escribe tu teléfono");
    return false;
  }
  if ($("#date_birthday").val() == "") {
    toastr.error("Por favor escribe tu fecha de nacimiento");
    return;
    false;
  }
  if ($("#pais").val() == "") {
    toastr.error("Por favor selecciona un país");
    return;
    false;
  }
  if ($("#gender").val() == "") {
    toastr.error("Por favor selecciona un genero");
    return false;
  }

  if (!$("#treatment_policy").is(":checked")) {
    toastr.error(
      "Por favor aceptas nuestras políticas de tratamiento de datos",
    );
    return;
    false;
  }

  $.ajax({
    url: "controllers/usuarios.php",
    type: "POST",
    dataType: "JSON",
    data: data,
    cache: false,
    contentType: false,
    processData: false,
    data: data,
  })
    .done(function (data) {
      const { error, msj } = data;
      if (!error) {
        modal.show('success', 'Exitoso', msj, () => {
          $("#frm-registrarme").css("display", "none");
          $("#login").fadeIn();
        });
      } else {
        modal.show('error', 'Error', msj);
      }
    })
    .fail(function () {
      console.log("error");
    });
});

document.addEventListener("DOMContentLoaded", function () {
  // Funciones de utilidad para modal personalizado
  const modal = {
    show: function(type, title, message, callback = null) {
      const modalEl = document.getElementById('customModal');
      const iconEl = document.getElementById('modalIcon');
      const titleEl = document.getElementById('modalTitle');
      const messageEl = document.getElementById('modalMessage');
      const btnEl = document.getElementById('modalBtn');
      
      // Configurar icono según tipo
      const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
      };
      
      iconEl.textContent = icons[type] || icons.info;
      iconEl.className = `modal-icon ${type}`;
      titleEl.textContent = title;
      messageEl.textContent = message;
      
      modalEl.classList.add('show');
      
      // Manejar clic en botón
      btnEl.onclick = function() {
        modal.hide();
        if (callback) callback();
      };
      
      // Cerrar con ESC
      const escHandler = function(e) {
        if (e.key === 'Escape') {
          modal.hide();
          document.removeEventListener('keydown', escHandler);
        }
      };
      document.addEventListener('keydown', escHandler);
    },
    
    hide: function() {
      const modalEl = document.getElementById('customModal');
      modalEl.classList.remove('show');
    }
  };
  
  // Funciones de utilidad para loader
  const loader = {
    show: function(text = 'Procesando...') {
      const loaderEl = document.getElementById('loaderOverlay');
      const loaderText = document.getElementById('loaderText');
      loaderText.textContent = text;
      loaderEl.classList.add('show');
    },
    
    hide: function() {
      const loaderEl = document.getElementById('loaderOverlay');
      loaderEl.classList.remove('show');
    }
  };
  
  // Verificar si viene de una verificación de email
  const urlParams = new URLSearchParams(window.location.search);
  
  if (urlParams.has('email_verificado') && urlParams.get('email_verificado') === '1') {
    modal.show('success', '¡Email Verificado!', 'Tu correo electrónico ha sido verificado exitosamente. Ahora puedes iniciar sesión.');
    window.history.replaceState({}, document.title, window.location.pathname);
  }
  
  if (urlParams.has('error')) {
    const error = urlParams.get('error');
    let mensaje = "Ha ocurrido un error";
    
    if (error === 'token_invalido') {
      mensaje = "El enlace de verificación no es válido o ya fue usado.";
    } else if (error === 'token_expirado') {
      mensaje = "El enlace de verificación ha expirado. Por favor, solicita uno nuevo.";
    }
    
    modal.show('error', 'Error de Verificación', mensaje);
    window.history.replaceState({}, document.title, window.location.pathname);
  }
  
  /* obtengo el token */
  var url = window.location.href;
  if (url.includes("token")) {
    var params = new URLSearchParams(url.split("?")[1]);
    var token = params.get("token");

    const opciones = {
      method: "GET",
      headers: {
        Authorization: `Bearer ${token}`,
        "Content-Type": "application/json", // Ajusta según sea necesario
      },
    };
    const urlPerfil =
      "https://gmicaintelligence.com/backend_php_pwa_gmica/api/usuario/perfil";
    fetch(urlPerfil, opciones)
      .then((response) => {
        if (!response.ok)
          throw new Error("Usuario no autorizado para ingresar al sistema");
        return response.json();
      })
      .then((data) => {
        const { usuario_logueado } = data;
        loginUsuarioSalescontect(usuario_logueado.usuarioid);
        setTimeout(function () {
          location.reload();
        }, 1000);
      })
      .catch((error) => {
        modal.show('error', 'Oops...', error.message || error.toString());
      });
  }
    const loginForm = document.getElementById("login");
  const otpInput = document.getElementById("otp");
  const otpContainer = document.getElementById("otp-container");
  const methodContainer = document.getElementById("method-container");
  const passwordInput = document.getElementById("password");
  const btnSubmit = document.getElementById("btn-submit");
  
  let pendingIdentification = ""; // Se guarda la identificación tras login válido
  let chosenMethod = ""; // medio elegido: email | phone
  
  
  let isProcessing = false; // Bandera para evitar múltiples envíos

  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    
    // Evitar múltiples envíos
    if (isProcessing) {
      return;
    }

    const identification = document.getElementById("username").value.trim();
    const password = passwordInput.value.trim();
    const otp = otpInput.value.trim();
    const sendingOtp = otpContainer.style.display === "block";

    if (!identification) {
      modal.show('warning', 'Atención', 'Ingrese su identificación', () => {
        document.getElementById("username").focus();
      });
      return;
    }

    let body = new URLSearchParams();
    const btnOriginalText = btnSubmit.innerText;

    if (!sendingOtp) {
      // Primer paso: login con identificación + password
      if (!password) {
        modal.show('warning', 'Atención', 'Ingrese su contraseña', () => {
          passwordInput.focus();
        });
        return;
      }
      body.append("opcn", "login");
      body.append("username", identification);
      body.append("password", password);
      
      // Mostrar carga en el botón
      btnSubmit.innerHTML = '<span class="btn-spinner"></span><span class="loading-dots">Validando</span>';
    } else {
      // Segundo paso: validar OTP
      if (otp.length !== 6) {
        modal.show('warning', 'Atención', 'Ingrese un código OTP válido de 6 dígitos', () => {
          otpInput.focus();
        });
        return;
      }
      body.append("opcn", "validate_otp");
      body.append("username", identification);
      body.append("otp", otp);
      
      // Mostrar carga en el botón
      btnSubmit.innerHTML = '<span class="btn-spinner"></span><span class="loading-dots">Verificando</span>';
    }
    
    // Deshabilitar botón y marcar como procesando
    isProcessing = true;
    btnSubmit.disabled = true;
    btnSubmit.classList.add('loading');

    try {
      const response = await fetch(loginForm.action, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: body,
      });
      const data = await response.json();

      switch (data.status) {
        case "PENDING_FIRST_TIME":
          btnSubmit.innerHTML = btnOriginalText;
          btnSubmit.classList.remove('loading');
          modal.show('info', 'Validación Pendiente', data.message);
          break;
        case "PENDING_AWAITING":
          btnSubmit.innerHTML = btnOriginalText;
          btnSubmit.classList.remove('loading');
          modal.show('info', 'Validación Pendiente', data.message);
          break;
                                case "CHOOSE_METHOD":
          btnSubmit.classList.remove('loading');
          // Guardar identificación para el siguiente paso
          pendingIdentification = identification;
          // Ocultar credenciales y mostrar la elección de medio
          passwordInput.parentElement.style.display = "none";
          document.getElementById("username").parentElement.style.display = "none";
          methodContainer.style.display = "block";
          btnSubmit.style.display = "none";

                    // Mostrar los medios disponibles con los datos enmascarados
          const emInfo = document.getElementById("method-email-info");
          const phInfo = document.getElementById("method-phone-info");
          const methodEmailBtn = document.getElementById("btn-method-email");
          const methodPhoneBtn = document.getElementById("btn-method-phone");

          if (methodEmailBtn && data.email_exists) {
            methodEmailBtn.style.display = "inline-block";
            if (emInfo) {
              emInfo.style.display = "block";
              emInfo.innerHTML = '<i class="fa fa-envelope"></i> ' +
                '<span style="color:#fff;">' + (data.email_masked || '') + '</span>';
            }
          } else if (methodEmailBtn) {
            methodEmailBtn.style.display = "none";
            if (emInfo) emInfo.style.display = "none";
          }

          if (methodPhoneBtn && data.phone_exists) {
            methodPhoneBtn.style.display = "inline-block";
            if (phInfo) {
              phInfo.style.display = "block";
              phInfo.innerHTML = '<i class="fa fa-phone"></i> ' +
                '<span style="color:#fff;">' + (data.phone_masked || '') + '</span>';
            }
          } else if (methodPhoneBtn) {
            methodPhoneBtn.style.display = "none";
            if (phInfo) phInfo.style.display = "none";
          }
          break;
        case "OTP_SENT":
          btnSubmit.classList.remove('loading');
          modal.show('success', 'Código Enviado', data.message, () => {
            // Mostrar input de OTP y ocultar la selección de medio
            methodContainer.style.display = "none";
            otpContainer.style.display = "block";
            btnSubmit.style.display = "inline-block";
            btnSubmit.innerText = "Validar OTP";
            otpInput.focus();
          });
          break;
        case "OK":
          // Cambiar a estado final de carga
          btnSubmit.innerHTML = '<span class="btn-spinner"></span><span class="loading-dots">Cargando</span>';
          
          // Redirigir después de un breve momento
          setTimeout(() => {
            window.location.href = "../admin/";
          }, 1000);
          return; // No habilitar botón porque se redirige
        case "ERROR":
          btnSubmit.innerHTML = btnOriginalText;
          btnSubmit.classList.remove('loading');
          modal.show('error', 'Error', data.message);
          break;
        default:
          btnSubmit.innerHTML = btnOriginalText;
          btnSubmit.classList.remove('loading');
          modal.show('error', 'Error', 'Respuesta desconocida del servidor');
      }
    } catch (error) {
      btnSubmit.innerHTML = btnOriginalText;
      btnSubmit.classList.remove('loading');
      modal.show('error', 'Error de Conexión', 'Error en la comunicación con el servidor');
      console.error(error);
        } finally {
      // Rehabilitar botón solo si no fue exitoso
      isProcessing = false;
      btnSubmit.disabled = false;
    }
  });

  // Función para enviar el código por el medio seleccionado (email o SMS)
  async function sendOtpByMethod(medio) {
    if (isProcessing) {
      return;
    }
    if (!pendingIdentification) {
      modal.show('warning', 'Atención', 'Debe autenticarse primero', () => {
        window.location.reload();
      });
      return;
    }

    chosenMethod = medio;
    const btnOriginalText = btnSubmit.innerText;
    btnSubmit.innerHTML = '<span class="btn-spinner"></span><span class="loading-dots">Enviando</span>';
    isProcessing = true;
    btnSubmit.disabled = true;
    btnSubmit.classList.add('loading');

    let body = new URLSearchParams();
    body.append("opcn", "send_otp");
    body.append("username", pendingIdentification);
    body.append("medio", medio);

    try {
      const response = await fetch(loginForm.action, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: body,
      });
      const data = await response.json();

      if (data.status === "OTP_SENT") {
        methodContainer.style.display = "none";
        otpContainer.style.display = "block";
        btnSubmit.style.display = "inline-block";
        btnSubmit.innerHTML = btnOriginalText;
        btnSubmit.innerText = "Validar OTP";
        otpInput.focus();
        modal.show('success', 'Código Enviado', data.message);
      } else {
        btnSubmit.style.display = "inline-block";
        btnSubmit.innerHTML = btnOriginalText;
        modal.show('error', 'Error', data.message || 'No se pudo enviar el código');
      }
    } catch (error) {
      btnSubmit.style.display = "inline-block";
      btnSubmit.innerHTML = btnOriginalText;
      modal.show('error', 'Error de Conexión', 'Error en la comunicación con el servidor');
      console.error(error);
    } finally {
      isProcessing = false;
      btnSubmit.disabled = false;
      btnSubmit.classList.remove('loading');
    }
  }

  const btnMethodEmail = document.getElementById("btn-method-email");
  const btnMethodPhone = document.getElementById("btn-method-phone");

  if (btnMethodEmail) {
    btnMethodEmail.addEventListener("click", function (e) {
      e.preventDefault();
      sendOtpByMethod("email");
    });
  }
  if (btnMethodPhone) {
    btnMethodPhone.addEventListener("click", function (e) {
      e.preventDefault();
      sendOtpByMethod("phone");
    });
  }
});

function loginUsuarioSalescontect(idusuario) {
  $.ajax({
    type: "POST",
    url: "controllers/usuarios.php",
    data: { opcn: "token", usuarioid: idusuario },
    dataType: "json",
    success: function (response) {
      console.log(response);
      location.reload();
    },
  });
}
