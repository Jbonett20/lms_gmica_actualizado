$.getJSON("multilenguaje/js-json/lang.json", function (json) {
  let def = localStorage.getItem("lang");
  if (def === "en") {
    $("#lenguage-es").removeClass("img-active");
    $("#lenguage-en").addClass("img-active");
  } else {
    $("#lenguage-en").removeClass("img-active");
    $("#lenguage-es").addClass("img-active");
  }

  //MENU PRINCIPAL O PADRE

  $(".lang").each(function (index, el) {
    $(this).text(json[def][$(this).attr("key")]); //reemplaza cada palabra
  });

  //SUB MENU O HIJO
  $(".sub-lang").each(function (index, el) {
    $(this).text(json[def][$(this).attr("key")]); //reemplaza cada palabra
  });

  //TABLA ESTUDIANTE CERTIFICADO
  $(".tbl_certificiado").each(function (index, el) {
    //Recorre todas las tiquetas con la clase tbl_certificiado y captura el key
    // let key = $(this).attr("key");
    $(this).text(json[def][$(this).attr("key")]); //reemplaza cada palabra
  }); //seleccionar todos los que tengan lang

  //TABLA menu ACTIVIDADES
  $(".tbl_actividades").each(function (index, el) {
    //Recorre todas las tiquetas con la clase tbl_certificiado y captura el key
    let key = $(this).attr("key");
    // console.log(key);
    $(this).text(json[def][$(this).attr("key")]); //reemplaza cada palabra
  }); //seleccionar todos los que tengan lang

  //agrega la etiqueta i para que aparescan los iconos
  $(".lang").append("<i></i>");

  // la funcion change escucha el cambio en el select (en) o (es)
  $("#idioma").change(function (event) {
    //alert('cambio')
    let lang = $(this).attr("value"); //captura el lenguaje ES and EN
    //	console.log('idioma: ' + lang)
    localStorage.setItem("lang", lang);
    //MENU PRINCIPAL O PADRE
    $(".lang").each(function (index, el) {
      $(this).text(json[lang][$(this).attr("key")]); //reemplaza cada palabra
    });

    //MENU HIJO
    $(".sub-lang").each(function (index, el) {
      //Recorre todas las tiquetas con la clase lan y captura el key
      // let key = $(this).attr('key')
      $(this).text(json[lang][$(this).attr("key")]); //reemplaza cada palabra
    }); //seleccionar todos los que tengan lang

    //tabla de certifiado vista estudiantes
    $(".tbl_certificiado").each(function (index, el) {
      //Recorre todas las tiquetas con la clase lan y captura el key
      // let key = $(this).attr('key')
      $(this).text(json[lang][$(this).attr("key")]); //reemplaza cada palabra
    }); //seleccionar todos los que tengan lang
    //agrega la etiqueta i para que aparescan los iconos
    $(".lang").append("<i></i>");
    $(".sub-lang").append("<i></i>");
  });

  $(".img-flag").on("click", function (event) {
    //alert('cambio')
    document.querySelectorAll(".img-flag").forEach((element) => {
      element.classList.remove("img-active");
    });

    if ($("#TableData thead")) { // Eliminar duplicados en los thead de las tablas
      $("#TableData thead").remove();
    }

    if ($("#outside_user thead")) { // Eliminar duplicados en los thead de las tablas
      $("#outside_user thead").remove();
    }

    if ($("#TablaNavegacion thead")) { // Eliminar duplicados en los thead de las tablas
      $("#TablaNavegacion thead").remove();
    }

    $(this).addClass("img-active");
    let lang = $(this).data("lenguage"); //captura el lenguaje ES and EN
    //	console.log('idioma: ' + lang)
    localStorage.setItem("lang", lang);
    //MENU PRINCIPAL O PADRE
    $(".lang").each(function (index, el) {
      $(this).text(json[lang][$(this).attr("key")]); //reemplaza cada palabra
    });

    //MENU HIJO
    $(".sub-lang").each(function (index, el) {
      //Recorre todas las tiquetas con la clase lan y captura el key
      // let key = $(this).attr('key')
      $(this).text(json[lang][$(this).attr("key")]); //reemplaza cada palabra
    }); //seleccionar todos los que tengan lang

    //tabla de certifiado vista estudiantes
    $(".tbl_certificiado").each(function (index, el) {
      //Recorre todas las tiquetas con la clase lan y captura el key
      // let key = $(this).attr('key')
      $(this).text(json[lang][$(this).attr("key")]); //reemplaza cada palabra
    }); //seleccionar todos los que tengan lang
    //agrega la etiqueta i para que aparescan los iconos
    $(".lang").append("<i></i>");
    $(".sub-lang").append("<i></i>");
  });

  //agrega la etiqueta i para que aparescan los iconos
  $(".sub-lang").append("<i></i>");
});
