let oMemTable;

$(function () {
  oMemTable = $("#TableData").DataTable({
    bProcessing: true,
    bServerSide: true,
    sAjaxSource: "controllers/preguntas.php?action=getElementsAjax",
    sPaginationType: "bootstrap",
    sDom: "<'row separator bottom'<'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
    aaSorting: [[0, "asc"]],
    sScrollX: "100%",
    sScrollXInner: "100%",
    bScrollCollapse: true,
    oLanguage: {
      sLengthMenu: "Mostrando _MENU_ Registros por página",
      sZeroRecords: "No hay registros",
      sInfo: "Mostrando _START_ a _END_ de _TOTAL_ registros",
      sInfoEmpty: "Mostrando 0 to 0 of 0 registros",
      sInfoFiltered: "",
      sEmptyTable: "No hay registros",
      sSearch: "Buscar",
      oPaginate: {
        sNext: "Siguiente",
        sPrevious: "Anterior",
        sFirst: "Inicio",
        sLast: "Fin",
      },
    },
  });
});

const dialog = document.getElementById("nuevoGrupoDialog");
const input = document.getElementById("nuevoGrupoInput");

$(document).ready(function () {
  // Select Placeholders
  $("#status_id").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#type").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#type_response").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });

  $("#grupo").select2({
    placeholder: "Selecciona o crea una opción",
    minimumResultsForSearch: 1,
    dropdownCssClass: "custom-dropdown",
  }).on("change", function () {
    const el = $(this);
    const val = el.val();

    if (val === "NEW") {
      input.value = "";
      dialog.showModal();
    }
  });
});



  function cerrarDialogo() {
    $("#grupo").val("").trigger("change");
    dialog.close();
  }

  $("#formNuevoGrupo").on("submit", function (e) {
    e.preventDefault();
    const newVal = input.value.trim();
    const $el = $("#grupo");
    const nueVal = newVal.toUpperCase();
    const $opcionExistente = $el.find("option[value='" + nueVal + "']");

   if ($opcionExistente.length === 0) {
     $el.append(
       $("<option>", {
         value: nueVal,
         text: nueVal,
       })
     );
     $el.val(nueVal).trigger("change");
   } else {
     $el.val(nueVal).trigger("change");
   }

    dialog.close();
  });

$("#formulario_data").submit(function (event) {
  event.preventDefault();
  if (valida()) {
    if ($("#opcn").val() == "crear") {
      Operacion("Crear");
    } else if ($("#opcn").val() == "editar") {
      Operacion("Actualizar");
    } else {
      notyfy({
        text: "No se ha logrado completar la operación",
        type: "error", // alert|error|success|information|warning|primary|confirm
      });
    }
  }
});

