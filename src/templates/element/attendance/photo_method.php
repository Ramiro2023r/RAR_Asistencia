<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div id="photo-method-container" class="method-flow">
    <!-- Camera Preview -->
    <div id="camera-container" class="position-relative mb-4" style="background: var(--bg-slate-800); border-radius: 16px; overflow: hidden; aspect-ratio: 3/4; border: 2px solid rgba(255,255,255,0.1);">
        <video id="video" autoplay playsinline class="w-100 h-100" style="object-fit: cover;"></video>
        <canvas id="canvas" class="d-none"></canvas>
        <div id="photo-preview" class="d-none w-100 h-100">
            <img id="captured-photo" class="w-100 h-100" style="object-fit: cover;">
            <button type="button" id="retake-btn" class="btn btn-sm btn-danger position-absolute shadow-lg" style="bottom: 15px; right: 15px; border-radius: 30px;">
                <i class="fas fa-undo mr-1"></i> Repetir
            </button>
        </div>
        <div id="camera-overlay" class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center" style="top:0; pointer-events:none;">
             <div class="camera-guide" style="width: 80%; height: 70%; border: 2px dashed rgba(255,255,255,0.3); border-radius: 50%;"></div>
        </div>
    </div>

    <!-- Attendance Form -->
    <form id="attendance-form">
        <div class="form-group mb-4">
            <label class="text-white-50 small font-weight-bold mb-2 uppercase tracking-wider">Validación de Identidad</label>
            <div class="input-group input-group-lg shadow-sm">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-input border-0 text-info"><i class="fas fa-id-card"></i></span>
                </div>
                <input type="text" id="dni" class="form-control form-control-lg bg-input border-0 text-white text-center font-weight-bold" 
                       placeholder="Ingrese su DNI" maxlength="15" required style="letter-spacing: 2px;">
            </div>
        </div>

        <div class="row gutter-sm">
            <div class="col-6">
                <button type="button" data-tipo="ENTRADA" class="btn btn-success btn-block btn-lg btn-mark py-3 shadow-success">
                    <i class="fas fa-sign-in-alt mr-2"></i> ENTRADA
                </button>
            </div>
            <div class="col-6">
                <button type="button" data-tipo="SALIDA" class="btn btn-warning btn-block btn-lg btn-mark py-3 shadow-warning">
                    <i class="fas fa-sign-out-alt mr-2"></i> SALIDA
                </button>
            </div>
        </div>
        
        <button type="button" class="btn btn-link btn-block text-white-50 mt-4 btn-change-method">
            <i class="fas fa-chevron-left mr-1"></i> Cambiar método de entrada
        </button>
    </form>
</div>
