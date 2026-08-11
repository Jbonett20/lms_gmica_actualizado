let tableBody = null;
let currentPage = 1;

const itemsPerPage = 5;

let cursosData = [];

let userId = null;

document.addEventListener('DOMContentLoaded', () => {

    userId = getUrlParameter('id');

    const levelElements =
        document.querySelectorAll('.nivel-click');

    /*
    =====================================
    OCULTAR TODAS
    =====================================
    */

    document
        .querySelectorAll('.tabla-dinamica')
        .forEach(div => {

            div.style.display = 'none';

        });

    /*
    =====================================
    EVENTO CLICK
    =====================================
    */

    levelElements.forEach(element => {

        element.addEventListener('click', function () {

            currentPage = 1;

            /*
            =====================================
            QUITAR ACTIVO
            =====================================
            */

            levelElements.forEach(el => {

                const strong =
                    el.querySelector('strong');

                if (strong) {
                    strong.classList.remove('cli');
                }

            });

            /*
            =====================================
            ACTIVAR ACTUAL
            =====================================
            */

            const strong =
                this.querySelector('strong');

            if (strong) {
                strong.classList.add('cli');
            }

            /*
            =====================================
            DATOS
            =====================================
            */

            const chargeId =
                this.dataset.chargeId;

            const nivel =
                this.dataset.perfilId;

            const replacementName =
                this.dataset.replacementName;

            /*
            =====================================
            ID CONTENEDOR
            =====================================
            */

            const containerId =
                `tablaDinamica_${chargeId}_${nivel}`;

            /*
            =====================================
            OCULTAR TODAS
            =====================================
            */

            document
                .querySelectorAll('.tabla-dinamica')
                .forEach(div => {

                    div.style.display = 'none';

                });

            /*
            =====================================
            MOSTRAR ACTUAL
            =====================================
            */

            const container =
                document.getElementById(
                    containerId
                );

            if (!container) {
                return;
            }

            container.style.display = 'block';

            /*
            =====================================
            CREAR TABLA
            =====================================
            */

            crearTablaVacia(
                container,
                chargeId,
                nivel
            );

            /*
            =====================================
            CONSULTAR DATOS
            =====================================
            */

            cursos_level_charge(
                chargeId,
                replacementName,
                nivel
            );

        });

    });

});

function getUrlParameter(name) {

    const urlParams =
        new URLSearchParams(window.location.search);

    return urlParams.get(name);

}

function cursos_level_charge(
    Id,
    Name,
    nivel
) {

    tableBody =
        document.getElementById(
            `tableBodyCursos${Id}_${nivel}`
        );

    if (!tableBody) {
        return;
    }

    $.ajax({

        url: 'controllers/charges_level_con.php',

        type: 'POST',

        dataType: 'json',

        data: {
            opcn: 'consultar',
            id_charges: Id,
            nivel: Name
        },

        success: function (data) {

            cursosData =
                (data || []).sort(
                    (a, b) => b.status - a.status
                );

            renderTable(
                currentPage,
                Id,
                nivel
            );

        },

        error: function (xhr, status, error) {

            console.error(error);

        }

    });

}

