<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\I18n\FrozenDate;

/**
 * Dashboard Controller
 */
class DashboardController extends AppController
{
    public function index()
    {
        $empresa_id = $this->usuario_sesion->empresa_id;
        $today = FrozenDate::now();

        // 1. Total workers
        $total_workers = $this->fetchTable('Usuarios')->find()
            ->where(['empresa_id' => $empresa_id, 'rol !=' => 'ADMIN'])
            ->count();

        // 2. Attendance today
        $asistencias_today = $this->fetchTable('Asistencias')->find()
            ->where([
                'empresa_id' => $empresa_id,
                'fecha' => $today,
                'tipo' => 'ENTRADA'
            ])
            ->count();

        // 3. Last attendance records
        $recent_activity = $this->fetchTable('Asistencias')->find()
            ->contain(['Usuarios'])
            ->where(['Asistencias.empresa_id' => $empresa_id])
            ->order(['Asistencias.created' => 'DESC'])
            ->limit(5)
            ->toArray();

        $this->set(compact('total_workers', 'asistencias_today', 'recent_activity', 'today'));
    }
}
