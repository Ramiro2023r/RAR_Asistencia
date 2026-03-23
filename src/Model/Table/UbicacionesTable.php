<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Ubicaciones Model
 *
 * @property \App\Model\Table\EmpresasTable&\Cake\ORM\Association\BelongsTo $Empresas
 *
 * @method \App\Model\Entity\Ubicacion newEmptyEntity()
 * @method \App\Model\Entity\Ubicacion newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Ubicacion[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Ubicacion get($primaryKey, $options = [])
 * @method \App\Model\Entity\Ubicacion findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Ubicacion patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Ubicacion[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Ubicacion|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Ubicacion saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Ubicacion[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Ubicacion[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Ubicacion[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Ubicacion[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UbicacionesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ubicaciones');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Empresas', [
            'foreignKey' => 'empresa_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('nombre')
            ->maxLength('nombre', 255)
            ->requirePresence('nombre', 'create')
            ->notEmptyString('nombre');

        $validator
            ->scalar('latitud')
            ->maxLength('latitud', 32)
            ->requirePresence('latitud', 'create')
            ->notEmptyString('latitud');

        $validator
            ->scalar('longitud')
            ->maxLength('longitud', 32)
            ->requirePresence('longitud', 'create')
            ->notEmptyString('longitud');

        $validator
            ->integer('radio_metros')
            ->notEmptyString('radio_metros');

        $validator
            ->boolean('activo')
            ->allowEmptyString('activo');

        return $validator;
    }
}
