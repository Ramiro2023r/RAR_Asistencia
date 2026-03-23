<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div id="biometric-method-container" class="method-flow text-center py-4">
    <div class="mb-5">
        <div class="icon-shape icon-shape-xl bg-info-gradient text-white rounded-circle shadow-lg mb-4 animate-pulse">
            <i class="fas fa-fingerprint fa-3x"></i>
        </div>
        <h4 class="text-white font-weight-bold">Marcación Biométrica</h4>
        <p class="text-white-50">Utilice el lector de huella o sensor biométrico de su dispositivo.</p>
    </div>

    <div class="row gutter-md mt-4">
        <div class="col-12 mb-3">
            <button type="button" data-tipo="ENTRADA" class="btn btn-info btn-block btn-lg btn-mark-bio py-4 shadow-info rounded-xl">
                <i class="fas fa-sign-in-alt mr-2"></i> REGISTRAR ENTRADA
            </button>
        </div>
        <div class="col-12">
            <button type="button" data-tipo="SALIDA" class="btn btn-outline-info btn-block btn-lg btn-mark-bio py-4 rounded-xl border-2">
                <i class="fas fa-sign-out-alt mr-2"></i> REGISTRAR SALIDA
            </button>
        </div>
    </div>

    <button type="button" class="btn btn-link btn-block text-white-50 mt-5 btn-change-method">
        <i class="fas fa-chevron-left mr-1"></i> Cambiar método de entrada
    </button>
    
    <div class="mt-4 p-3 bg-light-transparent rounded-lg">
        <small class="text-white-50">
            <i class="fas fa-shield-alt mr-1"></i> Marcación segura protegida por WebAuthn FIDO2.
        </small>
    </div>
</div>
