<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EventReports Model
 *
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\EventReportItemsTable&\Cake\ORM\Association\HasMany $EventReportItems
 *
 * @method \App\Model\Entity\EventReport newEmptyEntity()
 * @method \App\Model\Entity\EventReport newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\EventReport> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\EventReport get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\EventReport findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\EventReport patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\EventReport> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\EventReport|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\EventReport saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\EventReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReport>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReport> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReport>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReport> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EventReportsTable extends Table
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

        $this->setTable('event_reports');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('EventReportItems', [
            'foreignKey' => 'event_report_id',
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);
        $this->hasMany('EventReportStocks', [
            'foreignKey' => 'event_report_id',
            'dependent' => true,
            'cascadeCallbacks' => true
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
            ->integer('event_id')
            ->notEmptyString('event_id');

        $validator
            ->date('event_date')
            ->requirePresence('event_date', 'create')
            ->notEmptyDate('event_date');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

        $validator
            ->scalar('customer_event')
            ->maxLength('customer_event', 100)
            ->requirePresence('customer_event', 'create')
            ->notEmptyString('customer_event', 'Please enter a name for the event.');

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

        return $rules;
    }
}
