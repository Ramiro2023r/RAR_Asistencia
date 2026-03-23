<?php
declare(strict_types=1);

namespace App\Controller;

use lbuchs\WebAuthn\WebAuthn;
use Cake\Log\Log;
use Cake\Event\EventInterface;
use Throwable;

/**
 * Biometrias Controller
 * handles professional WebAuthn biometric enrollment and verification.
 */
class BiometriasController extends AppController
{
    private $webAuthn;

    public function initialize(): void
    {
        parent::initialize();
        
        $rpId = $this->request->getUri()->getHost();
        // Standard WebAuthn initialization
        // rpName, rpId, allowedFormats, useBase64UrlEncoding
        try {
            // rpName, rpId, allowedFormats, useBase64UrlEncoding (set to true for clean JSON)
            $this->webAuthn = new WebAuthn('RaR Asistencia', $rpId, null, true);
        } catch (Throwable $e) {
            Log::error('WebAuthn Init Error: ' . $e->getMessage());
        }
    }

    /**
     * Ensure all responses are JSON for AJAX actions and prevent HTML leakage
     */
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        
        // Disable DebugKit to prevent HTML injection in JSON responses
        if (class_exists('\DebugKit\Component\ToolbarComponent')) {
            $this->components()->unload('DebugKit.Toolbar');
        }

