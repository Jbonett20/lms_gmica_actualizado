/**
 * @author Rafael Arrieta Salcedo <rarrieta@luduscolombia.com>
 * @create fecha 2021-05-07 16:23:06
 * @modify fecha 2021-05-07 16:23:06
 * @desc Configuración con servidor socket io
 */

const socket = io(`https://isuzu.autotrainacademy.com:3003/`, {
  transports: [ 'websocket' ],
  upgrade: false,
  rejectUnauthorized: false
});

// const socket = io(`http://localhost:3002/`, {
//   transports: [ 'websocket' ],
//   rejectUnauthorized: false
// });


let mensaje_socket = ()=> {
  socket.emit('ejecutar', true)
}

socket.on('listarMensaje', function (data) {
    mensajes()
});


