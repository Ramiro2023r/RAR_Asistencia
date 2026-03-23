<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HorariosFixture
 */
class HorariosFixture extends TestFixture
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
                'empresa_id' => 1,
                'nombre' => 'Lorem ipsum dolor sit amet',
                'hora_entrada' => '17:57:33',
                'hora_salida' => '17:57:33',
                'tolerancia_minutos' => 1,
                'activo' => 1,
                'created' => '2026-02-03 17:57:33',
                'modified' => '2026-02-03 17:57:33',
            ],
        ];
        parent::init();
    }
}
