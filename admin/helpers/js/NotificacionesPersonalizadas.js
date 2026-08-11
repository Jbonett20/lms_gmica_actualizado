const Notification = (message, type,elemento) => {
  if(document.querySelectorAll("#AlertContainer")){
    let  alertContainers = document.querySelectorAll("#AlertContainer")
    alertContainers.forEach((element) => {
      element.style.display = "none";
    });
  }
  const alertPlaceholder = document.getElementById(elemento);
  if (alertPlaceholder) {
    const wrapper = document.createElement("div");
    wrapper.innerHTML = [
      `<div id="AlertContainer" class="alert alert-${type} alert-dismissible" role="alert">`,
      `   <div>${message}</div>`,
      '   <button id="liveAlertBtn" type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>',
      "</div>",
    ].join("");
    alertPlaceholder.append(wrapper);
    const AlertContainer = document.querySelectorAll("#AlertContainer");
    AlertContainer.forEach((element) => {
      element.addEventListener("click", function (event) {
        const closeButton = event.target.closest(".btn-close");

        if (closeButton) {
          const alertDiv = closeButton.parentNode;
          alertDiv.remove();
        }
      });
    });
  }
};

export default Notification
