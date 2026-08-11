<h3>Información</h3>

<?php if (!empty($Prerrequisitos)) : ?>
    <p>Para poder asignar alumnos a esta programación del curso <strong>
        <?php echo htmlspecialchars($Prerrequisitos[0]['course'] ?? 'Curso no definido', ENT_QUOTES, 'UTF-8'); ?>
    </strong>, es necesario que hayan visto y aprobado los siguientes cursos:</p>
    
    <ul>
        <?php foreach ($cursopre as $curso) : ?>
            <li><strong><?php echo htmlspecialchars($curso['course'] ?? 'Curso no definido', ENT_QUOTES, 'UTF-8'); ?></strong></li>
        <?php endforeach; ?>
    </ul>
    <p>Ya que estos cursos son prerrequisitos.</p>
<?php else : ?>
    <p>No hay prerrequisitos definidos para este curso.</p>
<?php endif; ?>


