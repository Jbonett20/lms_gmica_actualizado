function quitaCampoObligatorio(campo, texto) {
  const labelElement = document.querySelector(`label[for="${campo}"]`);
  if (labelElement) {
    labelElement.textContent = `${
      texto.charAt(0).toUpperCase() + texto.slice(1)
    }`;
    labelElement.style.color = "#6a738d";
  }
}

function agregarCampoObligatorio(campo) {
  const labelElement = document.querySelector(`label[for="${campo}"]`);
  if (labelElement) {
    labelElement.textContent += " (Campo obligatorio) *";
    labelElement.style.color = "red";
  }
}

function getValueById(id) {
  let valor = "";
  const element = document.getElementById(id);
  switch (element.type) {
    case "checkbox":
      valor = element.checked;
      break;
    case "file":
      valor = element.files.length > 0 ? element.files[0] : "";
      break;
    default:
      valor = element.value.trim();
      break;
  }
  return valor;
}

export { quitaCampoObligatorio, agregarCampoObligatorio, getValueById };
