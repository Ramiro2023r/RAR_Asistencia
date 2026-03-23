<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Biometria Entity
 */
class Biometria extends Entity
{
    protected array $_accessible = [
        'usuario_id' => true,
        'credential_id' => true,
        'public_key' => true,
        'created' => true,
        'usuario' => true,
    ];
}
