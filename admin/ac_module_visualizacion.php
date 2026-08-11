<!-- Modal de Visualización Universal -->
<style>
    .modal-visualizacion {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.85);
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .modal-visualizacion-content {
        position: relative;
        background-color: #ffffff;
        margin: 1% auto;
        padding: 0;
        width: 95%;
        max-width: 1800px;
        border-radius: 12px;
        box-shadow: 0 8px 50px rgba(0, 0, 0, 0.3);
        animation: slideDown 0.4s ease-out;
        overflow: hidden;
    }

    @keyframes slideDown {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-visualizacion-header {
        padding: 20px 30px;
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e0e0e0;
    }

    .modal-visualizacion-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 500;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-visualizacion-header h3 i {
        font-size: 22px;
    }

    .modal-visualizacion-close {
        color: #ffffff;
        font-size: 28px;
        font-weight: 300;
        cursor: pointer;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.1);
        border: none;
        padding: 0;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .modal-visualizacion-close:hover,
    .modal-visualizacion-close:focus {
        background-color: rgba(255, 255, 255, 0.25);
        transform: scale(1.1);
    }

    .modal-visualizacion-body {
        padding: 0;
        background-color: #f8f9fa;
        min-height: 500px;
        max-height: 90vh;
    }

    .content-container {
        position: relative;
        width: 100%;
        min-height: 500px;
        background-color: #ffffff;
    }

    .content-container.video-mode {
        padding-bottom: 56.25%; /* Aspecto 16:9 */
        height: 0;
        background-color: #000;
    }

    .content-container.pdf-mode,
    .content-container.doc-mode {
        height: 85vh;
        max-height: 900px;
    }

    .content-container iframe,
    .content-container video,
    .content-container embed,
    .content-container object {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    .content-container video {
        object-fit: contain;
        background-color: #000;
    }

    /* Barra de herramientas personalizada para PDF */
    .pdf-toolbar {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.85);
        padding: 12px 20px;
        border-radius: 50px;
        display: flex;
        gap: 15px;
        align-items: center;
        z-index: 1000;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    }

    .pdf-toolbar button {
        background: transparent;
        border: none;
        color: white;
        font-size: 18px;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 5px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pdf-toolbar button:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: scale(1.1);
    }

    .pdf-toolbar .divider {
        width: 1px;
        height: 25px;
        background: rgba(255, 255, 255, 0.3);
    }

    .pdf-toolbar .page-info {
        color: white;
        font-size: 14px;
        padding: 0 10px;
    }

    .content-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #6c757d;
        font-size: 16px;
    }

    .spinner {
        border: 4px solid #e0e0e0;
        border-radius: 50%;
        border-top: 4px solid #6c757d;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto 15px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .content-error {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #dc3545;
        font-size: 16px;
        width: 80%;
        max-width: 400px;
    }

    .content-error i {
        font-size: 64px;
        margin-bottom: 20px;
        display: block;
        opacity: 0.7;
    }

    .content-error p {
        margin: 10px 0;
        line-height: 1.6;
    }

    .download-link {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .download-link:hover {
        background-color: #5a6268;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .modal-visualizacion-content {
            width: 98%;
            margin: 2% auto;
        }

        .modal-visualizacion-header {
            padding: 15px 20px;
        }

        .modal-visualizacion-header h3 {
            font-size: 16px;
        }

        .modal-visualizacion-close {
            font-size: 24px;
            width: 34px;
            height: 34px;
        }

        .content-container.pdf-mode,
        .content-container.doc-mode {
            height: 75vh;
        }
    }
</style>

<!-- Modal Structure -->
<div id="modalVisualizacion" class="modal-visualizacion">
    <div class="modal-visualizacion-content">
        <div class="modal-visualizacion-header">
            <h3 id="modalVisualizacionTitulo">
                <i class="fas fa-file-alt"></i>
                <span>Vista Previa</span>
            </h3>
            <button class="modal-visualizacion-close" onclick="cerrarModalVisualizacion()">&times;</button>
        </div>
        <div class="modal-visualizacion-body">
            <div id="contentContainer" class="content-container">
                <div id="contentLoader" class="content-loading">
                    <div class="spinner"></div>
                    <div>Cargando contenido...</div>
                </div>
                <div id="contentViewer"></div>
            </div>
        </div>
    </div>
</div>

