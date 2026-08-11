/**
 * API SCORM Universal para Previsualización (1.2 & 2004)
 * Modo solo lectura - No guarda datos en base de datos
 * Solo simula respuestas SCORM para que el contenido funcione correctamente
 */

console.log("%c[SCORM PREVIEW MODE] API Cargada - Modo Previsualización", "color: #764ba2; font-weight: bold; font-size: 14px;");
console.log("%cEsta es una previsualización. No se guardará ningún progreso ni calificación.", "color: #ff6b6b; font-style: italic;");

// Almacenamiento temporal en memoria (no persiste)
const SCORM_DATA_STORAGE = {
    'cmi.core.student_name': 'Previsualización SCORM',
    'cmi.student_name': 'Previsualización SCORM',
    'cmi.learner_name': 'Previsualización SCORM',
    'cmi.core.student_id': 'preview',
    'cmi.learner_id': 'preview',
    'cmi.core.lesson_status': 'incomplete',
    'cmi.completion_status': 'incomplete'
};

const SCORM_PREVIEW_HANDLER = {
    isInitialized: false,
    
    getData: function(element) {
        const value = Object.prototype.hasOwnProperty.call(SCORM_DATA_STORAGE, element) ? SCORM_DATA_STORAGE[element] : "";
        console.log(`%c[SCORM GET] ${element} = ${value}`, "color: #4ecdc4;");
        return value;
    },
    
    setData: function(element, value) {
        console.log(`%c[SCORM SET] ${element} = ${value}`, "color: #95e1d3;");
        SCORM_DATA_STORAGE[element] = value;
        
        // Log especial para datos importantes
        if (element.includes('score') || element.includes('status') || element.includes('completion')) {
            console.log(`%c📊 Dato importante capturado: ${element} = ${value}`, "color: #f38181; font-weight: bold;");
        }
        
        return "true";
    },
    
    commit: function() {
        console.log("%c[SCORM COMMIT] Datos confirmados (solo en memoria)", "color: #ffd93d;");
        return "true";
    },
    
    exit: function() {
        console.log("%c[SCORM EXIT] Finalizando previsualización...", "color: #ff6b6b; font-weight: bold;");
        console.log("Datos capturados durante la sesión:", SCORM_DATA_STORAGE);
        
        // Cerrar ventana después de un breve delay
        setTimeout(() => {
            window.close();
            // Si window.close() no funciona (bloqueado por el navegador), redirigir
            if (!window.closed) {
                console.log("No se pudo cerrar la ventana. Presiona el botón 'Cerrar' en el encabezado.");
            }
        }, 500);
        
        return "true";
    }
};

// ========================================
// SCORM 1.2 API
// ========================================
window.API = {
    LMSInitialize: function(parameter) {
        console.log("%c[SCORM 1.2] LMSInitialize()", "color: #6c5ce7; font-weight: bold;");
        SCORM_PREVIEW_HANDLER.isInitialized = true;
        return "true";
    },
    
    LMSFinish: function(parameter) {
        console.log("%c[SCORM 1.2] LMSFinish()", "color: #a29bfe; font-weight: bold;");
        SCORM_PREVIEW_HANDLER.isInitialized = false;
        return SCORM_PREVIEW_HANDLER.exit();
    },
    
    LMSGetValue: function(element) {
        return SCORM_PREVIEW_HANDLER.getData(element);
    },
    
    LMSSetValue: function(element, value) {
        return SCORM_PREVIEW_HANDLER.setData(element, value);
    },
    
    LMSCommit: function(parameter) {
        return SCORM_PREVIEW_HANDLER.commit();
    },
    
    LMSGetLastError: function() {
        return "0";
    },
    
    LMSGetErrorString: function(errorCode) {
        return "No error";
    },
    
    LMSGetDiagnostic: function(errorCode) {
        return "Diagnostic: No error";
    }
};

// ========================================
// SCORM 2004 (4th Edition) API
// ========================================
window.API_1484_11 = {
    Initialize: function(parameter) {
        console.log("%c[SCORM 2004] Initialize()", "color: #00b894; font-weight: bold;");
        SCORM_PREVIEW_HANDLER.isInitialized = true;
        return "true";
    },
    
    Terminate: function(parameter) {
        console.log("%c[SCORM 2004] Terminate()", "color: #00cec9; font-weight: bold;");
        SCORM_PREVIEW_HANDLER.isInitialized = false;
        return SCORM_PREVIEW_HANDLER.exit();
    },
    
    GetValue: function(element) {
        return SCORM_PREVIEW_HANDLER.getData(element);
    },
    
    SetValue: function(element, value) {
        return SCORM_PREVIEW_HANDLER.setData(element, value);
    },
    
    Commit: function(parameter) {
        return SCORM_PREVIEW_HANDLER.commit();
    },
    
    GetLastError: function() {
        return "0";
    },
    
    GetErrorString: function(errorCode) {
        return "No error";
    },
    
    GetDiagnostic: function(errorCode) {
        return "Diagnostic: No error";
    }
};

function exposeScormApi(name, apiObject) {
    window[name] = apiObject;

    try {
        if (window.parent && window.parent !== window) {
            window.parent[name] = apiObject;
        }
    } catch (e) {
        // Ignorar si el parent no es accesible.
    }

    try {
        if (window.top && window.top !== window) {
            window.top[name] = apiObject;
        }
    } catch (e) {
        // Ignorar si el top no es accesible.
    }
}

exposeScormApi('API', window.API);
exposeScormApi('API_1484_11', window.API_1484_11);

// ========================================
// Utilidades adicionales para debugging
// ========================================

// Mostrar resumen de datos al cerrar la ventana
window.addEventListener('beforeunload', function(e) {
    if (Object.keys(SCORM_DATA_STORAGE).length > 0) {
        console.log("%c=== RESUMEN DE DATOS SCORM CAPTURADOS ===", "color: #e17055; font-weight: bold; font-size: 16px;");
        console.table(SCORM_DATA_STORAGE);
    }
});

// Función global para ver datos en consola (útil para debugging)
window.getSCORMData = function() {
    console.log("%cDatos SCORM actuales:", "font-weight: bold;");
    console.table(SCORM_DATA_STORAGE);
    return SCORM_DATA_STORAGE;
};

console.log("%c✓ API SCORM lista para previsualización", "color: #00b894; font-weight: bold;");
console.log("%cPara ver los datos capturados, escribe: getSCORMData()", "color: #636e72; font-style: italic;");
