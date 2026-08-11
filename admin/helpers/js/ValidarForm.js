const validar = (id, value) => {
  if (!document.getElementById(id)) {
    throw new Error(`El campo ${id} no existe.`);
  }
  if (!value) {

    document.getElementById(id).style.borderColor = "red";
    throw new Error(`El campo ${id} es obligatorio.`);
  } else {
    document.getElementById(id).style.borderColor = "#efefef";
  }
};

export default validar;
