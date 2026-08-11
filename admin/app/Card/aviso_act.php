<style>
    * {
        font-family: Arial, Helvetica, sans-serif;
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        background-color: #f2f2f2;
    }

    section {
        display: flex;
        justify-content: center;
        width: 100%;
        padding: 20px;
    }

    .dashboard-card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 1000px;
        padding: 20px;
    }

    .welcome-box {
        cursor: pointer;
        background-color: rgba(128, 128, 128, 0.8);
        color: white;
        padding: 20px 30px;
        border-radius: 6px;
        text-align: center;
        margin-bottom: 20px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
        backdrop-filter: blur(4px);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .welcome-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
    }


    .welcome-box p {
        font-size: 20px;
        font-weight: bold;
        margin: 0;
        color: white;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
    }


    .notes-box {
        cursor: pointer;
        background-color: #fefefe;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 25px;
        font-size: 15px;
        color: #333;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
    }

    .notes-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
    }

    .legend-section {
        cursor: pointer;
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: space-between;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .legend-section:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
    }

    .legend-box {
        flex: 1;
        min-width: 280px;
        background-color: #ffffff;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #ddd;

    }

    .legend-title {
        font-weight: bold;
        font-size: 16px;
        color: #4a4a4a;
        margin-bottom: 12px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 5px;
    }

    .legend-items {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        font-size: 14px;
        gap: 8px;
    }

    .circle {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: inline-block;
        border: 1px solid #ccc;
    }

    /* Curso Colors */
    .green {
        background-color: green;
    }

    .blue {
        background-color: blue;
    }

    .grey {
        background-color: grey;
    }

    .red {
        background-color: red;
    }

    /* Actividad Colors */
    .a1 {
        background-color: #9fa5aa;
    }

    .a2 {
        background-color: #a2ccf5;
    }

    .a3 {
        background-color: #188afd;
    }

    .a5 {
        background-color: #5cb24d;
    }

    .a4 {
        background-color: #f3445c;
    }
</style>

<section>
    <div class="dashboard-card">

        <!-- Bienvenida -->
        <div class="welcome-box">
            <p><?php echo 'BIENVENIDO ' . $_SESSION['NameUsuario']; ?></p>
        </div>

        <!-- Nota o mensaje -->
        <div class="notes-box">
            <?php echo $Consulta; ?>
        </div>

        <!-- Leyenda de colores -->
        <div class="legend-section">

            <!-- Cursos -->
            <div class="legend-box">
                <div class="legend-title">Estado de los Cursos</div>
                <div class="legend-items">
                    <div class="legend-item"><span class="circle green"></span> Asignado/Sin comenzar</div>
                    <div class="legend-item"><span class="circle blue"></span> En proceso</div>
                    <div class="legend-item"><span class="circle red"></span> Sin cerrar / Pasado de fecha</div>
                    <div class="legend-item"><span class="circle grey"></span> Cerrado</div>
                </div>
            </div>

            <!-- Actividades -->
            <div class="legend-box">
                <div class="legend-title">Estado de las Actividades</div>
                <div class="legend-items">
                    <div class="legend-item"><span class="circle a5"></span> No disponible</div>
                    <div class="legend-item"><span class="circle a3"></span> Activa</div>
                    <div class="legend-item"><span class="circle a2"></span> Vista</div>
                    <div class="legend-item"><span class="circle a4"></span> Sin cerrar / Pasada de fecha</div>
                    <div class="legend-item"><span class="circle a1"></span> Cerrada</div>
                </div>
            </div>

        </div>
    </div>
</section>