<script>
    const elementose = document.querySelectorAll('.eliminar');
    console.log(elementose)
    // Recorrer los elementos y eliminar la etiqueta <i> dentro de cada uno
    elementose.forEach(elemento => {
        const icono = elemento.querySelector('i');
        if (icono) {
            elemento.removeChild(icono);
        }
    })
</script>