const SweeAlert = (icon = "error", title, text) => {
  Swal.fire({
    icon,
    title,
    text,
    confirmButtonColor: '#2572a8',
      denyButtonColor: '#646464',
   
  });
};
//alert
const SweeAlertConfirm = (title, confirmButtonText, denyButtonText) => {
  return new Promise((resolve) => {
    Swal.fire({
      title,
      showDenyButton: true,
      showCancelButton: false,
      confirmButtonText,
      denyButtonText,
      confirmButtonColor: '#2572a8',
      denyButtonColor: '#646464',
    }).then((result) => {
      resolve(result);
    });
  });
};

export {  SweeAlertConfirm, SweeAlert };