<script>
    // Función para abrir el modal de visualización
    function abrirModalVisualizacion(url, titulo = 'Vista Previa') {
        const modal = document.getElementById('modalVisualizacion');
        const modalTitulo = document.getElementById('modalVisualizacionTitulo');
        const contentViewer = document.getElementById('contentViewer');
        const contentLoader = document.getElementById('contentLoader');
        const contentContainer = document.getElementById('contentContainer');
        
        // Establecer el título
        const tituloSpan = modalTitulo.querySelector('span');
        if (tituloSpan) {
            tituloSpan.textContent = titulo || 'Vista Previa';
        }
        
        // Detectar tipo de archivo y actualizar icono
        const tipoArchivo = detectarTipoArchivo(url);
        const icono = modalTitulo.querySelector('i');
        if (icono) {
            icono.className = obtenerIcono(tipoArchivo);
        }
        
        // Mostrar el modal
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        
        // Limpiar contenido previo
        contentViewer.innerHTML = '';
        contentLoader.style.display = 'block';
        contentContainer.className = 'content-container';
        
        // Cargar contenido según el tipo
        setTimeout(() => {
            try {
                if (!url || url.trim() === '') {
                    mostrarError('No se proporcionó una URL válida');
                    return;
                }
                
                switch(tipoArchivo) {
                    case 'pdf':
                        cargarPDF(url);
                        break;
                    case 'doc':
                    case 'docx':
                    case 'xls':
                    case 'xlsx':
                    case 'ppt':
                    case 'pptx':
                        cargarDocumento(url);
                        break;
                    case 'youtube':
                        cargarVideoYouTube(url);
                        break;
                    case 'video':
                        cargarVideo(url);
                        break;
                    default:
                        cargarGenerico(url);
                }
            } catch (error) {
                mostrarError('Error al cargar el contenido: ' + error.message);
            }
        }, 300);
    }
    
    // Detectar tipo de archivo por URL
    function detectarTipoArchivo(url) {
        const urlLower = url.toLowerCase();
        
        // YouTube
        if (urlLower.includes('youtube.com') || urlLower.includes('youtu.be')) {
            return 'youtube';
        }
        
        // PDF
        if (urlLower.includes('.pdf')) {
            return 'pdf';
        }
        
        // Documentos de Office
        if (urlLower.includes('.doc') || urlLower.includes('.docx')) return 'doc';
        if (urlLower.includes('.xls') || urlLower.includes('.xlsx')) return 'xls';
        if (urlLower.includes('.ppt') || urlLower.includes('.pptx')) return 'ppt';
        
        // Videos
        if (urlLower.includes('.mp4') || urlLower.includes('.webm') || 
            urlLower.includes('.ogg') || urlLower.includes('repositorio')) {
            return 'video';
        }
        
        return 'generico';
    }
    
    // Obtener icono según tipo
    function obtenerIcono(tipo) {
        const iconos = {
            'pdf': 'fas fa-file-pdf',
            'doc': 'fas fa-file-word',
            'docx': 'fas fa-file-word',
            'xls': 'fas fa-file-excel',
            'xlsx': 'fas fa-file-excel',
            'ppt': 'fas fa-file-powerpoint',
            'pptx': 'fas fa-file-powerpoint',
            'youtube': 'fab fa-youtube',
            'video': 'fas fa-video',
            'generico': 'fas fa-file-alt'
        };
        
        return iconos[tipo] || 'fas fa-file-alt';
    }
    
    // Cargar PDF
    function cargarPDF(url) {
        const contentViewer = document.getElementById('contentViewer');
        const contentLoader = document.getElementById('contentLoader');
        const contentContainer = document.getElementById('contentContainer');
        
        contentContainer.classList.add('pdf-mode');
        
        const iframe = document.createElement('iframe');
        
        // Para archivos externos, usar Google Docs Viewer con embedded
        if (url.includes('http://') || url.includes('https://') || url.includes('repositorio') || url.includes('s3.amazonaws.com')) {
            // Usar viewer embebido que sí funciona en iframe
            iframe.src = `https://docs.google.com/viewer?url=${encodeURIComponent(url)}&embedded=true`;
        } else {
            // Para archivos locales, cargar directamente con el visor del navegador
            iframe.src = url + '#toolbar=1&navpanes=1&scrollbar=1';
            iframe.type = 'application/pdf';
        }
        
        // Agregar timeout para ocultar loader
        setTimeout(() => {
            contentLoader.style.display = 'none';
        }, 3000);
        
        iframe.onload = () => {
            contentLoader.style.display = 'none';
        };
        
        iframe.onerror = () => {
            mostrarError('No se pudo cargar el PDF', url);
        };
        
        contentViewer.appendChild(iframe);
        
        // Agregar barra de herramientas personalizada
        const toolbar = document.createElement('div');
        toolbar.className = 'pdf-toolbar';
        toolbar.innerHTML = `
            <button onclick="descargarArchivo('${url}')" title="Descargar PDF">
                <i class="fas fa-download"></i> Descargar
            </button>
        `;
        
        contentViewer.appendChild(toolbar);
    }
    
    // Cargar documento de Office
    function cargarDocumento(url) {
        const contentViewer = document.getElementById('contentViewer');
        const contentLoader = document.getElementById('contentLoader');
        const contentContainer = document.getElementById('contentContainer');
        
        contentContainer.classList.add('doc-mode');
        
        const iframe = document.createElement('iframe');
        
        // Detectar el tipo de archivo
        const tipoArchivo = detectarTipoArchivo(url);
        
        // Para todos los documentos de Office, intentar con Office Online primero
        iframe.src = `https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(url)}`;
        
        // Agregar timeout para ocultar loader
        setTimeout(() => {
            contentLoader.style.display = 'none';
        }, 3000);
        
        iframe.onload = () => {
            contentLoader.style.display = 'none';
        };
        
        iframe.onerror = () => {
            // Fallback a Google Docs Viewer embebido
            iframe.src = `https://docs.google.com/viewer?url=${encodeURIComponent(url)}&embedded=true`;
        };
        
        contentViewer.appendChild(iframe);
    }
    
    // Cargar video de YouTube
    function cargarVideoYouTube(url) {
        const contentViewer = document.getElementById('contentViewer');
        const contentLoader = document.getElementById('contentLoader');
        const contentContainer = document.getElementById('contentContainer');
        
        contentContainer.classList.add('video-mode');
        
        let videoId = '';
        
        // Extraer ID del video
        if (url.includes('youtube.com/watch?v=')) {
            videoId = url.split('v=')[1].split('&')[0];
        } else if (url.includes('youtu.be/')) {
            videoId = url.split('youtu.be/')[1].split('?')[0];
        } else if (url.includes('youtube.com/embed/')) {
            videoId = url.split('embed/')[1].split('?')[0];
        }
        
        if (!videoId) {
            mostrarError('No se pudo extraer el ID del video de YouTube');
            return;
        }
        
        const embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1`;
        const iframe = document.createElement('iframe');
        iframe.src = embedUrl;
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
        iframe.allowFullscreen = true;
        
        iframe.onload = () => {
            contentLoader.style.display = 'none';
        };
        
        contentViewer.appendChild(iframe);
    }
    
    // Cargar video directo
    function cargarVideo(url) {
        const contentViewer = document.getElementById('contentViewer');
        const contentLoader = document.getElementById('contentLoader');
        const contentContainer = document.getElementById('contentContainer');
        
        contentContainer.classList.add('video-mode');
        
        const video = document.createElement('video');
        video.controls = true;
        video.autoplay = true;
        video.preload = 'auto';
        
        const source = document.createElement('source');
        source.src = url;
        source.type = 'video/mp4';
        
        video.appendChild(source);
        
        video.onloadeddata = () => {
            contentLoader.style.display = 'none';
        };
        
        video.onerror = () => {
            mostrarError('Error al cargar el video del repositorio');
        };
        
        contentViewer.appendChild(video);
    }
    
    // Cargar contenido genérico
    // Cargar contenido genérico
    function cargarGenerico(url) {
        const contentViewer = document.getElementById('contentViewer');
        const contentLoader = document.getElementById('contentLoader');
        const contentContainer = document.getElementById('contentContainer');
        
        contentContainer.classList.add('pdf-mode');
        
        const iframe = document.createElement('iframe');
        iframe.src = url;
        
        // Agregar timeout para ocultar loader por si el evento onload no se dispara
        setTimeout(() => {
            contentLoader.style.display = 'none';
        }, 3000);
        
        iframe.onload = () => {
            contentLoader.style.display = 'none';
        };
        
        iframe.onerror = () => {
            mostrarError('No se pudo cargar el contenido', url);
        };
        
        contentViewer.appendChild(iframe);
    }
    
    // Cerrar modal
    function cerrarModalVisualizacion() {
        const modal = document.getElementById('modalVisualizacion');
        const contentViewer = document.getElementById('contentViewer');
        const contentContainer = document.getElementById('contentContainer');
        
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        
        // Limpiar contenido
        contentViewer.innerHTML = '';
        contentContainer.className = 'content-container';
    }
    
    // Mostrar error
    function mostrarError(mensaje, url = '') {
        const contentViewer = document.getElementById('contentViewer');
        const contentLoader = document.getElementById('contentLoader');
        
        contentLoader.style.display = 'none';
        
        let descargaHTML = '';
        if (url) {
            descargaHTML = `<a href="${url}" target="_blank" class="download-link">
                <i class="fas fa-download"></i> Descargar archivo
            </a>`;
        }
        
        contentViewer.innerHTML = `
            <div class="content-error">
                <i class="fas fa-exclamation-circle"></i>
                <p><strong>${mensaje}</strong></p>
                <p>El contenido no se puede previsualizar en el navegador.</p>
                ${descargaHTML}
            </div>
        `;
    }
    
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        const modal = document.getElementById('modalVisualizacion');
        if (event.target === modal) {
            cerrarModalVisualizacion();
        }
    }
    
    // Cerrar modal con ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('modalVisualizacion');
            if (modal.style.display === 'block') {
                cerrarModalVisualizacion();
            }
        }
    });
    
    // Función auxiliar para la barra de herramientas
    function descargarArchivo(url) {
        const link = document.createElement('a');
        link.href = url;
        link.download = url.split('/').pop();
        link.target = '_blank';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
