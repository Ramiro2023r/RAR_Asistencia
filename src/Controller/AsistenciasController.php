<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Cake\I18n\FrozenDate;
use Cake\I18n\FrozenTime;
use lbuchs\WebAuthn\WebAuthn;
use Cake\Log\Log;

/**
 * Asistencias Controller
 *
 * @property \App\Model\Table\AsistenciasTable $Asistencias
 */
class AsistenciasController extends AppController
{
    private $webAuthn;

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        // Explicitly disable DebugKit for AJAX actions to save memory and prevent HTML injection
        $ajaxActions = ['guardarMarcado', 'getAuthenticationArgs', 'marcarConHuella'];
        if (in_array($this->request->getParam('action'), $ajaxActions)) {
            \Cake\Core\Configure::write('debug', false);
            if ($this->components()->has('DebugKit')) {
                $this->components()->unload('DebugKit');
            }
        }
    }

    public function initialize(): void
    {
        parent::initialize();
        $rpId = $this->request->getUri()->getHost();
        // Aligned with BiometriasController for consistent Base64URL and format handling
        $this->webAuthn = new WebAuthn('RaR Asistencia', $rpId, null, true);
    }

    /**
     * View for workers to mark attendance
     */
    public function marcar()
    {
        $asistencia = $this->Asistencias->newEmptyEntity();
        
        // Get locations for the current company to validate in Geofencing
        $ubicaciones = $this->fetchTable('Ubicaciones')->find()
            ->where([
                'empresa_id' => $this->usuario_sesion->empresa_id,
                'activo' => true
            ])->toArray();

        $this->set(compact('asistencia', 'ubicaciones'));
    }

    /**
     * Save attendance record via AJAX
     */
    /**
     * Save attendance record with Photo + DNI via AJAX
     */
    public function guardarMarcado()
    {
        $this->request->allowMethod(['post']);
        \Cake\Core\Configure::write('debug', false);
        $this->autoRender = false;

        $data = $this->request->getData();
        $dni = $data['dni'] ?? null;
        $lat = $data['latitud'] ?? null;
        $lon = $data['longitud'] ?? null;
        $tipo = $data['tipo'] ?? null;

        try {
            // 1. Core Validation & Entity Preparation
            $result = $this->prepareAttendanceEntry($tipo, $lat, $lon, 'FOTO', $dni);
            if (!$result['success']) {
                return $this->responseWithError($result['message']);
            }

            $asistencia = $result['entity'];

            // 2. Specific Photo Handling
            if (!empty($data['foto_blob'])) {
                $photo_url = $this->processPhoto($data['foto_blob'], $asistencia->usuario_id);
                if ($photo_url) {
                    $asistencia->foto_url = $photo_url;
                } else {
                    \Cake\Log\Log::write('warning', 'Photo could not be saved, but marking continued.');
                }
            } else {
                return $this->responseWithError('La foto es obligatoria para este método.');
            }

            // 3. Save
            if ($this->Asistencias->save($asistencia)) {
                return $this->responseWithJson($asistencia, 'Asistencia registrada correctamente.');
            }
            
            return $this->responseWithError('Error al guardar datos. Intente nuevamente.');

        } catch (\Throwable $e) {
            \Cake\Log\Log::write('error', 'Exception in GuardarMarcado: ' . $e->getMessage());
            return $this->responseWithError('Error interno del servidor.');
        }
    }

    /**
     * Reusable location validation logic
     */
    protected function validarUbicacion($lat, $lon, $empresa_id)
    {
        $userLat = floatval($lat);
        $userLon = floatval($lon);

        if ($userLat === 0.0 && $userLon === 0.0) {
            return ['success' => false, 'message' => 'Coordenadas GPS no válidas (0,0). Verifique los permisos de su navegador.'];
        }

        $ubicaciones = $this->fetchTable('Ubicaciones')->find()
            ->where(['empresa_id' => $empresa_id, 'activo' => true])
            ->toArray();

        if (empty($ubicaciones)) {
            return ['success' => false, 'message' => 'Su empresa no tiene configuradas zonas de asistencia.'];
        }

        $validLocation = false;
        $minDist = null;
        $nearestZone = '';

        foreach ($ubicaciones as $loc) {
            $locLat = floatval($loc->latitud);
            $locLon = floatval($loc->longitud);
            $radius = floatval($loc->radio_metros);

            $dist = $this->haversineDistance($userLat, $userLon, $locLat, $locLon);

            if ($minDist === null || $dist < $minDist) {
                $minDist = $dist;
                $nearestZone = $loc->nombre;
            }

            if ($dist <= $radius) {
                $validLocation = true;
                break;
            }
        }

        if (!$validLocation) {
            $distMsg = $minDist ? round($minDist) . 'm' : 'desconocida';
            Log::write('warning', "Geofence Fail: User({$userLat}, {$userLon}) Nearest: {$nearestZone} Dist: {$distMsg}");
            
            $extraMsg = "";
            if ($minDist > 1000000) {
                $extraMsg = " Esta distancia es excesiva, es probable que no estemos recibiendo su ubicación real.";
            }

            return ['success' => false, 'message' => "Ubicación fuera de rango. Distancia mínima: {$distMsg}.{$extraMsg}"];
        }

        return ['success' => true];
    }

    /**
     * Calculate distance between two points in meters
     */
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Meters

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
            
        return $angle * $earthRadius;
    }

    /**
     * Step 1 for Marking: Get allowed credentials for the user
     */
    public function getAuthenticationArgs()
    {
        $this->autoRender = false;
        $usuario_id = $this->usuario_sesion['id'];

        $biometrias = $this->fetchTable('Biometrias')->find()
            ->where(['usuario_id' => $usuario_id])
            ->toArray();

        if (empty($biometrias)) {
            return $this->responseWithError('No tienes huellas registradas en este sistema.');
        }

        $allowedCredentials = [];
        foreach ($biometrias as $bio) {
            $allowedCredentials[] = base64_decode($bio->credential_id);
        }

        $args = $this->webAuthn->getGetArgs($allowedCredentials, 60*2);
        $this->request->getSession()->write('WebAuthn.challenge', $this->webAuthn->getChallenge());

        return $this->responseWithJson($args, 'Desafío de autenticación generado.');
    }

    /**
     * Step 2 for Biometric Marking: Verify signature and save attendance
     */
    public function marcarConHuella()
    {
        $this->request->allowMethod(['post']);
        $this->autoRender = false;
        $data = $this->request->getData();
        
        try {
            // 1. Core Validation & Logic
            $result = $this->prepareAttendanceEntry($data['tipo'], $data['latitud'], $data['longitud'], 'HUELLA');
            if (!$result['success']) {
                return $this->responseWithError($result['message']);
            }

            $asistencia = $result['entity'];
            $usuario_id = $asistencia->usuario_id;

            // 2. Biometric Verification
            $biometrias = $this->fetchTable('Biometrias')->find()
                ->where(['usuario_id' => $usuario_id])
                ->toArray();

            // Robust Base64URL Decoding Helper
            $decode = function($data) {
                if (!$data) return '';
                $data = str_replace(['-', '_'], ['+', '/'], $data);
                $mod4 = strlen($data) % 4;
                if ($mod4) $data .= substr('====', $mod4);
                return base64_decode($data);
            };

            $clientDataJSON = $decode($data['clientDataJSON'] ?? '');
            $authenticatorData = $decode($data['authenticatorData'] ?? '');
            $signature = $decode($data['signature'] ?? '');
            $challenge = $this->request->getSession()->read('WebAuthn.challenge');
            $credentialIdSent = $data['rawId'] ?? ($data['id'] ?? '');

            $matchedBio = null;
            foreach ($biometrias as $bio) {
                // BiometriasController uses base64url_encode($dataObject->credentialId)
                // We compare using the stored version
                if ($bio->credential_id === $credentialIdSent) {
                    $matchedBio = $bio;
                    break;
                }
            }

            if (!$matchedBio) {
                Log::error("Biometric Match Fail: User $usuario_id sent ID $credentialIdSent");
                return $this->responseWithError('Credencial biométrica no reconocida.');
            }

            // PUBLIC KEY FIX: BiometriasController saves $dataObject->credentialPublicKey directly.
            // It is usually already binary or a correctly formatted string for the library.
            // Do NOT decode it again if it was already working in BiometriasController.
            $publicKey = $matchedBio->public_key;
            
            // Verify and pass sign_counter for security
            $this->webAuthn->processGet($clientDataJSON, $authenticatorData, $signature, $publicKey, $challenge, $matchedBio->sign_counter, false);

            // Update sign counter
            $matchedBio->sign_counter = $this->webAuthn->getSignatureCounter();
            $this->fetchTable('Biometrias')->save($matchedBio);

            // 3. Final Save
            if ($this->Asistencias->save($asistencia)) {
                return $this->responseWithJson($asistencia, 'Asistencia registrada con huella correctamente.');
            }
            
            return $this->responseWithError('Error al guardar registro.');

        } catch (\Exception $e) {
            Log::error('WebAuthn Auth Error: ' . $e->getMessage());
            return $this->responseWithError('Error de huella: ' . $e->getMessage());
        }
    }

    /**
     * Unified logic to validate and prepare an attendance entity
     */
    private function prepareAttendanceEntry($tipo, $lat, $lon, $metodo, $dni_input = null)
    {
        // 1. Session & Auth Check
        if (!$this->usuario_sesion) {
            return ['success' => false, 'message' => 'Sesión expirada.'];
        }

        $usuario_id = $this->usuario_sesion->id;
        $empresa_id = $this->usuario_sesion->empresa_id;
        $session_dni = $this->usuario_sesion->dni;

        if (!$usuario_id || !$empresa_id) {
            return ['success' => false, 'message' => 'Configuración de usuario incompleta.'];
        }

        // 2. Security Check (DNI) for Photo method
        if ($metodo === 'FOTO' && !empty($session_dni) && trim((string)$dni_input) !== $session_dni) {
            return ['success' => false, 'message' => 'El DNI no coincide con su cuenta.'];
        }

        // 3. Geofencing Validation
        $locationCheck = $this->validarUbicacion($lat, $lon, $empresa_id);
        if (!$locationCheck['success']) {
            return $locationCheck;
        }

        // 4. Double Marking Prevention
        $today = FrozenDate::now();
        $exists = $this->Asistencias->find()
            ->where([
                'usuario_id' => $usuario_id,
                'fecha' => $today->format('Y-m-d'),
                'tipo' => $tipo
            ])->first();

        if ($exists) {
            return ['success' => false, 'message' => "Ya registró su {$tipo} el día de hoy."];
        }

        // 5. Create & Patch Entity
        $asistencia = $this->Asistencias->newEmptyEntity();
        $asistencia = $this->Asistencias->patchEntity($asistencia, [
            'usuario_id' => $usuario_id,
            'empresa_id' => $empresa_id,
            'tipo' => $tipo,
            'fecha' => $today,
            'hora' => FrozenTime::now(),
            'latitud' => floatval($lat),
            'longitud' => floatval($lon),
            'metodo' => $metodo,
            'dni_verificado' => $dni_input ?? $session_dni
        ]);

        // 6. Calculate Tardiness
        $scheduleInfo = $this->calcularTardanza($usuario_id, $empresa_id);
        if ($scheduleInfo) {
            $asistencia->tardanza_minutos = $scheduleInfo['tardanza'];
            $asistencia->observaciones = $scheduleInfo['observaciones'];
        }

        return ['success' => true, 'entity' => $asistencia];
    }

    private function processPhoto($base64info, $userId) 
    {
        try {
            // Check if valid base64
            if (strpos($base64info, 'base64') === false) return null;
            
            $img = str_replace('data:image/jpeg;base64,', '', $base64info);
            $img = str_replace(' ', '+', $img);
            $data = base64_decode($img);
            
            if (!$data) return null;

            $fileName = 'asistencia_' . date('Ymd_His') . '_' . $userId . '.jpg';
            // Ensure folder structure: webroot/media/asistencias
            $folder = WWW_ROOT . 'media' . DS . 'asistencias';
            
            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $filePath = $folder . DS . $fileName;
            
            if (file_put_contents($filePath, $data)) {
                 return 'media/asistencias/' . $fileName;
            }
        } catch (\Exception $e) {
            \Cake\Log\Log::write('error', 'Photo save error: ' . $e->getMessage());
        }
        return null;
    }

    /**
     * Reports for Admin
     */
    public function index()
    {
        $fecha_desde = $this->request->getQuery('fecha_desde', date('Y-m-01'));
        $fecha_hasta = $this->request->getQuery('fecha_hasta', date('Y-m-d'));
        $trabajador_id = $this->request->getQuery('trabajador_id');

        $conditions = ['Asistencias.empresa_id' => $this->usuario_sesion->empresa_id];

        if ($fecha_desde) {
            $conditions['Asistencias.fecha >='] = $fecha_desde;
        }
        if ($fecha_hasta) {
            $conditions['Asistencias.fecha <='] = $fecha_hasta;
        }
        if ($trabajador_id) {
            $conditions['Asistencias.usuario_id'] = $trabajador_id;
        }

        $query = $this->Asistencias->find()
            ->contain(['Usuarios'])
            ->where($conditions)
            ->order(['Asistencias.fecha' => 'DESC', 'Asistencias.hora' => 'DESC']);

        $asistencias = $this->paginate($query);
        
        // Get list of workers for filter dropdown
        $trabajadores = $this->fetchTable('Usuarios')->find('list', [
            'keyField' => 'id',
            'valueField' => 'nombre'
        ])->where([
            'empresa_id' => $this->usuario_sesion->empresa_id,
            // 'rol' => 'TRABAJADOR' // Commented out to allow filtering by any user if needed, or keep strictly workers
        ])->toArray();

        $this->set(compact('asistencias', 'trabajadores', 'fecha_desde', 'fecha_hasta', 'trabajador_id'));
    }

    /**
     * Export attendance to Excel with optional filters
     * 
     * Query params:
     *   - fecha_desde: Start date (YYYY-MM-DD)
     *   - fecha_hasta: End date (YYYY-MM-DD)
     *   - trabajador_id: Filter by specific worker
     */
    public function exportarExcel()
    {
        $this->autoRender = false;
        
        // Get filter parameters
        $fechaDesde = $this->request->getQuery('fecha_desde');
        $fechaHasta = $this->request->getQuery('fecha_hasta');
        $trabajadorId = $this->request->getQuery('trabajador_id');
        
        // Build conditions
        $conditions = ['Asistencias.empresa_id' => $this->usuario_sesion->empresa_id];
        
        if ($fechaDesde) {
            $conditions['Asistencias.fecha >='] = $fechaDesde;
        }
        if ($fechaHasta) {
            $conditions['Asistencias.fecha <='] = $fechaHasta;
        }
        if ($trabajadorId) {
            $conditions['Asistencias.usuario_id'] = $trabajadorId;
        }
        
        $query = $this->Asistencias->find()
            ->contain(['Usuarios'])
            ->where($conditions)
            ->order(['Asistencias.fecha' => 'DESC', 'Asistencias.hora' => 'DESC']);

        $asistencias = $query->toArray();
        
        $excelService = new \App\Service\ExcelExportService();
        $spreadsheet = $excelService->exportAsistencias($asistencias);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $filename = 'Reporte_Asistencia_' . date('Ymd_His') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    /**
     * Delete method
     *
     * @param string|null $id Asistencia id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $asistencia = $this->Asistencias->get($id);
        
        // Optional: Check permissions if needed (e.g., enable ONLY for admins or same company)
        if ($asistencia->empresa_id != $this->usuario_sesion->empresa_id) {
            $this->Flash->error(__('No tiene permiso para eliminar esta asistencia.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Asistencias->delete($asistencia)) {
            $this->Flash->success(__('La asistencia ha sido eliminada.'));
        } else {
            $this->Flash->error(__('La asistencia no pudo ser eliminada. Por favor, intente nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Calculate tardiness based on assigned schedule
     */
    private function calcularTardanza($usuario_id, $empresa_id)
    {
        try {
            $diaSemana = date('N'); // 1 (Mon) to 7 (Sun)
            $horaActual = FrozenTime::now();

            $asignacion = $this->fetchTable('UsuarioHorarios')->find()
                ->where([
                    'usuario_id' => $usuario_id,
                    'dia_semana' => $diaSemana,
                    'activo' => true
                ])
                ->contain(['Horarios'])
                ->first();

            if (!$asignacion || !$asignacion->horario || !$asignacion->horario->activo) {
                return null;
            }

            $horario = $asignacion->horario;
            
            // Normalize times to today for comparison
            $entrada = new FrozenTime($horario->hora_entrada->format('H:i:s'));
            $entrada = $entrada->setDate($horaActual->year, $horaActual->month, $horaActual->day); // Set to today
            
            $tolerancia = $horario->tolerancia_minutos ?? 0;
            $limiteEntrada = $entrada->addMinutes($tolerancia);
            
            if ($horaActual->gt($limiteEntrada)) {
                $totalLate = $entrada->diffInMinutes($horaActual);
                
                return [
                    'tardanza' => (int)$totalLate,
                    'observaciones' => "Llegada tarde. Horario: {$horario->hora_entrada->format('H:i')} (Tol: {$tolerancia}m)"
                ];
            }

            return ['tardanza' => 0, 'observaciones' => 'A tiempo'];

        } catch (\Exception $e) {
            Log::write('error', 'Error calculating tardiness: ' . $e->getMessage());
            return null;
        }
    }
}
