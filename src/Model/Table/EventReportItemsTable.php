<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EventReportItems Model
 *
 * @property \App\Model\Table\EventReportsTable&\Cake\ORM\Association\BelongsTo $EventReports
 * @property \App\Model\Table\CocktailsTable&\Cake\ORM\Association\BelongsTo $Cocktails
 *
 * @method \App\Model\Entity\EventReportItem newEmptyEntity()
 * @method \App\Model\Entity\EventReportItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\EventReportItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\EventReportItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\EventReportItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\EventReportItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\EventReportItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\EventReportItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\EventReportItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportItem> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EventReportItemsTable extends Table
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

        $this->setTable('event_report_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('EventReports', [
            'foreignKey' => 'event_report_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Cocktails', [
            'foreignKey' => 'cocktail_id',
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
            ->integer('event_report_id')
            ->notEmptyString('event_report_id');

        $validator
            ->integer('cocktail_id')
            ->notEmptyString('cocktail_id');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->greaterThanOrEqual('quantity', 0, 'Quantity must be zero or positive.')
            ->notEmptyString('quantity');

        $validator
            ->decimal('cost')
            ->requirePresence('cost', 'create')
            ->greaterThanOrEqual('cost', 0, 'Cost must be zero or positive.')
            ->notEmptyString('cost');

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
        $rules->add($rules->existsIn(['event_report_id'], 'EventReports'), ['errorField' => 'event_report_id']);
        $rules->add($rules->existsIn(['cocktail_id'], 'Cocktails'), ['errorField' => 'cocktail_id']);

        return $rules;
    }
}
