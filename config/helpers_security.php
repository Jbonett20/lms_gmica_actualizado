<?php
/**
 * Helper de seguridad para sanitización de salida HTML
 * Previene XSS (Cross-Site Scripting) reflejado y almacenado
 * 
 * Uso: <?= h($variable) ?> en lugar de <?= $variable ?>
 * 
 * @param string $value El valor a escapar
 * @return string Valor escapado seguro para HTML
 */
function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
