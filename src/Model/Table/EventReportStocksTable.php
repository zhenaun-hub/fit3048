<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EventReportStocks Model
 *
 * @property \App\Model\Table\EventReportsTable&\Cake\ORM\Association\BelongsTo $EventReports
 * @property \App\Model\Table\StocksTable&\Cake\ORM\Association\BelongsTo $Stocks
 *
 * @method \App\Model\Entity\EventReportStock newEmptyEntity()
 * @method \App\Model\Entity\EventReportStock newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\EventReportStock> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\EventReportStock get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\EventReportStock findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\EventReportStock patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\EventReportStock> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\EventReportStock|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\EventReportStock saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportStock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportStock>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportStock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportStock> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportStock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportStock>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventReportStock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventReportStock> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EventReportStocksTable extends Table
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

        $this->setTable('event_report_stocks');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('EventReports', [
            'foreignKey' => 'event_report_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Stocks', [
            'foreignKey' => 'stock_id',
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
            ->integer('stock_id')
            ->notEmptyString('stock_id');

        $validator
            ->decimal('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity')
            ->decimal('quantity')->greaterThanOrEqual('quantity', 0);

        $validator
            ->decimal('cost')
            ->requirePresence('cost', 'create')
            ->notEmptyString('cost')
            ->decimal('cost')->greaterThanOrEqual('cost', 0);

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
        $rules->add($rules->existsIn(['stock_id'], 'Stocks'), ['errorField' => 'stock_id']);

        return $rules;
    }
}
