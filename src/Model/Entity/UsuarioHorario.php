<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UsuarioHorario Entity
 *
 * @property int $id
 * @property int $usuario_id
 * @property int $horario_id
 * @property int $dia_semana
 * @property bool $activo
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Usuario $usuario
 * @property \App\Model\Entity\Horario $horario
 */
class UsuarioHorario extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'usuario_id' => true,
        'horario_id' => true,
        'dia_semana' => true,
        'activo' => true,
        'created' => true,
        'modified' => true,
        'usuario' => true,
        'horario' => true,
    ];
}
