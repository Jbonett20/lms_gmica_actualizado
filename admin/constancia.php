<?php
require_once '../vendor/autoload.php';

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;

try {
    // Ruta de la imagen de fondo
    $imgPathFondo = '../assets/images/marco_certificado.png';

    // Crear una nueva instancia de HTML2PDF con el tamaño de papel A4
    $html2pdf = new HTML2PDF('L', 'A4', 'es', true, 'UTF-8', array(0, 0, 0, 0));

    // Incluir el archivo que contiene el certificado y almacenar el contenido en la variable
    ob_start();
    include('certificado_source.php');
    $content = ob_get_clean();

    // Agregar la imagen de fondo en la primera página
    $html2pdf->pdf->AddPage();
    $html2pdf->pdf->Image($imgPathFondo, 0, 0, 297, 210); // Tamaño A4

    // Agregar el contenido HTML directamente sobre la imagen de fondo
    $html2pdf->pdf->writeHTML($content, isset($_GET['vuehtml']), true, true);

    // Output del PDF
    $html2pdf->Output('Constancia_ISUZU.pdf');
} catch (HTML2PDF_exception $e) {
    echo $e;
    exit;
}
?>
