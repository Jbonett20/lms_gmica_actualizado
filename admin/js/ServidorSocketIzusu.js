const express = require('express')
const app = express()
const fs = require('fs');
const https = require('https');
const port = 3003
const options = {
 key: fs.readFileSync('./certificados/my_key.key'),
 cert: fs.readFileSync('./certificados/my_cert.crt'),
 ca: fs.readFileSync('./certificados/test_ca.crt'),
 requestCert: false,
 rejectUnauthorized: false
};

// Configuracion local
// const server = require('http').Server(app)
// const io = require('socket.io')(server);

// configuración en el servidor
const server = https.createServer(options, app);
const io = require('socket.io')(server);


io.on('connection', function(socket) {
 socket.on('ejecutar', function(data) {
  socket.broadcast.emit('listarMensaje', data)
 });
});

server.listen(port, function() {
 console.log('Servidor corriendo en http://localhost:' + port);
});