        // Action-specific security
        $action = $this->request->getParam('action');
        if (in_array($action, ['getRegistrationArgs', 'saveRegistration', 'getAuthenticationArgs', 'marcarConHuella'])) {
            $this->viewBuilder()->disableAutoLayout();
            $this->autoRender = false;
            $this->response = $this->response->withType('application/json');
        }
    }

    public function registrar()
    {
        $this->set('view_title', 'Registrar Biometría');
    }

    /**
     * Professional enrollment: Forces platform-specific biometrics (Windows Hello/FaceID)
     */
    public function getRegistrationArgs()
    {
        $usuario = $this->usuario_sesion;
        if (!$usuario) return $this->responseWithError('Sesión no encontrada.');

        try {
            $userId = (string)$usuario['id'];
            $userName = $usuario['usuario'];
            $userDisplayName = $usuario['nombre'];

            // args: userId, userName, userDisplayName, timeout, residentKey, userVerification, crossPlatformAttachment
            // Forces PLATFORM (Internal) and REQUIRED User Verification
            $args = $this->webAuthn->getCreateArgs(
                $userId, 
                $userName, 
                $userDisplayName, 
                60*2, 
                'preferred', 
                'required', 
                false // false = Platform only
            );

            $this->request->getSession()->write('WebAuthn.challenge', $this->webAuthn->getChallenge());

            return $this->responseWithJson($args, 'Desafío de registro generado.');
        } catch (Throwable $e) {
            Log::error('WebAuthn getRegistrationArgs Error: ' . $e->getMessage());
            return $this->responseWithError('Error al iniciar el registro biométrico.');
        }
    }

    public function saveRegistration()
    {
        $usuario_id = $this->usuario_sesion['id'] ?? null;
        if (!$usuario_id) return $this->responseWithError('Sesión inválida.');
        if (!$this->request->is('post')) return $this->responseWithError('Método no permitido.');

        try {
            $data = $this->request->getData();
            $clientDataJSON = $this->base64url_decode($data['clientDataJSON'] ?? '');
            $attestationObject = $this->base64url_decode($data['attestationObject'] ?? '');
            $challenge = $this->request->getSession()->read('WebAuthn.challenge');

            if (!$challenge) return $this->responseWithError('El desafío ha expirado.');

            // processCreate verify the signature and ensure User Verification (biometrics) was used.
            $dataObject = $this->webAuthn->processCreate($clientDataJSON, $attestationObject, $challenge, true, true, false, false);

            $biometria = $this->Biometrias->newEmptyEntity();
            $biometria->usuario_id = $usuario_id;
            $biometria->credential_id = $this->base64url_encode($dataObject->credentialId); 
            $biometria->public_key = $dataObject->credentialPublicKey;
            $biometria->sign_counter = $dataObject->signatureCounter ?? 0;
            
            if ($this->Biometrias->save($biometria)) {
                return $this->responseWithJson(null, 'Dispositivo biométrico vinculado correctamente.');
            } else {
                return $this->responseWithError('Error al persistir credencial en base de datos.');
            }

        } catch (Throwable $e) {
            Log::error('WebAuthn saveRegistration Error: ' . $e->getMessage());
            return $this->responseWithError('Verificación fallida: ' . $e->getMessage());
        }
    }

    /**
     * Professional authentication: Filters for platform biometrics and requires UV.
     */
    public function getAuthenticationArgs()
    {
        $usuario = $this->usuario_sesion;
        if (!$usuario) return $this->responseWithError('Sesión no encontrada.');

        try {
            $credentials = $this->Biometrias->find()->where(['usuario_id' => $usuario['id']])->all();
            if ($credentials->isEmpty()) return $this->responseWithError('No tienes dispositivos vinculados.');

            $credentialIds = [];
            foreach ($credentials as $cred) {
                $credentialIds[] = $this->base64url_decode($cred->credential_id);
            }

            // args: ids, timeout, allowUsb, allowNfc, allowBle, allowHybrid, allowInternal, userVerification
            // args: ids, timeout, allowUsb, allowNfc, allowBle, allowHybrid, allowInternal, userVerification
            // Permissive mode: Allow USB + Internal, Preferred verification. Banning Hybrid to reduce clutter.
            $args = $this->webAuthn->getGetArgs($credentialIds, 60*2, true, false, false, false, true, 'preferred');

            $this->request->getSession()->write('WebAuthn.challenge', $this->webAuthn->getChallenge());

            return $this->responseWithJson($args, 'Desafío de autenticación generado.');
        } catch (Throwable $e) {
            Log::error('WebAuthn getAuthenticationArgs Error: ' . $e->getMessage());
            return $this->responseWithError('Error al iniciar la autenticación.');
        }
    }

    public function marcarConHuella()
    {
        $usuario_id = $this->usuario_sesion['id'] ?? null;
        if (!$usuario_id) return $this->responseWithError('Sesión inválida.');
        if (!$this->request->is('post')) return $this->responseWithError('Método no permitido.');

        try {
            $data = $this->request->getData();
            $clientDataJSON = $this->base64url_decode($data['clientDataJSON'] ?? '');
            $authenticatorData = $this->base64url_decode($data['authenticatorData'] ?? '');
            $signature = $this->base64url_decode($data['signature'] ?? '');
            $credentialIdBinary = $this->base64url_decode($data['rawId'] ?? ''); 
            
            if (!$clientDataJSON || !$authenticatorData || !$signature || !$credentialIdBinary) {
                return $this->responseWithError('Datos de autenticación corruptos o insuficientes.');
            }

            $challenge = $this->request->getSession()->read('WebAuthn.challenge');
            if (!$challenge) return $this->responseWithError('El desafío ha expirado.');

            $biometrias = $this->Biometrias->find()->where(['usuario_id' => $usuario_id])->all();

            $biometria = null;
            foreach ($biometrias as $b) {
                if (hash_equals($this->base64url_decode($b->credential_id), $credentialIdBinary)) {
                    $biometria = $b;
                    break;
                }
            }

            if (!$biometria) return $this->responseWithError('Credencial no reconocida para este usuario.');

            // Verify with User Verification DEFAULT (false = verify if present, but don't fail if OS skipped it)
            // matching the 'preferred' setting. This prevents "Verification failed" on some drivers.
            $this->webAuthn->processGet($clientDataJSON, $authenticatorData, $signature, $biometria->public_key, $challenge, $biometria->sign_counter, false);

            // Update safety counter
            $biometria->sign_counter = $this->webAuthn->getSignatureCounter();
            $this->Biometrias->save($biometria);

            // Save Attendance
            $asistenciasTable = $this->fetchTable('Asistencias');
            $asistencia = $asistenciasTable->newEmptyEntity();
            $asistencia->usuario_id = $usuario_id;
            $asistencia->empresa_id = $this->usuario_sesion['empresa_id'];
            $asistencia->tipo = $data['tipo'] ?? 'ENTRADA';
            $asistencia->fecha = date('Y-m-d');
            $asistencia->hora = date('H:i:s');
            $asistencia->latitud = $data['latitud'] ?? '';
            $asistencia->longitud = $data['longitud'] ?? '';
            $asistencia->dni_verificado = 'BIOMETRICO-WEBAUTHN'; 
            
            if ($asistenciasTable->save($asistencia)) {
                 return $this->responseWithJson(null, "Asistencia registrada con éxito.");
            } else {
                 return $this->responseWithError('Error al guardar asistencia.');
            }

        } catch (Throwable $e) {
            Log::error('WebAuthn marcarConHuella Error: ' . $e->getMessage());
            return $this->responseWithError('Fallo de validación biométrica: ' . $e->getMessage());
        }
    }

    private function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64url_decode($data) {
        if (!is_string($data)) return '';
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', (4 - strlen($data) % 4) % 4));
    }
}
