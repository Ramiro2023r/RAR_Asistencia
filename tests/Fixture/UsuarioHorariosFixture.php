<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsuarioHorariosFixture
 */
class UsuarioHorariosFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'usuario_id' => 1,
                'horario_id' => 1,
                'dia_semana' => 1,
                'activo' => 1,
                'created' => '2026-02-03 17:57:33',
                'modified' => '2026-02-03 17:57:33',
            ],
        ];
        parent::init();
    }
}
