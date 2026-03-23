<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Horarios Model
 *
 * @property \App\Model\Table\EmpresasTable&\Cake\ORM\Association\BelongsTo $Empresas
 * @property \App\Model\Table\UsuarioHorariosTable&\Cake\ORM\Association\HasMany $UsuarioHorarios
 *
 * @method \App\Model\Entity\Horario newEmptyEntity()
 * @method \App\Model\Entity\Horario newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Horario> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Horario get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Horario findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Horario patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Horario> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Horario|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Horario saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class HorariosTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('horarios');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Empresas', [
            'foreignKey' => 'empresa_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('UsuarioHorarios', [
            'foreignKey' => 'horario_id',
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
            ->integer('empresa_id')
            ->notEmptyString('empresa_id');

        $validator
            ->scalar('nombre')
            ->maxLength('nombre', 255)
            ->requirePresence('nombre', 'create')
            ->notEmptyString('nombre');

        $validator
            ->time('hora_entrada')
            ->requirePresence('hora_entrada', 'create')
            ->notEmptyTime('hora_entrada');

        $validator
            ->time('hora_salida')
            ->requirePresence('hora_salida', 'create')
            ->notEmptyTime('hora_salida');

        $validator
            ->integer('tolerancia_minutos')
            ->requirePresence('tolerancia_minutos', 'create')
            ->notEmptyString('tolerancia_minutos');

        $validator
            ->boolean('activo')
            ->requirePresence('activo', 'create')
            ->notEmptyString('activo');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['empresa_id'], 'Empresas'), ['errorField' => 'empresa_id']);

        return $rules;
    }
}
