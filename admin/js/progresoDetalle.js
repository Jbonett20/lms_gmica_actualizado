$(document).ready(
    function(){
       
        
    });

    function verProgresoCursos(cursoID) {
        $.ajax({
            type: "POST",
            url: "controllers/progresoDetalle.php",
            data: { cursoID: cursoID },
            dataType: "json",
            success: function (response) {
                if (response) {
                    mostrarModal(response);
                }
            },
            error: function (xhr, status, error) {
                console.log("Error en la solicitud: " + error);
            }
        });
    }
    
    function mostrarModal(data) {
        let modal = document.getElementById("modalProgreso");
        let modalContent = document.getElementById("modalContent");
    
        let html = `
            <h2>Progreso</h2>
            <table border="1" id="tableprogress">
                <tr>
                    <th>Código</th>
                    <th>Nombre del Curso</th>
                    <th>Tipo</th>
                    <th>Fecha Creación</th>
                    <th>Resultado</th>
                    <th>Estado</th>
                </tr>`;
    
        if (data.length > 0) {
            data.forEach(curso => {
                html += `
                <tr>
                    <td>${curso.newcode}</td>
                    <td>${curso.course}</td>
                    <td>${curso.type}</td>
                    <td>${curso.fechacreacion ? curso.fechacreacion : "N/A"}</td>
                    <td>${curso.score ?? "0"}</td>
                    <td>${curso.status}</td>
                </tr>`;
            });
        } else {
            html += `<tr><td colspan="6">No hay cursos disponibles</td></tr>`;
        }
    
        html += `</table>`;
    
        modalContent.innerHTML = html;
        modal.style.display = "block";
    }
    
    
    function cerrarModal() {
        document.getElementById("modalProgreso").style.display = "none";
    }
    