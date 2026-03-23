<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Horario Entity
 *
 * @property int $id
 * @property int $empresa_id
 * @property string $nombre
 * @property \Cake\I18n\Time $hora_entrada
 * @property \Cake\I18n\Time $hora_salida
 * @property int $tolerancia_minutos
 * @property bool $activo
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Empresa $empresa
 * @property \App\Model\Entity\UsuarioHorario[] $usuario_horarios
 */
class Horario extends Entity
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
        'empresa_id' => true,
        'nombre' => true,
        'hora_entrada' => true,
        'hora_salida' => true,
        'tolerancia_minutos' => true,
        'activo' => true,
        'created' => true,
        'modified' => true,
        'empresa' => true,
        'usuario_horarios' => true,
    ];
}
