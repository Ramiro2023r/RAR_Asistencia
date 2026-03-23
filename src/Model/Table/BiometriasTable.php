<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Biometrias Model
 */
class BiometriasTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('biometrias');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Usuarios', [
            'foreignKey' => 'usuario_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonNegativeInteger('usuario_id')
            ->requirePresence('usuario_id', 'create')
            ->notEmptyString('usuario_id');

        $validator
            ->scalar('credential_id')
            ->requirePresence('credential_id', 'create')
            ->notEmptyString('credential_id');

        $validator
            ->scalar('public_key')
            ->requirePresence('public_key', 'create')
            ->notEmptyString('public_key');

        $validator
            ->nonNegativeInteger('sign_counter')
            ->allowEmptyString('sign_counter');

        return $validator;
    }
}
