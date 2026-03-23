<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Asistencia Entity
 *
 * @property int $id
 * @property int $usuario_id
 * @property int $empresa_id
 * @property string $tipo
 * @property \Cake\I18n\FrozenDate $fecha
 * @property \Cake\I18n\FrozenTime $hora
 * @property string|null $latitud
 * @property string|null $longitud
 * @property string|null $foto_url
 * @property string|null $dni_verificado
 * @property \Cake\I18n\FrozenTime|null $created
 *
 * @property \App\Model\Entity\Usuario $usuario
 * @property \App\Model\Entity\Empresa $empresa
 */
class Asistencia extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'usuario_id' => true,
        'empresa_id' => true,
        'tipo' => true,
        'fecha' => true,
        'hora' => true,
        'latitud' => true,
        'longitud' => true,
        'foto_url' => true,
        'dni_verificado' => true,
        'tardanza_minutos' => true,
        'observaciones' => true,
        'created' => true,
        'usuario' => true,
        'empresa' => true,
    ];
}
