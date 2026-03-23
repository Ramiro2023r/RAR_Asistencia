<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * UsuarioHorarios Model
 *
 * @property \App\Model\Table\UsuariosTable&\Cake\ORM\Association\BelongsTo $Usuarios
 * @property \App\Model\Table\HorariosTable&\Cake\ORM\Association\BelongsTo $Horarios
 *
 * @method \App\Model\Entity\UsuarioHorario newEmptyEntity()
 * @method \App\Model\Entity\UsuarioHorario newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\UsuarioHorario> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UsuarioHorario get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\UsuarioHorario findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\UsuarioHorario patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\UsuarioHorario> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\UsuarioHorario|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\UsuarioHorario saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\UsuarioHorario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsuarioHorario>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UsuarioHorario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsuarioHorario> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UsuarioHorario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsuarioHorario>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UsuarioHorario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsuarioHorario> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UsuarioHorariosTable extends Table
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

        $this->setTable('usuario_horarios');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Usuarios', [
            'foreignKey' => 'usuario_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Horarios', [
            'foreignKey' => 'horario_id',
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
            ->integer('usuario_id')
            ->notEmptyString('usuario_id');

        $validator
            ->integer('horario_id')
            ->notEmptyString('horario_id');

        $validator
            ->integer('dia_semana')
            ->requirePresence('dia_semana', 'create')
            ->notEmptyString('dia_semana');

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
        $rules->add($rules->existsIn(['usuario_id'], 'Usuarios'), ['errorField' => 'usuario_id']);
        $rules->add($rules->existsIn(['horario_id'], 'Horarios'), ['errorField' => 'horario_id']);

        return $rules;
    }
}