function renderTable(
    page,
    Id,
    nivel
) {

    tableBody =
        document.getElementById(
            `tableBodyCursos${Id}_${nivel}`
        );

    if (!tableBody) {
        return;
    }

    /*
    =====================================
    PAGINADO
    =====================================
    */

    const start =
        (page - 1) * itemsPerPage;

    const end =
        start + itemsPerPage;

    const paginatedCursos =
        cursosData.slice(start, end);

    /*
    =====================================
    TABLA
    =====================================
    */

    let html = '';

    if (paginatedCursos.length === 0) {

        html = `
            <tr>
                <td colspan="8" class="center">
                    No hay registros disponibles
                </td>
            </tr>
        `;

    } else {

        paginatedCursos.forEach(item => {

            const score =
                item.score
                    ? Math.round(item.score)
                    : 0;

            const fecha =
                item.fecha ||
                item.date_creation ||
                '';

            let estado =
                'EN ESPERA';

            if (
                item.calificacion_curso === '2'
            ) {

                estado =
                    score >= 80
                        ? 'APROBADO'
                        : 'REPROBADO';

            }

            const estadoIcono =
                estado === 'APROBADO'

                    ? `
                    <span class="btn-action glyphicons thumbs_up btn-success">
                        <i></i>
                    </span>
                    `

                    : estado === 'REPROBADO'

                    ? `
                    <span class="btn-action glyphicons thumbs_down btn-danger">
                        <i></i>
                    </span>
                    `

                    : `
                    <span style="font-size:24px;color:gray;">
                        ●
                    </span>
                    `;

            const certificado =
                score >= 80

                    ? `
                    <a
                        href="constancia.php?course_id=${item.course_id}&date=${fecha}&user_id=${userId}"
                        target="_blank"
                        class="btn-action glyphicons certificate btn-info"
                    >
                        <i></i>
                    </a>
                    `

                    : '';

            html += `
                <tr>

                    <td class="center">
                        ${item.newcode || 'sin programar'}
                    </td>

                    <td class="center">
                        <strong>
                            ${item.course || 'sin programar'}
                        </strong>
                    </td>

                    <td class="center">
                        ${item.type || 'sin programar'}
                    </td>

                    <td class="center">
                        ${fecha}
                    </td>

                    <td class="center">
                        <strong>
                            ${score}
                        </strong>
                    </td>

                    <td class="center">
                        ${estadoIcono}
                    </td>

                    <td class="center">
                        <strong>
                            ${estado}
                        </strong>
                    </td>

                    <td class="center">
                        ${certificado}
                    </td>

                </tr>
            `;

        });

    }

    tableBody.innerHTML = html;

    /*
    =====================================
    TOTAL PAGINAS
    =====================================
    */

    const totalPages =
        Math.ceil(
            cursosData.length / itemsPerPage
        );

    /*
    =====================================
    ELEMENTOS PAGINADO
    =====================================
    */

    const prevBtn =
        document.getElementById(
            `prevPage_${Id}_${nivel}`
        );

    const nextBtn =
        document.getElementById(
            `nextPage_${Id}_${nivel}`
        );

    const pageInfo =
        document.getElementById(
            `pageInfo_${Id}_${nivel}`
        );

    const totalRegistros =
        document.getElementById(
            `totalRegistros_${Id}_${nivel}`
        );

    /*
    =====================================
    INFO
    =====================================
    */

    if (pageInfo) {

        pageInfo.innerHTML =
            `Página ${page} de ${totalPages || 1}`;

    }

    if (totalRegistros) {

        totalRegistros.innerHTML =
            cursosData.length;

    }

    /*
    =====================================
    BOTON ANTERIOR
    =====================================
    */

    if (prevBtn) {

        prevBtn.disabled =
            page <= 1;

        prevBtn.onclick = function () {

            if (currentPage > 1) {

                currentPage--;

                renderTable(
                    currentPage,
                    Id,
                    nivel
                );

            }

        };

    }

    /*
    =====================================
    BOTON SIGUIENTE
    =====================================
    */

    if (nextBtn) {

        nextBtn.disabled =
            page >= totalPages;

        nextBtn.onclick = function () {

            if (currentPage < totalPages) {

                currentPage++;

                renderTable(
                    currentPage,
                    Id,
                    nivel
                );

            }

        };

    }

}

function crearTablaVacia(
    container,
    chargeId,
    nivel
) {

    container.innerHTML = `

        <div class="table-responsive">

            <table
                class="table table-striped table-bordered table-condensed table-primary"
            >

                <thead>

                    <tr>

                        <th class="center">
                            CÓDIGO
                        </th>

                        <th class="center">
                            NOMBRE
                        </th>

                        <th class="center">
                            TIPO
                        </th>

                        <th class="center">
                            FECHA
                        </th>

                        <th class="center">
                            PUNTAJE
                        </th>

                        <th class="center">
                            ESTADO
                        </th>

                        <th class="center">
                            RESULTADO
                        </th>

                        <th class="center">
                            CERTIFICADO
                        </th>

                    </tr>

                </thead>

                <tbody
                    id="tableBodyCursos${chargeId}_${nivel}"
                >
                </tbody>

            </table>

            <div
                class="text-center"
                style="margin-top:15px;"
            >

                <button
                    id="prevPage_${chargeId}_${nivel}"
                    class="btn btn-default btn-sm"
                >
                    Anterior
                </button>

                <span
                    id="pageInfo_${chargeId}_${nivel}"
                    style="margin:0 10px;"
                >
                    Página 1
                </span>

                <button
                    id="nextPage_${chargeId}_${nivel}"
                    class="btn btn-default btn-sm"
                >
                    Siguiente
                </button>

                <div style="margin-top:10px;">

                    Total registros:

                    <strong
                        id="totalRegistros_${chargeId}_${nivel}"
                    >
                        0
                    </strong>

                </div>

            </div>

        </div>

    `;

}