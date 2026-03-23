<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-primary shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3">
                <h3 class="card-title mb-0"><i class="fas fa-fingerprint mr-2"></i> Registro Biométrico</h3>
            </div>
            <div class="card-body text-center p-4">
                <div id="bio-unsupported" class="alert alert-warning d-none">
                    <i class="fas fa-exclamation-triangle"></i> Su navegador o dispositivo no parece soportar biometría local (Windows Hello / FaceID).
                </div>

                <p class="text-muted mb-4">
                    Vincule su huella digital o reconocimiento facial para marcar asistencia de forma rápida y segura.
                </p>
                
                <div id="status_msg" class="alert alert-light border py-3 mb-4">
                    <span class="text-secondary">Listo para comenzar</span>
                </div>

                <button id="btnEnroll" class="btn btn-lg btn-primary btn-block shadow-sm py-3" style="border-radius: 12px;">
                    <i class="fas fa-plus-circle mr-1"></i> Vincular este Dispositivo
                </button>

                <div class="mt-4 pt-3 border-top">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt text-success mr-1"></i> 
                        Seguridad de nivel bancario: Solo se guarda una clave digital, nunca su huella real.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btnEnroll');
    const status = document.getElementById('status_msg');

    // 1. Professional Check: Is Platform Biometrics available?
    if (window.PublicKeyCredential && PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable) {
        PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable().then(result => {
            if (!result) {
                document.getElementById('bio-unsupported').classList.remove('d-none');
                btn.disabled = true;
                btn.classList.add('btn-secondary');
            }
        });
    }

    btn.addEventListener('click', async () => {
        try {
            setLoading(true, 'Obteniendo parámetros...');

            const respArgs = await fetch('<?= $this->Url->build(['action' => 'getRegistrationArgs']) ?>', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const argsJson = await respArgs.json();

            if (!argsJson.success) throw new Error(argsJson.message);

            const args = argsJson.data;
            
            // Map binary fields
            args.publicKey.challenge = base64ToArrayBuffer(args.publicKey.challenge);
            args.publicKey.user.id = base64ToArrayBuffer(args.publicKey.user.id);

            setLoading(true, 'Coloque su huella en el lector...');
            
            const credential = await navigator.credentials.create({
                publicKey: args.publicKey
            });

            setLoading(true, 'Finalizando vinculación...');

            const verificationData = {
                clientDataJSON: arrayBufferToBase64(credential.response.clientDataJSON),
                attestationObject: arrayBufferToBase64(credential.response.attestationObject)
            };

            const respSave = await fetch('<?= $this->Url->build(['action' => 'saveRegistration']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(verificationData)
            });

            const saveResult = await respSave.json();

            if (saveResult.success) {
                status.className = 'alert alert-success border-success';
                status.innerHTML = '<i class="fas fa-check-circle animate__animated animate__bounceIn"></i> ' + saveResult.message;
                Swal.fire({
                    title: '¡Vínculo Exitoso!',
                    text: saveResult.message,
                    icon: 'success',
                    confirmButtonText: 'Genial'
                });
            } else {
                throw new Error(saveResult.message);
            }

        } catch (err) {
            console.error('BioError:', err);
            status.className = 'alert alert-danger border-danger';
            status.innerHTML = '<i class="fas fa-times-circle"></i> ' + err.message;
            
            let userMsg = err.message;
            if (err.name === 'NotAllowedError') userMsg = 'Operación cancelada por el usuario o tiempo agotado.';
            if (err.name === 'InvalidStateError') userMsg = 'Este dispositivo ya está registrado.';
            
            Swal.fire('Atención', userMsg, 'warning');
        } finally {
            setLoading(false);
        }
    });

    function setLoading(isLoading, text = '') {
        if (isLoading) {
            btn.disabled = true;
            status.innerHTML = `<i class="fas fa-spinner fa-spin mr-2 text-primary"></i> ${text}`;
        } else {
            btn.disabled = false;
            if (!text) status.innerHTML = 'Listo para comenzar';
        }
    }

    // Standard Helpers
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
        for (let i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);
        return bytes.buffer;
    }

    function arrayBufferToBase64(buffer) {
        let binary = '';
        const bytes = new Uint8Array(buffer);
        for (let i = 0; i < bytes.byteLength; i++) binary += String.fromCharCode(bytes[i]);
        return window.btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
    }
});
</script>
<style>
.bg-gradient-primary { background: linear-gradient(45deg, #4e73df, #224abe); }
.btn-primary { background: #4e73df; border: none; transition: 0.3s; }
.btn-primary:hover { background: #2e59d9; transform: translateY(-2px); }
</style>
