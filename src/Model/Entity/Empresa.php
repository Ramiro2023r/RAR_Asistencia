<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Empresa Entity
 *
 * @property int $id
 * @property string $nombre
 * @property int|null $cantidad_trabajadores
 * @property string|null $estado
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Usuario[] $usuarios
 * @property \App\Model\Entity\Ubicacion[] $ubicaciones
 * @property \App\Model\Entity\Asistencia[] $asistencias
 */
class Empresa extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'nombre' => true,
        'ruc' => true,
        'direccion' => true,
        'telefono' => true,
        'correo' => true,
        'pagina_web' => true,
        'representante' => true,
        'cantidad_trabajadores' => true,
        'estado' => true,
        'created' => true,
        'modified' => true,
        'usuarios' => true,
        'ubicaciones' => true,
        'asistencias' => true,
    ];
}
