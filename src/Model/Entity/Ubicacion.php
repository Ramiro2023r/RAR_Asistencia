<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Ubicacion Entity
 *
 * @property int $id
 * @property int $empresa_id
 * @property string $nombre
 * @property string $latitud
 * @property string $longitud
 * @property int $radio_metros
 * @property bool|null $activo
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Empresa $empresa
 */
class Ubicacion extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'empresa_id' => true,
        'nombre' => true,
        'latitud' => true,
        'longitud' => true,
        'radio_metros' => true,
        'activo' => true,
        'created' => true,
        'modified' => true,
        'empresa' => true,
    ];
}
