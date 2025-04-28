<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Quote Model
 *
 * @property \App\Model\Table\EventTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\PackageTable&\Cake\ORM\Association\BelongsTo $Packages
 * @property \App\Model\Table\CustomerTable&\Cake\ORM\Association\BelongsTo $Customers
 *
 * @method \App\Model\Entity\Quote newEmptyEntity()
 * @method \App\Model\Entity\Quote newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Quote> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Quote get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Quote findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Quote patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Quote> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Quote|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Quote saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Quote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Quote>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Quote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Quote> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Quote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Quote>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Quote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Quote> deleteManyOrFail(iterable $entities, array $options = [])
 */
class QuoteTable extends Table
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

        $this->setTable('quote');
        $this->setDisplayField('event_suburb');
        $this->setPrimaryKey('id');

        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
            'className' => 'Event',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Packages', [
            'foreignKey' => 'package_id',
            'className' => 'Package',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Customers', [
            'foreignKey' => 'customer_id',
            'className' => 'Customer',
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
            ->date('date_of_event')
            ->requirePresence('date_of_event', 'create')
            ->notEmptyDate('date_of_event');

        $validator
            ->scalar('event_suburb')
            ->maxLength('event_suburb', 255)
            ->requirePresence('event_suburb', 'create')
            ->notEmptyString('event_suburb');

        $validator
            ->integer('number_of_guest')
            ->requirePresence('number_of_guest', 'create')
            ->notEmptyString('number_of_guest');

        $validator
            ->decimal('duration')
            ->allowEmptyString('duration');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

        $validator
            ->decimal('optional_cost')
            ->allowEmptyString('optional_cost');

        $validator
            ->boolean('checked')
            ->allowEmptyString('checked');

        $validator
            ->integer('event_id')
            ->notEmptyString('event_id');

        $validator
            ->integer('package_id')
            ->notEmptyString('package_id');

        $validator
            ->integer('customer_id')
            ->notEmptyString('customer_id');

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
        $rules->add($rules->existsIn(['customer_id'], 'Customers'), ['errorField' => 'customer_id']);

        return $rules;
    }
}
