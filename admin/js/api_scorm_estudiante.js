/**
 * API SCORM Universal para Estudiantes (1.2 & 2004)
 * Guarda progreso y calificaciones en la base de datos
 */

console.log("%c[SCORM ESTUDIANTE] API Cargada - Guardando datos reales", "color: #667eea; font-weight: bold; font-size: 14px;");

// Configuración desde PHP
if (typeof SCORM_CONFIG === 'undefined') {
    console.error('[SCORM] Error: SCORM_CONFIG no está definido');
}

const USER_ID = SCORM_CONFIG.userId;
const USER_NAME = SCORM_CONFIG.userName || `Estudiante ${USER_ID}`;
const ACTIVITY_SCHEDULE_ID = SCORM_CONFIG.activityScheduleId;

// Almacenamiento local (sincronizado con BD)
const SCORM_DATA = {
    'cmi.core.student_name': USER_NAME,
    'cmi.student_name': USER_NAME,
    'cmi.learner_name': USER_NAME,
    'cmi.core.student_id': String(USER_ID),
    'cmi.learner_id': String(USER_ID),
    'cmi.core.lesson_status': 'incomplete',
    'cmi.completion_status': 'incomplete'
};

const SCORM_HANDLER = {
    isInitialized: false,
    lastSaveTime: Date.now(),
    saveInterval: 3000, // Guardar cada 3 segundos como máximo
    pendingSaves: [],
    
    /**
     * Obtener valor
     */
    getData: function(element) {
        const value = Object.prototype.hasOwnProperty.call(SCORM_DATA, element) ? SCORM_DATA[element] : "";
        console.log(`%c[SCORM GET] ${element} = ${value}`, "color: #4ecdc4;");
        return value;
    },
    
    /**
     * Guardar valor
     */
    setData: function(element, value) {
        console.log(`%c[SCORM SET] ${element} = ${value}`, "color: #95e1d3;");
        
        // Guardar en memoria local
        SCORM_DATA[element] = value;
        
        // Marcar para guardar en BD
        this.pendingSaves.push({ element, value });
        
        // Log especial para datos importantes
        if (this.isImportantData(element)) {
            console.log(`%c📊 Dato importante: ${element} = ${value}`, "color: #f38181; font-weight: bold;");
            this.updateProgressIndicator(element, value);
        }
        
        return "true";
    },
    
    /**
     * Verificar si es un dato importante
     */
    isImportantData: function(element) {
        const importantes = [
            'cmi.core.score.raw',
            'cmi.score.raw',
            'cmi.score.scaled',
            'cmi.core.lesson_status',
            'cmi.completion_status',
            'cmi.success_status'
        ];
        return importantes.some(imp => element.includes(imp));
    },
    
    /**
     * Actualizar indicador de progreso en el header
     */
    updateProgressIndicator: function(element, value) {
        const indicator = document.getElementById('progress-status');
        if (!indicator) return;
        
        if (element.includes('lesson_status') || element.includes('completion_status')) {
            const estados = {
                'completed': '✓ Completado',
                'incomplete': 'En progreso',
                'passed': '✓ Aprobado',
                'failed': '✗ No aprobado',
                'browsed': 'Navegando'
            };
            indicator.textContent = estados[value] || value;
        }
        
        if (element.includes('score')) {
            indicator.textContent = `Puntuación: ${value}`;
        }
    },
    
    /**
     * Confirmar guardado (Commit)
     */
    commit: function() {
        console.log("%c[SCORM COMMIT] Guardando datos en base de datos...", "color: #ffd93d; font-weight: bold;");
        
        // Guardar todos los datos pendientes
        this.saveAllPendingData();
        
        return "true";
    },
    
    /**
     * Guardar todos los datos pendientes
     */
    saveAllPendingData: function() {
        if (this.pendingSaves.length === 0) {
            console.log("[SCORM] No hay datos pendientes para guardar");
            return;
        }
        
        // Procesar cada dato pendiente
        const uniqueData = {};
        this.pendingSaves.forEach(item => {
            uniqueData[item.element] = item.value;
        });
        
        // Enviar cada dato a la BD
        Object.keys(uniqueData).forEach(element => {
            this.saveToDB(element, uniqueData[element]);
        });
        
        // Limpiar pendientes
        this.pendingSaves = [];
    },
    
    /**
     * Guardar a la base de datos
     */
    saveToDB: function(element, value) {
        const formData = new FormData();
        formData.append('elemento', element);
        formData.append('valor', value);
        formData.append('activity_schedule_id', ACTIVITY_SCHEDULE_ID);
        
        fetch('guardar_progreso_scorm.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log(`%c✓ Guardado: ${element}`, "color: #51cf66;");
                if (data.score > 0) {
                    console.log(`%c📊 Puntuación guardada: ${data.score}`, "color: #ff6b6b; font-weight: bold;");
                }
            } else {
                console.error('Error guardando:', data);
            }
        })
        .catch(err => {
            console.error("Error enviando a BD:", err);
        });
    },
    
    /**
     * Salir y finalizar
     */
    exit: function() {
        console.log("%c[SCORM EXIT] Finalizando actividad y guardando datos...", "color: #ff6b6b; font-weight: bold;");
        
        // Guardar todos los datos pendientes antes de salir
        this.saveAllPendingData();
        
        // Mostrar resumen
        console.log("%c=== RESUMEN DE LA ACTIVIDAD ===", "color: #e17055; font-weight: bold; font-size: 16px;");
        console.table(SCORM_DATA);
        
        // Cerrar después de un breve delay para asegurar que se guarden los datos
        setTimeout(() => {
            window.close();
            // Si no se puede cerrar, redirigir
            if (!window.closed) {
                window.location.href = "index.php";
            }
        }, 1000);
        
        return "true";
    }
};