$("#retornaElemento").click(function () {
  window.location = "preguntas.php";
});
function valida() {
  //event.preventDefault();
  var valid = 0;
  $("#code").css("border-color", "#efefef");
  $("#question").css("border-color", "#efefef");
  $("#answer1").css("border-color", "#efefef");
  $("#answer2").css("border-color", "#efefef");
  var valid = 0;
  if ($("#code").val() == "") {
    $("#code").css("border-color", "#b94a48");
    valid = 1;
  }
  if ($("#question").val() == "") {
    $("#question").css("border-color", "#b94a48");
    valid = 1;
  }
  if ($("#type_response").val() == "1") {
    if ($("#answer1").val() == "") {
      $("#answer1").css("border-color", "#b94a48");
      valid = 1;
    }
    if ($("#answer2").val() == "") {
      $("#answer2").css("border-color", "#b94a48");
      valid = 1;
    }
  }
  if (valid == 0) {
    if (confirm("¿Esta seguro de ejecutar esta instrucción?")) {
      return true;
    } else {
      notyfy({
        text: "ha cancelado la operación",
        type: "information", // alert|error|success|information|warning|primary|confirm
      });
      return false;
    }
  } else {
    notyfy({
      text: "Por favor verifíque la información que esta pendiente",
      type: "warning", // alert|error|success|information|warning|primary|confirm
    });
    return false;
  }
  //return false;
}
function Operacion(msg) {
  try {
    var formElement = document.getElementById("formulario_data");
    let cantBuena = 0;
    var data = new FormData(formElement);
    new FormData(formElement).forEach((value, key) => {
      if (key == "RespSel") {
        cantBuena++;
      }
      if (value instanceof File && value.type.startsWith("image/")) {
        var inputFileImage = document.getElementById(key);
        if (inputFileImage && inputFileImage.files.length > 0) {
          var file = inputFileImage.files[0];
          data.append(key, file);
        }
      } else {
        data.append(key, value);
      }
    });
    if (cantBuena == 0) {
      throw new Error("¡Por favor indique la respuesta correcta!");
    }
    // Mostrar el contenedor de carga
    $("#contenedor").css("display", "block");
    var url = "controllers/preguntas.php";
    $.ajax({
      url: url,
      type: "post",
      contentType: false,
      data: data,
      processData: false,
      dataType: "json",
      cache: false,
      success: function (data) {
        if (data.resultado == "SI") {
          /* $("#ImgPregunta").attr("src","../assets/images/usuarios/"+data.archivo); */
          notyfy({
            text: "La información ha sido " + msg + " correctamente",
            type: "success", // alert|error|success|information|warning|primary|confirm
          });
          setTimeout(() => {
            window.location.href = "preguntas.php"; // Cambia la URL por la que desees
          }, 2000);
        } else {
          notyfy({
            text:
              "No se ha logrado " +
              msg +
              " la información, por favor confirme la información y realicela nuevamente",
            type: "error", // alert|error|success|information|warning|primary|confirm
          });
        }
      },
    });
  } catch (err) {
    notyfy({
      text: err.message,
      type: "error", // alert|error|success|information|warning|primary|confirm
    });
  }
}
document.querySelectorAll('input[type="file"]').forEach(function (input) {
  input.addEventListener("change", function () {
    let dataId = this.getAttribute("data-id"); // Captura el valor del atributo data-id
    if (this.files.length > 0) {
      let dataId = this.getAttribute("data-id");
      let file = this.files[0]; // Primer archivo seleccionado

      if (file.type != "image/jpeg") {
        valid = 1;
        notyfy({
          text: "La imagen seleccionada no es jpg, único formato válido",
          type: "error", // alert|error|success|information|warning|primary|confirm
        });
        $("#" + dataId).val("");
        return;
      }
      if (file.size >= 1500001) {
        valid = 1;
        notyfy({
          text: "La imagen excede el peso máximo permitido (1.3 Mb) o no es jpg único formato válido",
          type: "error", // alert|error|success|information|warning|primary|confirm
        });
        $("#" + dataId).val("");
        return;
      }
      let imgPreview = document.getElementById(dataId);
      if (file) {
        let reader = new FileReader();
        reader.onload = function (e) {
          imgPreview.src = e.target.result; // Asigna la imagen seleccionada al src del img
        };
        reader.readAsDataURL(file); // Convierte el archivo en una URL base64
      }
      // Mensaje con SweetAlert2
      Swal.fire({
        position: "center", // Posición de la alerta
        icon: "success",
        title: "Cargando imagen",
        showConfirmButton: false,
        timer: 1500,
      });
    }
  });
});

document.addEventListener("click", function (e) {
  const boton = e.target.closest(".btn-eliminar");

  if (boton) {
    const id = boton.dataset.id;

    Swal.fire({
      title: "¿Estás seguro?",
      text: "Esta acción de eliminar no se puede deshacer",
      icon: "warning",
      heightAuto: false,
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Sí, Eliminar",
      cancelButtonText: "No, Cancelar",
    }).then((result) => {
      if (result.isConfirmed) {
        console.log("Eliminando ID:", id);
        $.ajax({
          type: "POST",
          url: "controllers/preguntas.php",
          data: { opc: "eliminar", id: id },
          dataType: "json",
          success: function (response) {
            oMemTable.fnDraw(false);
            notyfy({
              text: response.message,
              type: "success",
            });
          },
          error: function (xhr, status, error) {
            const obj = JSON.parse(xhr.responseText);
            notyfy({
              text: obj.message,
              type: "error",
            });
          },
        });
      }
    });
  }
});
