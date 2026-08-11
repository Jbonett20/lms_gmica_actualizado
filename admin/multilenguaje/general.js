const General = () => {
  $.getJSON("multilenguaje/js-json/lang.json", function (json) {
    let def = localStorage.getItem("lang");
    if (def === "en") {
      $("#lenguage-es").removeClass("img-active");
      $("#lenguage-en").addClass("img-active");
    } else {
      $("#lenguage-en").removeClass("img-active");
      $("#lenguage-es").addClass("img-active");
    }
    setTimeout(() => {
      $(".lang").each(function (index, el) {
        $(this).text(json[def][$(this).attr("key")]); //reemplaza cada palabra
      });
    }, 1000);
  });
}