// Auto-guardar periódicamente
setInterval(() => {
    if (SCORM_HANDLER.pendingSaves.length > 0) {
        SCORM_HANDLER.saveAllPendingData();
    }
}, SCORM_HANDLER.saveInterval);

// ========================================
// SCORM 1.2 API
// ========================================
window.API = {
    LMSInitialize: function(parameter) {
        console.log("%c[SCORM 1.2] LMSInitialize()", "color: #6c5ce7; font-weight: bold;");
        SCORM_HANDLER.isInitialized = true;
        return "true";
    },
    
    LMSFinish: function(parameter) {
        console.log("%c[SCORM 1.2] LMSFinish()", "color: #a29bfe; font-weight: bold;");
        SCORM_HANDLER.isInitialized = false;
        return SCORM_HANDLER.exit();
    },
    
    LMSGetValue: function(element) {
        return SCORM_HANDLER.getData(element);
    },
    
    LMSSetValue: function(element, value) {
        return SCORM_HANDLER.setData(element, value);
    },
    
    LMSCommit: function(parameter) {
        return SCORM_HANDLER.commit();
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
        SCORM_HANDLER.isInitialized = true;
        return "true";
    },
    
    Terminate: function(parameter) {
        console.log("%c[SCORM 2004] Terminate()", "color: #00cec9; font-weight: bold;");
        SCORM_HANDLER.isInitialized = false;
        return SCORM_HANDLER.exit();
    },
    
    GetValue: function(element) {
        return SCORM_HANDLER.getData(element);
    },
    
    SetValue: function(element, value) {
        return SCORM_HANDLER.setData(element, value);
    },
    
    Commit: function(parameter) {
        return SCORM_HANDLER.commit();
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
// Guardar antes de cerrar la ventana
// ========================================
window.addEventListener('beforeunload', function(e) {
    SCORM_HANDLER.saveAllPendingData();
    
    if (Object.keys(SCORM_DATA).length > 0) {
        console.log("%c=== DATOS FINALES GUARDADOS ===", "color: #e17055; font-weight: bold; font-size: 16px;");
        console.table(SCORM_DATA);
    }
});

// Función global para debugging
window.getSCORMData = function() {
    console.log("%cDatos SCORM actuales:", "font-weight: bold;");
    console.table(SCORM_DATA);
    return SCORM_DATA;
};

console.log("%c✓ API SCORM lista para guardar datos", "color: #00b894; font-weight: bold;");
console.log(`%cUsuario: ${USER_ID} | Actividad: ${ACTIVITY_SCHEDULE_ID}`, "color: #636e72;");
console.log("%cPara ver los datos capturados, escribe: getSCORMData()", "color: #636e72; font-style: italic;");
