class Crud {
    constructor(baseUrl) {
      this.endpoint = baseUrl
    }
  
    crear(data, callback) {
      this._ajaxRequest("POST", data, callback);
    }
  
    listar(callback) {
      this._ajaxRequest("GET", null, callback);
    }

    consultar(callback) {
      this._ajaxRequest("GET", null, callback);
    }

    editar(data, callback) {
      this._ajaxRequest("PUT", data, callback);
    }
  
    eliminar(id, callback) {
      this._ajaxRequest("DELETE", { id: id }, callback);
    }
  
    _ajaxRequest(method, data, callback) {
      const xhr = new XMLHttpRequest();
      xhr.open(method, this.endpoint);
      xhr.setRequestHeader("Content-Type", "application/json;charset=UTF-8");
      xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
          callback(JSON.parse(xhr.responseText));
        }
      };
      xhr.send(JSON.stringify(data));
    }
  }

  export default Crud