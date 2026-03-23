<?php
/**
 * @var \App\View\AppView $this
 * @var array $ubicaciones
 */
?>
<style>
    .attendance-card {
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    .method-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 30px 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        height: 100%;
    }
    .method-card:hover {
        background: rgba(255, 255, 255, 0.07);
        transform: translateY(-5px);
        border-color: rgba(255, 255, 255, 0.2);
    }
    .method-card.active {
        background: rgba(56, 189, 248, 0.1);
        border-color: rgba(56, 189, 248, 0.4);
    }
    .input-group-text.bg-input {
        background: rgba(30, 41, 59, 0.7);
    }
    .form-control.bg-input {
        background: rgba(30, 41, 59, 0.7);
    }
    .form-control.bg-input:focus {
        background: rgba(30, 41, 59, 0.9);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
    }
    .rounded-xl { border-radius: 16px !important; }
    .shadow-success { box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3); }
    .shadow-warning { box-shadow: 0 10px 15px -3px rgba(234, 179, 8, 0.3); }
    .shadow-info { box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3); }
    
    /* Animations */
    .fade-in { animation: fadeIn 0.4s ease-out forwards; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: .8; transform: scale(1.05); }
    }
</style>

<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-4">
        <div class="card attendance-card overflow-hidden">
            <div class="card-header border-0 bg-transparent pt-4 pb-0 text-center">
                <h3 class="card-title float-none text-white font-weight-bold">
                    <i class="fas fa-clock text-info mr-2"></i> Control de Asistencia
                </h3>
                <p class="text-white-50 small mt-1">RAR Asistencia • Registro Seguro</p>
            </div>
            
            <div class="card-body p-4">
                <!-- 1. Location Status (Unified) -->
                <div id="location-wrapper" class="mb-4">
                    <div id="location-status" class="alert bg-light-transparent text-white border-0 py-3 mb-0 rounded-xl">
                        <div class="d-flex align-items-center">
                            <div class="mr-3 status-icon">
                                <i class="fas fa-spinner fa-spin text-info fa-lg"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold status-title">Validando ubicación...</div>
                                <div class="text-white-50 small status-subtitle">Espere un momento</div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Errors -->
                    <div id="location-error-container" class="alert alert-warning border-0 d-none text-center mt-3 rounded-xl">
                        <p id="location-error-msg" class="mb-3"></p>
                        <button id="retry-location-btn" class="btn btn-primary btn-block rounded-pill">
                            <i class="fas fa-map-marker-alt mr-2"></i> Reintentar Ubicación
                        </button>
                    </div>
                </div>

                <!-- 2. Method Selector (Initial screen after location success) -->
                <div id="method-selector" class="d-none fade-in">
                    <h5 class="text-white text-center mb-4">¿Cómo desea marcar hoy?</h5>
                    <div class="row gutter-sm">
                        <div class="col-6">
                            <div class="method-card text-center" onclick="selectMethod('photo')">
                                <div class="icon-shape bg-success-gradient text-white rounded-circle shadow-sm mb-3 mx-auto">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <div class="text-white font-weight-bold">Foto + DNI</div>
                                <div class="text-white-50 x-small mt-1">Más rápido</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="method-card text-center" onclick="selectMethod('bio')">
                                <div class="icon-shape bg-info-gradient text-white rounded-circle shadow-sm mb-3 mx-auto">
                                    <i class="fas fa-fingerprint"></i>
                                </div>
                                <div class="text-white font-weight-bold">Huella Digital</div>
                                <div class="text-white-50 x-small mt-1">Más seguro</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Method Containers -->
                <div id="method-photo" class="method-flow-container d-none fade-in">
                    <?= $this->element('attendance/photo_method') ?>
                </div>

                <div id="method-biometric" class="method-flow-container d-none fade-in">
                    <?= $this->element('attendance/biometric_method') ?>
                </div>

                <!-- Camera Errors -->
                <div id="camera-error-container" class="alert alert-warning border-0 d-none text-center mt-3 rounded-xl">
                    <p id="camera-error-msg" class="mb-3"></p>
                    <button id="retry-camera-btn" class="btn btn-primary btn-block rounded-pill">
                        <i class="fas fa-sync mr-2"></i> Reintentar Cámara
                    </button>
                </div>

                <!-- Processing Overlay (Optional) -->
                <div id="initial-setup" class="text-center py-5">
                    <div class="animate-pulse mb-3">
                         <i class="fas fa-universal-access fa-4x text-white-50"></i>
                    </div>
                    <p class="text-white-50">Iniciando protocolo de seguridad...</p>
                    
                    <!-- Rescue Button (Hidden by default, shown after timeout) -->
                    <div id="rescue-container" class="mt-4 d-none">
                        <button type="button" class="btn btn-warning rounded-pill px-4" onclick="initGeolocation()">
                            <i class="fas fa-redo-alt mr-2"></i> ¿Sigue bloqueado? Reintentar
                        </button>
                    </div>
                </div>

                <!-- Visible Debug Console (Toggle with a hidden shortcut or visible in dev) -->
                <div id="debug-console" class="mt-4 p-2 rounded bg-black-transparent x-small text-info d-none" style="font-family: monospace; max-height: 100px; overflow-y: auto; background: rgba(0,0,0,0.3);">
                    <div>[System] Log de inicialización iniciado...</div>
                </div>
            </div>
            
            <div class="card-footer bg-transparent border-0 text-center pb-4 pt-0">
                <button type="button" class="btn btn-link text-white-50 small" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt mr-1"></i> Forzar actualización
                </button>
                <button type="button" class="btn btn-link text-white-50 small ml-2" onclick="startAppManual()">
                    <i class="fas fa-play mr-1"></i> Iniciar manual
                </button>
                <button type="button" class="btn btn-link text-white-50 small ml-2" onclick="$('#debug-console').toggleClass('d-none')">
                    <i class="fas fa-terminal mr-1"></i> Ver log
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Configuration & State
    var allowedLocations = <?php echo json_encode($ubicaciones ?? []); ?>;
    var saveUrl = "<?php echo $this->Url->build(['action' => 'guardarMarcado']); ?>";
    var bioUrlGet = "<?php echo $this->Url->build(['action' => 'getAuthenticationArgs']); ?>";
    var bioUrlMark = "<?php echo $this->Url->build(['action' => 'marcarConHuella']); ?>";
    var csrfToken = "<?php echo $this->request->getAttribute('csrfToken'); ?>";

    // Debug helper defined FIRST
    function debugLog(msg) {
        console.log(msg);
        var consoleEl = document.getElementById('debug-console');
        if (consoleEl) {
            var entry = document.createElement('div');
            entry.innerText = '[' + new Date().toLocaleTimeString() + '] ' + msg;
            consoleEl.appendChild(entry);
            consoleEl.scrollTop = consoleEl.scrollHeight;
        }
    }

    // Global Error Handler defined SECOND
    window.onerror = function(msg, url, line, col, error) {
        debugLog("FATAL JS ERROR: " + msg + " (Línea: " + line + ")");
        return false;
    };

    var state = {
        currentPosition: null,
        stream: null,
        photoData: null,
        submitting: false,
        activeMethod: null
    };

    // Immediate test to see if script runs at all
    var debugInit = document.getElementById('debug-console');
    if (debugInit) debugInit.classList.remove('d-none');
    debugLog("Script diagnostic: Iniciando carga de lógica...");

    var appStarted = false;
    function startAppManual() {
        if (appStarted) return;
        appStarted = true;
        debugLog("Aplicación arrancada (Manual/Auto).");
        
        if (typeof $ === 'undefined') {
            debugLog("ERROR: jQuery no detectado.");
            var setup = document.getElementById('initial-setup');
            if (setup) setup.innerHTML = '<h3 class="text-danger">Error: jQuery no cargado</h3>';
            return;
        }

        // Show rescue container if logic doesn't finish
        setTimeout(function() {
            var rescue = document.getElementById('rescue-container');
            if (rescue && !state.currentPosition) {
                rescue.classList.remove('d-none');
            }
        }, 3000);

        initGeolocation();
        registerEvents();
    }

    function registerEvents() {
        debugLog("Registrando eventos de interfaz...");
        
        $(document).on('click', '.btn-change-method', function() {
            state.activeMethod = null;
            $('.method-flow-container').addClass('d-none');
            $('#method-selector').removeClass('d-none').addClass('fade-in');
            
            if (state.stream) {
                state.stream.getTracks().forEach(function(track) { track.stop(); });
                state.stream = null;
            }
        });

        $(document).on('click', '#retry-location-btn', function() { initGeolocation(); });
        $(document).on('click', '#retry-camera-btn', function() { initCamera(); });

        $(document).on('click', '.btn-mark', function() {
            if (state.submitting) return;
            var btn = $(this);
            var tipo = btn.data('tipo');
            var dni = $('#dni').val();

            if (!dni) { Swal.fire('Error', 'Ingrese su DNI.', 'warning'); return; }
            
            var video = document.getElementById('video');
            var canvas = document.getElementById('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            state.photoData = canvas.toDataURL('image/jpeg', 0.7);

            state.submitting = true;
            var originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

            $.ajax({
                url: saveUrl, method: 'POST', dataType: 'json',
                data: { tipo: tipo, dni: dni, latitud: state.currentPosition.latitude, longitud: state.currentPosition.longitude, foto_blob: state.photoData },
                success: function(res) {
                    if (res.success) {
                        Swal.fire('¡Registrado!', res.message, 'success').then(function() { location.reload(); });
                    } else {
                        Swal.fire('Error', res.message, 'error');
                        btn.prop('disabled', false).html(originalHtml);
                        state.submitting = false;
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Fallo de conexión.', 'error');
                    btn.prop('disabled', false).html(originalHtml);
                    state.submitting = false;
                }
            });
        });

        $(document).on('click', '.btn-mark-bio', function() {
            if (state.submitting) return;
            var btn = $(this);
            var tipo = btn.data('tipo');
            var originalHtml = btn.html();

            debugLog("Marcación biométrica iniciada (" + tipo + ")");
            state.submitting = true;
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

            fetch(bioUrlGet, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function(resp) { return resp.json(); })
                .then(function(argsJson) {
                    if(!argsJson.success) throw new Error(argsJson.message);
                    var args = argsJson.data;
                    
                    // Convert Challenge & Credentials 
                    args.publicKey.challenge = base64ToArrayBuffer(args.publicKey.challenge);
                    if(args.publicKey.allowCredentials) {
                        for(var i=0; i < args.publicKey.allowCredentials.length; i++) {
                            args.publicKey.allowCredentials[i].id = base64ToArrayBuffer(args.publicKey.allowCredentials[i].id);
                        }
                    }
                    
                    // Native hint for biometrics (PIN/Fingerprint)
                    args.publicKey.userVerification = 'required';
                    
                    debugLog("Solicitando autenticación biométrica...");
                    return navigator.credentials.get({ publicKey: args.publicKey });
                })
                .then(function(assertion) {
                    var markData = {
                        tipo: tipo,
                        latitud: state.currentPosition.latitude,
                        longitud: state.currentPosition.longitude,
                        // rawId as Base64URL is required for strict binary matching
                        rawId: arrayBufferToBase64(assertion.rawId),
                        clientDataJSON: arrayBufferToBase64(assertion.response.clientDataJSON),
                        authenticatorData: arrayBufferToBase64(assertion.response.authenticatorData),
                        signature: arrayBufferToBase64(assertion.response.signature)
                    };
                    return fetch(bioUrlMark, {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json', 
                            'Accept': 'application/json',
                            'X-CSRF-Token': csrfToken, 
                            'X-Requested-With': 'XMLHttpRequest' 
                        },
                        body: JSON.stringify(markData)
                    });
                })
                .then(function(respMark) { return respMark.json(); })
                .then(function(res) {
                    if(res.success) {
                        Swal.fire('¡Registrado!', res.message, 'success').then(function() { location.reload(); });
                    } else {
                        throw new Error(res.message);
                    }
                })
                .catch(function(err) {
                    debugLog("Error biometría: " + err.name + " - " + err.message);
                    
                    // Default to the specific error message if available (Backend errors)
                    var userMsg = err.message || "No se pudo reconocer la huella.";
                    
                    // Override with friendly messages for specific Browser errors
                    if (err.name === 'NotAllowedError') userMsg = "Operación cancelada o tiempo agotado.";
                    if (err.name === 'NotSupportedError') userMsg = "Su dispositivo no soporta biometría local.";
                    if (err.name === 'SecurityError') userMsg = "Error de seguridad del navegador.";
                    if (err.name === 'AbortError') userMsg = "Proceso interrumpido.";
                    
                    Swal.fire({
                        title: 'Atención',
                        text: userMsg,
                        icon: 'warning',
                        confirmButtonText: 'Entendido'
                    });
                    
                    btn.prop('disabled', false).html(originalHtml);
                    state.submitting = false;
                });
        });

        $(document).on('click', '#retake-btn', function() {
            $('#photo-preview').addClass('d-none');
            $('#video').removeClass('d-none');
            state.photoData = null;
        });
    }

    // Method Selection handler
    function selectMethod(method) {
        debugLog("Seleccionando método: " + method);
        state.activeMethod = method;
        $('#method-selector').addClass('d-none');
        
        if (method === 'photo') {
            $('#method-photo').removeClass('d-none').addClass('fade-in');
            initCamera();
        } else {
            $('#method-biometric').removeClass('d-none').addClass('fade-in');
            // Cleanup camera if was active
            if (state.stream) {
                state.stream.getTracks().forEach(function(track) { track.stop(); });
                state.stream = null;
            }
        }
    }


    // Unified Geolocation Logic
    document.addEventListener('DOMContentLoaded', function() {
        startAppManual();
    });

    // Fallback if DOMContentLoaded already fired or fails
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        setTimeout(startAppManual, 500);
    }

    function initGeolocation() {
        debugLog("Iniciando initGeolocation...");
        
        // Defensive status update
        var titleEl = document.querySelector('.status-title');
        var subtEl = document.querySelector('.status-subtitle');
        if (titleEl) titleEl.innerText = 'Buscando GPS...';
        if (subtEl) subtEl.innerText = 'Fase 1: Geolimitación';

        $('#location-error-container').addClass('d-none');
        
        if (!navigator.geolocation) {
            console.error("initGeolocation: Navigator geolocation not supported.");
            updateLocationStatus('error', 'Navegador no compatible', 'Error crítico de sistema');
            return;
        }

        // Safety timeout: if 10s pass without ANY callback, show error anyway
        var safetyTimeout = setTimeout(function() {
            if (!state.currentPosition && !$('#location-error-container').is(':visible')) {
                console.warn("initGeolocation: Safety timeout reached.");
                handleLocationError({ code: 3, message: 'Timeout de seguridad (10s)' });
            }
        }, 10000);

        console.log("initGeolocation: Requesting getCurrentPosition...");
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                clearTimeout(safetyTimeout);
                console.log("initGeolocation: Success");
                state.currentPosition = pos.coords;
                validateGeofence();
            },
            function(err) {
                clearTimeout(safetyTimeout);
                console.error("initGeolocation: Error", err);
                handleLocationError(err);
            },
            { enableHighAccuracy: false, timeout: 20000, maximumAge: 60000 }
        );
    }

    function handleLocationError(error) {
        var msg = 'Acceso a ubicación denegado.';
        if(error.code === 2) msg = 'Señal GPS no disponible.';
        if(error.code === 3) msg = 'Tiempo de espera agotado. Verifique su señal GPS.';
        
        debugLog("Error Ubicación: " + msg);
        updateLocationStatus('error', msg, 'Ubicación no disponible');
        $('#location-error-msg').text(msg);
        $('#location-error-container').removeClass('d-none');
        $('#initial-setup').addClass('d-none'); // Hide initial loader
    }

    function validateGeofence() {
        debugLog("validateGeofence: Iniciando...");
        if (!allowedLocations.length) {
            debugLog("ERROR: Sin zonas configuradas.");
            updateLocationStatus('warning', 'Sin zonas configuradas', 'Contacte a soporte');
            return;
        }

        var isInside = false;
        var nearestDist = Infinity;

        try {
            for (var i = 0; i < allowedLocations.length; i++) {
                var loc = allowedLocations[i];
                var zoneLat = parseFloat(loc.latitud);
                var zoneLon = parseFloat(loc.longitud);
                var zoneRad = parseFloat(loc.radio_metros);

                if (isNaN(zoneLat) || isNaN(zoneLon)) {
                    continue;
                }

                var distance = calculateDistance(
                    state.currentPosition.latitude, state.currentPosition.longitude,
                    zoneLat, zoneLon
                );
                
                if (distance < nearestDist) nearestDist = distance;
                
                debugLog("Zona: " + loc.nombre + " | Dist: " + distance.toFixed(1) + "m");

                if (distance <= zoneRad) {
                    isInside = true;
                    break;
                }
            }

            if (isInside) {
                debugLog("¡Ubicación validada con éxito!");
                updateLocationStatus('success', 'Ubicación autorizada', 'Puede continuar');
                $('#method-selector').removeClass('d-none');
                $('#initial-setup').addClass('d-none');
            } else {
                debugLog("Fuera de rango. Distancia mínima: " + Math.round(nearestDist) + "m");
                updateLocationStatus('error', 'Fuera de rango (' + Math.round(nearestDist) + 'm)', 'Acérquese a su zona');
                $('#location-error-msg').html('Estás a <strong>' + Math.round(nearestDist) + ' metros</strong> de la zona más cercana.');
                $('#location-error-container').removeClass('d-none');
                $('#initial-setup').addClass('d-none');
            }
        } catch (e) {
            debugLog("CRITICAL: Error en validateGeofence: " + e.message);
            updateLocationStatus('error', 'Error en validación', 'Consulte consola');
        }
    }

    function updateLocationStatus(type, title, subtitle) {
        var wrapper = document.getElementById('location-status');
        if (!wrapper) return;

        var titleEl = wrapper.querySelector('.status-title');
        var subtEl = wrapper.querySelector('.status-subtitle');
        var iconWrap = wrapper.querySelector('.status-icon');
        
        wrapper.classList.remove('alert-success', 'alert-danger', 'alert-warning', 'bg-light-transparent');
        
        if (type === 'success') {
            wrapper.classList.add('alert-success', 'bg-success-gradient');
            if (iconWrap) iconWrap.innerHTML = '<i class="fas fa-check-circle fa-lg"></i>';
        } else if (type === 'error') {
            wrapper.classList.add('alert-danger', 'bg-danger-gradient');
            if (iconWrap) iconWrap.innerHTML = '<i class="fas fa-exclamation-triangle fa-lg"></i>';
        } else {
            wrapper.classList.add('bg-light-transparent');
            if (iconWrap) iconWrap.innerHTML = '<i class="fas fa-spinner fa-spin text-info fa-lg"></i>';
        }

        if (titleEl) titleEl.innerText = title;
        if (subtEl) subtEl.innerText = subtitle;
    }

    // Camera Logic
    function initCamera() {
        $('#camera-error-container').addClass('d-none');
        if (state.stream) return;

        navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }
        }).then(function(stream) {
            state.stream = stream;
            document.getElementById('video').srcObject = stream;
        }).catch(function(err) {
            $('#camera-error-msg').text('No se pudo acceder a la cámara.');
            $('#camera-error-container').removeClass('d-none');
        });
    }

    // Helper functions (calculateDistance, WebAuthn helpers etc)
    function calculateDistance(lat1, lon1, lat2, lon2) {
        var R = 6371e3;
        var p1 = lat1 * Math.PI / 180;
        var p2 = lat2 * Math.PI / 180;
        var dp = (lat2 - lat1) * Math.PI / 180;
        var dl = (lon2 - lon1) * Math.PI / 180;
        var a = Math.sin(dp/2) * Math.sin(dp/2) + Math.cos(p1) * Math.cos(p2) * Math.sin(dl/2) * Math.sin(dl/2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }


    // WebAuthn Helpers & Biometric marking logic
    // ----------------------------------------------------------------------
    // ROBUST WEBAUTHN HELPERS (Base64URL)
    // ----------------------------------------------------------------------

    function base64ToArrayBuffer(base64url) {
        if (!base64url || typeof base64url !== 'string') return new ArrayBuffer(0);
        
        // Remove whitespace and handle legacy wrappers
        base64url = base64url.trim();
        if (base64url.startsWith('=?BINARY?B?')) {
            base64url = base64url.replace('=?BINARY?B?', '').replace('?=', '');
        }

        let base64 = base64url.replace(/-/g, '+').replace(/_/g, '/');
        const pad = (4 - (base64.length % 4)) % 4;
        if (pad < 4) base64 += '='.repeat(pad);
        
        const binary = window.atob(base64);
        const bytes = new Uint8Array(binary.length);
        for (let i = 0; i < binary.length; i++) {
            bytes[i] = binary.charCodeAt(i);
        }
        return bytes.buffer;
    }

    function arrayBufferToBase64(buffer) {
        if (!buffer) return "";
        let binary = '';
        const bytes = new Uint8Array(buffer);
        for (let i = 0; i < bytes.byteLength; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return window.btoa(binary)
            .replace(/\+/g, '-')
            .replace(/\//g, '_')
            .replace(/=/g, '');
    }


</script>
