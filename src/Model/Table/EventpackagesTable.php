<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Eventpackages Model
 *
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\PackagesTable&\Cake\ORM\Association\BelongsTo $Packages
 *
 * @method \App\Model\Entity\Eventpackage newEmptyEntity()
 * @method \App\Model\Entity\Eventpackage newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Eventpackage> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Eventpackage get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Eventpackage findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Eventpackage patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Eventpackage> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Eventpackage|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Eventpackage saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Eventpackage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Eventpackage>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Eventpackage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Eventpackage> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Eventpackage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Eventpackage>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Eventpackage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Eventpackage> deleteManyOrFail(iterable $entities, array $options = [])
 */
class EventpackagesTable extends Table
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

        $this->setTable('eventpackages');
        $this->setDisplayField(['event_id', 'package_id']);
        $this->setPrimaryKey(['event_id', 'package_id']);

        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Packages', [
            'foreignKey' => 'package_id',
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
            ->decimal('price')
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

        $validator
            ->decimal('extra_price')
            ->allowEmptyString('extra_price');

        $validator
            ->scalar('image')
            ->maxLength('image', 255)
            ->allowEmptyFile('image');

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
        $rules->add($rules->existsIn(['event_id'], 'Events'), ['errorField' => 'event_id']);
        $rules->add($rules->existsIn(['package_id'], 'Packages'), ['errorField' => 'package_id']);

        return $rules;
    }
}
